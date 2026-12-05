<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Redirect Domains
    |--------------------------------------------------------------------------
    |
    | HTTPS hosts that OAuth clients may use as redirect URIs when registering
    | with the MCP server. Loopback callbacks (http://localhost:<port>/...,
    | used by Claude Code) are always allowed; see
    | App\Http\Controllers\McpClientRegistrationController.
    |
    */

    'redirect_domains' => [
        'https://claude.ai',
        'https://claude.com',
    ],

];
