<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Record of every change (and raw query) made through the production MCP server.
 */
class McpAuditLog extends Model
{
    protected $fillable = [
        'user_id', 'tool', 'action', 'target', 'arguments', 'result', 'success', 'ip', 'client',
    ];

    protected $casts = [
        'arguments' => 'array',
        'success' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
