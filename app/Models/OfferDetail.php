<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferDetail extends Model
{
    protected $guarded = [ ];

    public function offer(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Offer::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Hotel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /** نطاق الفلترة */
   public function scopeFilter($q, array $filters)
{
        // dd($filters['duration_days_number']  ?? null ) ; 
    $q->when($filters['offer_id'] ?? null, fn($qq, $v) => $qq->where('offer_id', (int)$v));
    $q->when($filters['hotel_id'] ?? null, fn($qq, $v) => $qq->where('hotel_id', (int)$v));
    $q->when($filters['room_type'] ?? null, fn($qq, $v) => $qq->where('room_type', (int)$v));

    $q->when($filters['duration_days_number'] ?? null, fn($qq, $v) => 
    $qq->where('duration_days_number', (int)$v)
); 
}
}
