<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Space extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price_per_hour',
        'capacity',
        'type',
        'cover_image',
        'is_available',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'capacity' => 'integer',
        'is_available' => 'boolean',
    ];

    /**
     * Get the bookings for the space.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the features for the space.
     */
    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'space_features');
    }

    /**
     * Check if space is available for a given time period
     */
    public function isAvailableForPeriod($startTime, $endTime): bool
    {
        return !$this->bookings()
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>=', $endTime);
                    });
            })
            ->exists();
    }

    /**
     * Get confirmed bookings for the space
     */
    public function confirmedBookings(): HasMany
    {
        return $this->bookings()->where('status', 'confirmed');
    }
}
