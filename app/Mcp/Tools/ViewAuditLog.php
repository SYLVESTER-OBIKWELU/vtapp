<?php

namespace App\Mcp\Tools;

use App\Models\McpAuditLog;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly]
#[Description('Show recent changes made through this MCP server (who, what, when, and previous values for updates and deletes). Useful for reviewing or reverting changes.')]
class ViewAuditLog extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'tool' => ['nullable', 'string', 'max:100'],
        ]);

        $logs = McpAuditLog::with('user:id,name,email')
            ->when($data['tool'] ?? null, fn ($q, $tool) => $q->where('tool', $tool))
            ->latest()->orderByDesc('id')->take($data['limit'] ?? 20)->get()
            ->map(fn ($log) => [
                'id' => $log->id,
                'at' => $log->created_at?->toIso8601String(),
                'user' => $log->user?->email,
                'client' => $log->client,
                'tool' => $log->tool,
                'action' => $log->action,
                'target' => $log->target,
                'success' => $log->success,
                'result' => $log->result,
                'arguments' => $log->arguments,
            ]);

        return Response::json(['entries' => $logs->all()]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'limit' => $schema->integer()->description('Entries to return, 1–100 (default 20).'),
            'tool' => $schema->string()->description('Filter by tool name, e.g. execute-sql.'),
        ];
    }
}
