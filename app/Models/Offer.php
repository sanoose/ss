<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offer extends Model
{
    protected $guarded  = [] ;  

    public function company(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Company::class);
    }

        public function offersDetails(): HasMany
    {
        return $this->hasMany(\App\Models\OfferDetail::class);
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function scopeFilter($q, array $filters)
    {
        $q->when($filters['search'] ?? null, function ($qq, $v) {
            $like = "%{$v}%";
            $qq->where('name', 'like', $like);
        });

        $q->when($filters['offer_type'] ?? null, fn($qq, $v) => $qq->where('offer_type', (int)$v));
        $q->when($filters['company_id'] ?? null, fn($qq, $v) => $qq->where('company_id', (int)$v));
    }
}
