<?php

use App\Http\Controllers\McpClientRegistrationController;
use App\Mcp\Servers\VtappServer;
use App\Mcp\Tools\DeleteRecord;
use App\Mcp\Tools\ExecuteSql;
use App\Mcp\Tools\QueryDatabase;
use App\Models\User;
use Laravel\Passport\Passport;

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

function mcpInitialize(): array
{
    return ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'initialize', 'params' => [
        'protocolVersion' => '2025-06-18', 'capabilities' => (object) [], 'clientInfo' => ['name' => 'test', 'version' => '1'],
    ]];
}

function mcpHeaders(): array
{
    return ['Accept' => 'application/json, text/event-stream'];
}

it('rejects requests without a token and points clients to OAuth discovery', function () {
    $this->postJson('/mcp', mcpInitialize(), mcpHeaders())
        ->assertUnauthorized()
        ->assertHeader('WWW-Authenticate');
});

it('rejects authenticated users who are not admins', function () {
    Passport::actingAs(User::factory()->create(['isAdmin' => '0']), ['mcp:use'], 'api');

    $this->postJson('/mcp', mcpInitialize(), mcpHeaders())->assertForbidden();
});

it('rejects admin tokens without the mcp:use scope', function () {
    Passport::actingAs(User::factory()->create(['isAdmin' => '1']), [], 'api');

    $this->postJson('/mcp', mcpInitialize(), mcpHeaders())->assertForbidden();
});

it('lets admins with the mcp:use scope connect', function () {
    Passport::actingAs(User::factory()->create(['isAdmin' => '1']), ['mcp:use'], 'api');

    $this->postJson('/mcp', mcpInitialize(), mcpHeaders())
        ->assertOk()
        ->assertJsonPath('result.serverInfo.name', 'VTAPP Production');
});

it('only accepts loopback and approved HTTPS redirect URIs for client registration', function (string $uri, bool $allowed) {
    expect(McpClientRegistrationController::isAllowedRedirect($uri))->toBe($allowed);
})->with([
    ['http://localhost:53682/callback', true],
    ['http://127.0.0.1:9000/cb', true],
    ['https://claude.ai/api/mcp/auth_callback', true],
    ['https://evil.example/callback', false],
    ['http://claude.ai/callback', false],
    ['https://claude.ai.evil.example/cb', false],
    ['https://user:pass@claude.ai/cb', false],
    ['javascript:alert(1)', false],
]);

it('blocks writes through the read-only query tool', function () {
    VtappServer::tool(QueryDatabase::class, ['sql' => 'DELETE FROM users'])->assertHasErrors();
    VtappServer::tool(QueryDatabase::class, ['sql' => 'SELECT 1; DROP TABLE users'])->assertHasErrors();
});

it('requires confirmation for destructive tools', function () {
    VtappServer::tool(ExecuteSql::class, ['sql' => 'DELETE FROM users'])->assertHasErrors();
    VtappServer::tool(DeleteRecord::class, ['model' => 'reviews', 'id' => 1])->assertHasErrors();
});
