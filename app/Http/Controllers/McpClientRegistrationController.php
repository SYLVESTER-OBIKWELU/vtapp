<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Mcp\Server\Http\Controllers\OAuthRegisterController;
use Laravel\Passport\ClientRepository;

/**
 * OAuth dynamic client registration for MCP clients, with strict redirect URIs.
 *
 * Replaces the package default (which accepts any redirect URI) so a third party
 * cannot register a client that sends authorisation codes to their own site.
 * Allowed: loopback callbacks on any port (Claude Code, MCP Inspector) and the
 * HTTPS hosts listed in config('mcp.redirect_domains').
 */
class McpClientRegistrationController extends OAuthRegisterController
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_name' => ['nullable', 'string', 'max:100'],
            'redirect_uris' => ['required', 'array', 'min:1', 'max:5'],
            'redirect_uris.*' => ['required', 'string', 'max:500', function (string $attribute, $value, $fail): void {
                if (! self::isAllowedRedirect($value)) {
                    $fail('The redirect URI is not permitted.');
                }
            }],
        ]);

        $client = app(ClientRepository::class)->createAuthorizationCodeGrantClient(
            name: $validated['client_name'] ?? $request->string('name')->limit(100)->toString() ?: 'MCP client',
            redirectUris: $validated['redirect_uris'],
            confidential: false,
            user: null,
            enableDeviceFlow: false,
        );

        return response()->json([
            'client_id' => (string) $client->id,
            'client_name' => $client->name,
            'grant_types' => $client->grant_types,
            'response_types' => ['code'],
            'redirect_uris' => $client->redirect_uris,
            'scope' => 'mcp:use',
            'token_endpoint_auth_method' => 'none',
        ], 201);
    }

    public static function isAllowedRedirect(string $uri): bool
    {
        $parts = parse_url($uri);

        if (! $parts || empty($parts['scheme']) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        $scheme = strtolower($parts['scheme']);
        $host = strtolower($parts['host']);

        // Native/CLI clients listen on the loopback interface with a random port.
        if ($scheme === 'http' && in_array($host, ['localhost', '127.0.0.1', '[::1]', '::1'], true)) {
            return true;
        }

        if ($scheme !== 'https') {
            return false;
        }

        foreach (config('mcp.redirect_domains', []) as $allowed) {
            $allowedHost = strtolower((string) parse_url($allowed, PHP_URL_HOST));
            if ($allowedHost !== '' && $host === $allowedHost) {
                return true;
            }
        }

        return false;
    }
}
