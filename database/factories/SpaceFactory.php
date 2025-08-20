<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Space>
 */
class SpaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['meeting room', 'workspace', 'office', 'desk', 'conference hall', 'study room'];

        return [
            'title' => $this->faker->words(3, true) . ' ' . $this->faker->randomElement(['Room', 'Space', 'Office']),
            'description' => $this->faker->paragraph(3),
            'price_per_hour' => $this->faker->randomFloat(2, 10, 100),
            'capacity' => $this->faker->numberBetween(1, 50),
            'type' => $this->faker->randomElement($types),
            'is_available' => $this->faker->boolean(80), // 80% chance of being available
            'cover_image' => null, // Will be set in tests if needed
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the space is available.
     */
    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_available' => true,
        ]);
    }

    /**
     * Indicate that the space is unavailable.
     */
    public function unavailable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_available' => false,
        ]);
    }

    /**
     * Create a meeting room.
     */
    public function meetingRoom(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'meeting room',
            'capacity' => $this->faker->numberBetween(4, 20),
            'price_per_hour' => $this->faker->randomFloat(2, 20, 60),
        ]);
    }

    /**
     * Create a workspace.
     */
    public function workspace(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'workspace',
            'capacity' => $this->faker->numberBetween(10, 50),
            'price_per_hour' => $this->faker->randomFloat(2, 15, 40),
        ]);
    }
}
