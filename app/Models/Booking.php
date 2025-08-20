<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'space_id',
        'start_time',
        'end_time',
        'total_price',
        'duration_hours',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'total_price' => 'decimal:2',
        'duration_hours' => 'integer',
    ];

    /**
     * Get the user that owns the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the space that is booked.
     */
    public function space(): BelongsTo
    {
        return $this->belongsTo(Space::class);
    }

    /**
     * Calculate total price based on duration and space price
     */
    public function calculateTotalPrice(): float
    {
        $hours = $this->start_time->diffInHours($this->end_time);
        return $hours * $this->space->price_per_hour;
    }

    /**
     * Check if booking is active (confirmed and current)
     */
    public function isActive(): bool
    {
        return $this->status === 'confirmed' &&
               $this->start_time <= now() &&
               $this->end_time >= now();
    }

    /**
     * Check if booking is upcoming
     */
    public function isUpcoming(): bool
    {
        return $this->status === 'confirmed' && $this->start_time > now();
    }

    /**
     * Check if booking is past
     */
    public function isPast(): bool
    {
        return $this->end_time < now();
    }
}
