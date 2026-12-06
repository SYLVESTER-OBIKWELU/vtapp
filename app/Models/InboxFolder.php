<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InboxFolder extends Model
{
    protected $fillable = ['mailbox_id', 'key', 'path', 'name', 'uidvalidity', 'last_uid', 'total', 'unread', 'synced_at'];

    protected $casts = ['synced_at' => 'datetime'];

    /** Display order and labels for the folders the inbox syncs. */
    public const LABELS = [
        'inbox' => ['Inbox', 'icon-inbox'],
        'sent' => ['Sent', 'icon-send'],
        'drafts' => ['Drafts', 'icon-pencil'],
        'junk' => ['Spam', 'icon-exclamation-octagon'],
        'trash' => ['Trash', 'icon-trash3'],
    ];

    public function mailbox(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Mailbox::class);
    }

    /** Folders of one mailbox (null = the default .env mailbox). */
    public function scopeForMailbox($query, ?int $mailboxId)
    {
        return $mailboxId ? $query->where('mailbox_id', $mailboxId) : $query->whereNull('mailbox_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(InboxMessage::class);
    }
}
