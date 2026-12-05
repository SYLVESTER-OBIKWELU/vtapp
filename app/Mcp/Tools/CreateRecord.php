<?php

namespace App\Mcp\Tools;

use App\Mcp\Support\Audit;
use App\Mcp\Support\ContentModels;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Throwable;

#[Description('Create a content record (for example a project or review). Only the model\'s writable fields are saved; call get-record or list-records first to see them. The change is written to the audit log.')]
class CreateRecord extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'model' => ['required', 'string', 'in:'.implode(',', ContentModels::keys())],
            'attributes' => ['required', 'array', 'min:1'],
        ]);

        $model = ContentModels::make($data['model']);
        $ignored = array_values(array_diff(array_keys($data['attributes']), $model->getFillable()));

        try {
            $record = $model->newQuery()->create($data['attributes']);
            Audit::log($request, 'create-record', 'create', "{$data['model']}#{$record->getKey()}", $data, 'created');

            return Response::json([
                'created' => true,
                'model' => $data['model'],
                'record' => $record->fresh()->toArray(),
                'ignored_fields' => $ignored,
            ]);
        } catch (Throwable $e) {
            Audit::log($request, 'create-record', 'create', $data['model'], $data, $e->getMessage(), false);

            return Response::error('Create failed: '.$e->getMessage());
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'model' => $schema->string()->enum(ContentModels::keys())->description('Content type: '.ContentModels::describe())->required(),
            'attributes' => $schema->object()->description('Field values for the new record, e.g. {"title": "...", "is_active": true}.')->required(),
        ];
    }
}
