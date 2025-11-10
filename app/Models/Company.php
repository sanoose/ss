<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $guarded = [] ;




    /* سكوابات الفلترة */
    public function scopeFilter($q, array $filters)
    {
        $q->when($filters['search'] ?? null, function ($qq, $v) {
            $like = "%{$v}%";
            $qq->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)  ; 
            });
        });

        $q->when($filters['city_id'] ?? null, fn($qq, $v) => $qq->where('city_id', (int)$v));
        $q->when($filters['is_active'] ?? null, fn($qq, $v) => $qq->where('is_active', (int)$v));
    }

    /* مسار الشعار كاملاً للاستخدام في الواجهة */
    // public function getLogoUrlAttribute(): ?string
    // {
    //     return $this->company_logo ? asset('storage/'.$this->company_logo) : null;
    // }
    /* علاقات */
        public function city(): BelongsTo
    {
        return $this->belongsTo(\App\Models\City::class);
    }
        public function offer (): HasMany
    {
        return $this->hasMany(\App\Models\Offer::class);
    }

}
