<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        'brand_id',
        'model',
        'body_type',
        'year',
        'power_hp',
        'price_per_day',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'brand_id' => 'integer',
            'year' => 'integer',
            'power_hp' => 'integer',
            'price_per_day' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
