<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flight extends Model
{
      protected $guarded  = [] ;   

    public function company(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function scopeFilter($q, array $filters)
    {
        $q->when($filters['search'] ?? null, function ($qq, $v) {
            $like = "%{$v}%";
            $qq->where(function ($w) use ($like) {
                $w->where('from_airport', 'like', $like)
                  ->orWhere('to_airport', 'like', $like)
                  ->orWhere('phone', 'like', $like);
            });
        });

        $q->when($filters['company_id'] ?? null, fn($qq, $v) => $qq->where('company_id', $v));
        $q->when($filters['is_active'] ?? null, fn($qq, $v) => $qq->where('is_active', $v));
    }
}
