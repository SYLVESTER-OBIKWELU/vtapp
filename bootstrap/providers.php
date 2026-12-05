<?php

return [
    App\Providers\AppServiceProvider::class,

    // Registered explicitly as well as via package discovery: vendor/ is committed
    // but bootstrap/cache/packages.php is not, so a server whose cached package
    // manifest predates these packages would otherwise never load them (the MCP
    // endpoint and OAuth routes would return 404).
    Laravel\Passport\PassportServiceProvider::class,
    Laravel\Mcp\Server\McpServiceProvider::class,
];
