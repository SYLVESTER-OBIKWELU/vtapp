<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('VTAPP Production')]
#[Version('1.0.0')]
#[Instructions(<<<'MD'
Manage the live vtapp.com.ng database. Changes take effect immediately on the public website.

Guidelines:
- Start with describe-database or list-records to understand the data before changing it.
- Prefer create-record / update-record / delete-record for content (projects, reviews, messages, newsletter subscribers, settings). They respect each model's writable fields and record previous values.
- Use query-database for read-only SQL and execute-sql only when the record tools cannot do the job. Run UPDATE/DELETE with dry_run first to check the affected row count.
- Confirm destructive actions with the user before setting confirm: true.
- Every change is recorded; view-audit-log shows recent changes and previous values for reverting.
MD)]
class VtappServer extends Server
{
    protected array $tools = [
        Tools\DescribeDatabase::class,
        Tools\ListRecords::class,
        Tools\GetRecord::class,
        Tools\CreateRecord::class,
        Tools\UpdateRecord::class,
        Tools\DeleteRecord::class,
        Tools\QueryDatabase::class,
        Tools\ExecuteSql::class,
        Tools\ViewAuditLog::class,
    ];

    protected array $resources = [];

    protected array $prompts = [];
}
