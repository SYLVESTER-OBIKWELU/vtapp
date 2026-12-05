<?php

namespace App\Mcp\Support;

use App\Models\McpAuditLog;
use Illuminate\Support\Str;
use Laravel\Mcp\Request;
use Throwable;

final class Audit
{
    /**
     * Record an MCP action. Never lets a logging failure break the tool call.
     */
    public static function log(Request $request, string $tool, string $action, ?string $target, array $arguments, string $result, bool $success = true): void
    {
        try {
            $user = $request->user('api');
            $client = null;

            $token = $user && method_exists($user, 'currentAccessToken') ? $user->currentAccessToken() : null;
            $clientId = $token?->oauth_client_id ?? null;
            if ($clientId) {
                $client = \Laravel\Passport\Passport::client()->newQuery()->find($clientId)?->name;
            }

            McpAuditLog::create([
                'user_id' => $user?->getAuthIdentifier(),
                'tool' => $tool,
                'action' => $action,
                'target' => $target,
                'arguments' => $arguments,
                'result' => Str::limit($result, 2000),
                'success' => $success,
                'ip' => request()->ip(),
                'client' => $client,
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * Mask secrets in query output.
     */
    public static function redact(array $rows): array
    {
        $sensitive = ['password', 'remember_token', 'secret', 'token', 'two_factor_secret', 'two_factor_recovery_codes'];

        return array_map(function ($row) use ($sensitive) {
            $row = (array) $row;
            foreach ($row as $column => $value) {
                if (in_array(strtolower((string) $column), $sensitive, true) && $value !== null) {
                    $row[$column] = '[redacted]';
                }
            }

            return $row;
        }, $rows);
    }
}
