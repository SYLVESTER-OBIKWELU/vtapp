<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** An additional Hostinger mailbox usable in the admin Inbox and Compose. */
class Mailbox extends Model
{
    protected $fillable = ['email', 'name', 'password', 'imap_host', 'imap_port', 'smtp_host', 'smtp_port', 'verified_at'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'encrypted',
        'verified_at' => 'datetime',
    ];

    public function folders(): HasMany
    {
        return $this->hasMany(InboxFolder::class);
    }

    public function getLabelAttribute(): string
    {
        return $this->name ? "{$this->name} <{$this->email}>" : $this->email;
    }
}
