<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** An additional mailbox (Hostinger or any IMAP/SMTP provider) usable in the admin Inbox and Compose. */
class Mailbox extends Model
{
    protected $fillable = ['email', 'name', 'provider', 'username', 'password', 'imap_host', 'imap_port', 'imap_encryption', 'smtp_host', 'smtp_port', 'smtp_encryption', 'verified_at'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'encrypted',
        'verified_at' => 'datetime',
    ];

    public function folders(): HasMany
    {
        return $this->hasMany(InboxFolder::class);
    }

    /** The name used to sign in to the mail servers (usually the email address). */
    public function getLoginAttribute(): string
    {
        return $this->username ?: $this->email;
    }

    public function getProviderLabelAttribute(): string
    {
        return config("mail_providers.{$this->provider}.label", 'Custom server');
    }

    public function getLabelAttribute(): string
    {
        return $this->name ? "{$this->name} <{$this->email}>" : $this->email;
    }
}
