<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Throwable;

#[IsReadOnly]
#[Description('Describe the production database. Without arguments, lists every table with its row count. With "table", returns that table\'s columns, types, nullability and defaults. Use this before writing SQL.')]
class DescribeDatabase extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate(['table' => ['nullable', 'string', 'max:64', 'regex:/^[A-Za-z0-9_]+$/']]);

        try {
            if (! empty($data['table'])) {
                if (! Schema::hasTable($data['table'])) {
                    return Response::error("Table [{$data['table']}] does not exist.");
                }

                return Response::json([
                    'table' => $data['table'],
                    'rows' => DB::table($data['table'])->count(),
                    'columns' => collect(Schema::getColumns($data['table']))->map(fn ($c) => [
                        'name' => $c['name'],
                        'type' => $c['type'],
                        'nullable' => $c['nullable'],
                        'default' => $c['default'],
                    ])->all(),
                    'indexes' => collect(Schema::getIndexes($data['table']))->map(fn ($i) => [
                        'name' => $i['name'], 'columns' => $i['columns'], 'unique' => $i['unique'], 'primary' => $i['primary'],
                    ])->all(),
                ]);
            }

            $database = DB::connection()->getDatabaseName();
            $tables = collect(Schema::getTables($database))->map(fn ($t) => [
                'table' => $t['name'],
                'rows' => DB::table($t['name'])->count(),
            ])->values()->all();

            return Response::json(['database' => DB::connection()->getDatabaseName(), 'tables' => $tables]);
        } catch (Throwable $e) {
            return Response::error('Could not describe the database: '.$e->getMessage());
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'table' => $schema->string()->description('Optional table name to describe in detail.'),
        ];
    }
}
