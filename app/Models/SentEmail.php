<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SentEmail extends Model
{
    protected $fillable = [
        'user_id', 'mailbox_id', 'type', 'mode', 'subject', 'body', 'to', 'cc', 'bcc',
        'recipient_count', 'sent_count', 'failed_count', 'failures', 'status', 'sent_at',
    ];

    protected $casts = [
        'to' => 'array',
        'cc' => 'array',
        'bcc' => 'array',
        'failures' => 'array',
        'sent_at' => 'datetime',
    ];

    public function mailbox(): BelongsTo
    {
        return $this->belongsTo(Mailbox::class);
    }

    public function scopeForMailbox($query, ?int $mailboxId)
    {
        return $mailboxId ? $query->where('mailbox_id', $mailboxId) : $query->whereNull('mailbox_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSearch($query, ?string $value)
    {
        $value = trim((string) $value);

        return $query->when($value !== '', fn ($q) => $q->where(function ($q) use ($value) {
            $q->where('subject', 'like', "%{$value}%")
                ->orWhere('to', 'like', "%{$value}%")
                ->orWhere('cc', 'like', "%{$value}%");
        }));
    }
}
