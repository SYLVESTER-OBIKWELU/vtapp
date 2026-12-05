<?php

namespace App\Mcp\Tools;

use App\Mcp\Support\Audit;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Throwable;

#[IsDestructive]
#[Description('Execute a single SQL statement that changes the production database (INSERT, UPDATE, DELETE, ALTER, CREATE, DROP, …). Requires "confirm": true. Data changes (INSERT/UPDATE/DELETE) run in a transaction and are rolled back when "dry_run" is true, returning the affected-row count without saving. Every call is written to the audit log. Prefer the record tools for content edits.')]
class ExecuteSql extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'sql' => ['required', 'string', 'max:50000'],
            'bindings' => ['nullable', 'array'],
            'confirm' => ['required', 'accepted'],
            'dry_run' => ['nullable', 'boolean'],
        ]);

        $sql = rtrim(trim($data['sql']), "; \n\r\t");
        $bindings = $data['bindings'] ?? [];
        $dryRun = (bool) ($data['dry_run'] ?? false);

        if (str_contains(preg_replace("/'(?:[^'\\\\]|\\\\.)*'/", "''", $sql), ';')) {
            return Response::error('Send one statement at a time.');
        }

        $isDml = (bool) preg_match('/^\s*(insert|update|delete|replace)\b/i', $sql);

        if ($dryRun && ! $isDml) {
            return Response::error('dry_run is only supported for INSERT, UPDATE, DELETE and REPLACE (MySQL commits schema changes immediately).');
        }

        try {
            if ($isDml) {
                DB::beginTransaction();
                $affected = DB::affectingStatement($sql, $bindings);
                $dryRun ? DB::rollBack() : DB::commit();
            } else {
                DB::statement($sql, $bindings);
                $affected = null;
            }

            $summary = $dryRun
                ? "dry run: {$affected} row(s) would be affected (rolled back)"
                : ($isDml ? "{$affected} row(s) affected" : 'statement executed');

            Audit::log($request, 'execute-sql', $dryRun ? 'sql-dry-run' : 'sql', null, ['sql' => $sql, 'bindings' => $bindings], $summary);

            return Response::json([
                'executed' => ! $dryRun,
                'dry_run' => $dryRun,
                'affected_rows' => $affected,
                'message' => $summary,
            ]);
        } catch (Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            Audit::log($request, 'execute-sql', 'sql', null, ['sql' => $sql, 'bindings' => $bindings], $e->getMessage(), false);

            return Response::error('Statement failed: '.$e->getMessage());
        }
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'sql' => $schema->string()->description('A single SQL statement.')->required(),
            'bindings' => $schema->array()->description('Values for "?" placeholders, in order.'),
            'confirm' => $schema->boolean()->description('Must be true to run the statement.')->required(),
            'dry_run' => $schema->boolean()->description('For INSERT/UPDATE/DELETE: run inside a transaction and roll back, reporting affected rows only.'),
        ];
    }
}
