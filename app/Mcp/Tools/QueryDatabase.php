<?php

namespace App\Mcp\Tools;

use App\Mcp\Support\Audit;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Throwable;

#[IsReadOnly]
#[Description('Run a read-only SQL query (SELECT, SHOW, DESCRIBE, EXPLAIN or WITH … SELECT) against the production database. Use "?" placeholders with "bindings". At most 500 rows are returned; secrets such as password hashes are redacted. Use execute-sql for changes.')]
class QueryDatabase extends Tool
{
    private const MAX_ROWS = 500;

    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'sql' => ['required', 'string', 'max:20000'],
            'bindings' => ['nullable', 'array'],
        ]);

        $sql = trim($data['sql']);
        $sql = rtrim($sql, "; \n\r\t");

        if (! preg_match('/^\s*(select|show|describe|desc|explain|with)\b/i', $sql)) {
            return Response::error('Only read-only statements are allowed here (SELECT, SHOW, DESCRIBE, EXPLAIN, WITH). Use execute-sql to change data.');
        }

        if (str_contains($sql, ';')) {
            return Response::error('Send one statement at a time.');
        }

        if (preg_match('/\b(insert|update|delete|replace|drop|alter|create|truncate|grant|revoke|rename|lock|set|call|load_file|into\s+outfile|into\s+dumpfile)\b/i', preg_replace("/'(?:[^'\\\\]|\\\\.)*'/", "''", $sql))) {
            return Response::error('This statement contains a write or administrative keyword. Use execute-sql for changes.');
        }

        try {
            $rows = DB::select($sql, $data['bindings'] ?? []);
            $truncated = count($rows) > self::MAX_ROWS;
            $rows = Audit::redact(array_slice($rows, 0, self::MAX_ROWS));

            return Response::json([
                'row_count' => count($rows),
                'truncated' => $truncated,
                'rows' => $rows,
            ]);
        } catch (Throwable $e) {
            return Response::error('Query failed: '.$e->getMessage());
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'sql' => $schema->string()->description('A single read-only SQL statement.')->required(),
            'bindings' => $schema->array()->description('Values for "?" placeholders, in order.'),
        ];
    }
}
