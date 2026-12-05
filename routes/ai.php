<?php

use App\Http\Controllers\McpClientRegistrationController;
use App\Http\Middleware\EnsureMcpAccess;
use App\Mcp\Servers\VtappServer;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Facades\Mcp;

/*
|--------------------------------------------------------------------------
| MCP (Model Context Protocol) server
|--------------------------------------------------------------------------
|
| https://<domain>/mcp lets an MCP client (Claude Code, Claude.ai) manage
| the database. Clients sign in with OAuth 2.1 (Passport): the browser opens
| the admin login, the user approves access, and the client receives a token
| with the "mcp:use" scope. Only users with isAdmin = 1 are accepted.
|
*/

// OAuth discovery documents + dynamic client registration.
Mcp::oauthRoutes();

// Replace the package's permissive registration endpoint with a strict, rate-limited one.
Route::post('oauth/register', McpClientRegistrationController::class)
    ->middleware('throttle:10,1')
    ->name('mcp.oauth.register');

Mcp::web('/mcp', VtappServer::class)
    ->middleware(['auth:api', EnsureMcpAccess::class, 'throttle:120,1'])
    ->name('mcp.server');
