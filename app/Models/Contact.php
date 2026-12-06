<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'body',
        'status',
        'ip',
    ];

    public function responses(): HasMany
    {
        return $this->hasMany(Response::class);
    }

    public function scopeSearch($query, $value)
    {
        $value = trim((string) $value);

        // Grouped so it combines safely with other filters (e.g. status).
        return $query->when($value !== '', fn ($q) => $q->where(function ($q) use ($value) {
            $q->where('name', 'like', "%{$value}%")
                ->orWhere('email', 'like', "%{$value}%")
                ->orWhere('subject', 'like', "%{$value}%");
        }));
    }
}
