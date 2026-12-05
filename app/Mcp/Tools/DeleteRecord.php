<?php

namespace App\Mcp\Tools;

use App\Mcp\Support\Audit;
use App\Mcp\Support\ContentModels;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Throwable;

#[IsDestructive]
#[Description('Permanently delete one content record. Requires "confirm": true. The full record is saved to the audit log before deletion.')]
class DeleteRecord extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'model' => ['required', 'string', 'in:'.implode(',', ContentModels::keys())],
            'id' => ['required', 'integer', 'min:1'],
            'confirm' => ['required', 'accepted'],
        ]);

        $record = ContentModels::make($data['model'])->newQuery()->find($data['id']);
        $target = "{$data['model']}#{$data['id']}";

        if (! $record) {
            return Response::error("No {$data['model']} record with id {$data['id']}.");
        }

        try {
            $snapshot = $record->toArray();
            $record->delete();
            Audit::log($request, 'delete-record', 'delete', $target, $data + ['deleted_record' => $snapshot], 'deleted');

            return Response::json(['deleted' => true, 'model' => $data['model'], 'id' => $data['id'], 'deleted_record' => $snapshot]);
        } catch (Throwable $e) {
            Audit::log($request, 'delete-record', 'delete', $target, $data, $e->getMessage(), false);

            return Response::error('Delete failed: '.$e->getMessage());
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'model' => $schema->string()->enum(ContentModels::keys())->description('Content type: '.ContentModels::describe())->required(),
            'id' => $schema->integer()->description('Record ID.')->required(),
            'confirm' => $schema->boolean()->description('Must be true to delete.')->required(),
        ];
    }
}
