<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Only admin users holding a token with the "mcp:use" scope may reach the MCP server.
 * Runs after auth:api, so the user is already authenticated by an OAuth access token.
 */
class EnsureMcpAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('api');

        if (! $user || ! method_exists($user, 'canUseMcp') || ! $user->canUseMcp()) {
            return response()->json(['error' => 'forbidden', 'message' => 'This account is not permitted to use the MCP server.'], 403);
        }

        if (! $user->tokenCan('mcp:use')) {
            return response()->json(['error' => 'insufficient_scope', 'message' => 'The access token lacks the mcp:use scope.'], 403);
        }

        return $next($request);
    }
}
