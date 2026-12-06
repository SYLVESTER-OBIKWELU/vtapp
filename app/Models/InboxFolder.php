<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InboxFolder extends Model
{
    protected $fillable = ['key', 'path', 'name', 'uidvalidity', 'last_uid', 'total', 'unread', 'synced_at'];

    protected $casts = ['synced_at' => 'datetime'];

    /** Display order and labels for the folders the inbox syncs. */
    public const LABELS = [
        'inbox' => ['Inbox', 'bi-inbox'],
        'sent' => ['Sent', 'bi-send'],
        'junk' => ['Spam', 'bi-exclamation-octagon'],
        'trash' => ['Trash', 'bi-trash3'],
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(InboxMessage::class);
    }
}
