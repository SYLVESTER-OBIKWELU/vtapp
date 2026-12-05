<?php

namespace App\Mcp\Tools;

use App\Mcp\Support\ContentModels;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('Fetch one content record by ID with all of its fields, plus the list of fields that can be written.')]
class GetRecord extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'model' => ['required', 'string', 'in:'.implode(',', ContentModels::keys())],
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $model = ContentModels::make($data['model']);
        $record = $model->newQuery()->find($data['id']);

        if (! $record) {
            return Response::error("No {$data['model']} record with id {$data['id']}.");
        }

        return Response::json([
            'model' => $data['model'],
            'writable_fields' => $model->getFillable(),
            'record' => $record->toArray(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'model' => $schema->string()->enum(ContentModels::keys())->description('Content type: '.ContentModels::describe())->required(),
            'id' => $schema->integer()->description('Record ID.')->required(),
        ];
    }
}
