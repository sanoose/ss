<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hotel extends Model
{
  protected $guarded  = [] ;  

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Company::class);
    }

    /* سكوپ الفلترة */
    public function scopeFilter($q, array $filters)
    {
        $q->when($filters['search'] ?? null, function ($qq, $v) {
            $like = "%{$v}%";
            $qq->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                  ->orWhere('nearest_landmark', 'like', $like);
            });
        });

        $q->when($filters['city'] ?? null, fn($qq, $v) => $qq->where('city', $v));
        $q->when($filters['stars'] ?? null, fn($qq, $v) => $qq->where('stars', $v));
        $q->when($filters['company_id'] ?? null, fn($qq, $v) => $qq->where('company_id', $v));
    }

 
}
