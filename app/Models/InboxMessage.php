<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InboxMessage extends Model
{
    protected $fillable = [
        'inbox_folder_id', 'uid', 'message_id', 'in_reply_to', 'references', 'thread_id', 'from_name', 'from_email',
        'to', 'cc', 'reply_to', 'subject', 'snippet', 'html', 'text', 'attachments', 'seen', 'flagged', 'answered', 'sent_at',
    ];

    protected $casts = [
        'to' => 'array',
        'cc' => 'array',
        'reply_to' => 'array',
        'attachments' => 'array',
        'seen' => 'boolean',
        'flagged' => 'boolean',
        'answered' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(InboxFolder::class, 'inbox_folder_id');
    }

    public function scopeSearch($query, ?string $value)
    {
        $value = trim((string) $value);

        return $query->when($value !== '', fn ($q) => $q->where(function ($q) use ($value) {
            $q->where('subject', 'like', "%{$value}%")
                ->orWhere('from_email', 'like', "%{$value}%")
                ->orWhere('from_name', 'like', "%{$value}%")
                ->orWhere('to', 'like', "%{$value}%")
                ->orWhere('snippet', 'like', "%{$value}%");
        }));
    }

    /** Name or address of the sender, for lists. */
    public function getSenderAttribute(): string
    {
        return $this->from_name ?: ($this->from_email ?: 'Unknown sender');
    }

    /** First recipient, for the Sent folder list. */
    public function getRecipientAttribute(): string
    {
        $first = $this->to[0] ?? null;

        return $first ? ($first['name'] ?: $first['email']) : 'No recipient';
    }
}
