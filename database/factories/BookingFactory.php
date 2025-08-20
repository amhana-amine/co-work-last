<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Space;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startTime = $this->faker->dateTimeBetween('+1 day', '+30 days');
        $startTime = Carbon::instance($startTime)->setMinute(0)->setSecond(0);

        $durationHours = $this->faker->numberBetween(1, 8);
        $endTime = $startTime->copy()->addHours($durationHours);

        $pricePerHour = $this->faker->randomFloat(2, 15, 50);
        $totalPrice = $pricePerHour * $durationHours;

        return [
            'user_id' => User::factory(),
            'space_id' => Space::factory(),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $durationHours,
            'total_price' => $totalPrice,
            'status' => $this->faker->randomElement(['confirmed', 'pending', 'cancelled']),
            'notes' => $this->faker->optional(0.7)->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the booking is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
        ]);
    }

    /**
     * Indicate that the booking is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Indicate that the booking is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }

    /**
     * Create a booking for today.
     */
    public function today(): static
    {
        $startTime = now()->addHours($this->faker->numberBetween(1, 10))->setMinute(0)->setSecond(0);
        $durationHours = $this->faker->numberBetween(1, 4);
        $endTime = $startTime->copy()->addHours($durationHours);

        return $this->state(fn (array $attributes) => [
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $durationHours,
        ]);
    }

    /**
     * Create a booking for tomorrow.
     */
    public function tomorrow(): static
    {
        $startTime = now()->addDay()->setHour($this->faker->numberBetween(9, 17))->setMinute(0)->setSecond(0);
        $durationHours = $this->faker->numberBetween(1, 6);
        $endTime = $startTime->copy()->addHours($durationHours);

        return $this->state(fn (array $attributes) => [
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $durationHours,
        ]);
    }

    /**
     * Create a past booking.
     */
    public function past(): static
    {
        $startTime = $this->faker->dateTimeBetween('-30 days', '-1 day');
        $startTime = Carbon::instance($startTime)->setMinute(0)->setSecond(0);
        $durationHours = $this->faker->numberBetween(1, 8);
        $endTime = $startTime->copy()->addHours($durationHours);

        return $this->state(fn (array $attributes) => [
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $durationHours,
            'status' => 'confirmed', // Past bookings are usually confirmed
        ]);
    }
}
