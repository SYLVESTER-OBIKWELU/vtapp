<?php

namespace App\Mcp\Tools;

use App\Mcp\Support\ContentModels;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Throwable;

#[IsReadOnly]
#[Description('List site content records (projects, reviews, messages, newsletter subscribers, settings and more) with optional text search, sorting and pagination. Long text values are shortened; use get-record for full content.')]
class ListRecords extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'model' => ['required', 'string', 'in:'.implode(',', ContentModels::keys())],
            'search' => ['nullable', 'string', 'max:200'],
            'order_by' => ['nullable', 'string', 'max:64', 'regex:/^[A-Za-z0-9_]+$/'],
            'direction' => ['nullable', 'in:asc,desc'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'offset' => ['nullable', 'integer', 'min:0'],
        ]);

        try {
            $model = ContentModels::make($data['model']);
            $table = $model->getTable();
            $columns = Schema::getColumnListing($table);
            $query = $model->newQuery();

            if (! empty($data['search'])) {
                $textColumns = collect(Schema::getColumns($table))
                    ->filter(fn ($c) => Str::contains(strtolower($c['type_name'] ?? $c['type']), ['char', 'text']))
                    ->pluck('name');
                $query->where(function ($q) use ($textColumns, $data) {
                    foreach ($textColumns as $column) {
                        $q->orWhere($column, 'like', '%'.$data['search'].'%');
                    }
                });
            }

            $orderBy = in_array($data['order_by'] ?? '', $columns, true) ? $data['order_by'] : $model->getKeyName();
            $total = (clone $query)->count();
            $rows = $query->orderBy($orderBy, $data['direction'] ?? 'desc')
                ->skip($data['offset'] ?? 0)->take($data['limit'] ?? 25)->get()
                ->map(fn ($r) => collect($r->toArray())->map(fn ($v) => is_string($v) ? Str::limit($v, 300) : $v)->all());

            return Response::json([
                'model' => $data['model'],
                'total' => $total,
                'offset' => $data['offset'] ?? 0,
                'returned' => $rows->count(),
                'writable_fields' => $model->getFillable(),
                'records' => $rows->all(),
            ]);
        } catch (Throwable $e) {
            return Response::error('Could not list records: '.$e->getMessage());
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'model' => $schema->string()->enum(ContentModels::keys())->description('Content type: '.ContentModels::describe())->required(),
            'search' => $schema->string()->description('Text to search for across text columns.'),
            'order_by' => $schema->string()->description('Column to sort by (default: id).'),
            'direction' => $schema->string()->enum(['asc', 'desc'])->description('Sort direction (default: desc).'),
            'limit' => $schema->integer()->description('Records to return, 1–100 (default 25).'),
            'offset' => $schema->integer()->description('Records to skip, for pagination.'),
        ];
    }
}
