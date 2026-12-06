<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Response extends Model
{
    protected $fillable = [
        'contact_id',
        'email',
        'body',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /** @deprecated Kept for older views; use contact(). */
    public function message()
    {
        return $this->hasOne(Contact::class, 'id', 'contact_id');
    }

    public function scopeSearch($query, $value)
    {
        $value = trim((string) $value);

        return $query->when($value !== '', fn ($q) => $q->where(function ($q) use ($value) {
            $q->where('email', 'like', "%{$value}%")
                ->orWhereHas('contact', fn ($c) => $c->where('subject', 'like', "%{$value}%")->orWhere('name', 'like', "%{$value}%"));
        }));
    }
}
