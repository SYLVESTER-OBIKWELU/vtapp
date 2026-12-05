<?php

namespace App\Mcp\Tools;

use App\Mcp\Support\Audit;
use App\Mcp\Support\ContentModels;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Throwable;

#[IsIdempotent]
#[Description('Update fields on an existing content record. Only writable fields change; the previous values are recorded in the audit log so changes can be reverted.')]
class UpdateRecord extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'model' => ['required', 'string', 'in:'.implode(',', ContentModels::keys())],
            'id' => ['required', 'integer', 'min:1'],
            'attributes' => ['required', 'array', 'min:1'],
        ]);

        $model = ContentModels::make($data['model']);
        $record = $model->newQuery()->find($data['id']);
        $target = "{$data['model']}#{$data['id']}";

        if (! $record) {
            return Response::error("No {$data['model']} record with id {$data['id']}.");
        }

        $ignored = array_values(array_diff(array_keys($data['attributes']), $model->getFillable()));

        try {
            $record->fill($data['attributes']);
            $changes = collect($record->getDirty())->keys();
            $before = $changes->mapWithKeys(fn ($k) => [$k => $record->getOriginal($k)])->all();
            $record->save();

            Audit::log($request, 'update-record', 'update', $target, $data + ['previous' => $before], 'updated: '.$changes->implode(', '));

            return Response::json([
                'updated' => $changes->isNotEmpty(),
                'changed_fields' => $changes->all(),
                'previous_values' => $before,
                'ignored_fields' => $ignored,
                'record' => $record->fresh()->toArray(),
            ]);
        } catch (Throwable $e) {
            Audit::log($request, 'update-record', 'update', $target, $data, $e->getMessage(), false);

            return Response::error('Update failed: '.$e->getMessage());
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'model' => $schema->string()->enum(ContentModels::keys())->description('Content type: '.ContentModels::describe())->required(),
            'id' => $schema->integer()->description('Record ID.')->required(),
            'attributes' => $schema->object()->description('Fields to change and their new values.')->required(),
        ];
    }
}
