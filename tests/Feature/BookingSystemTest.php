<?php

use App\Models\User;
use App\Models\Space;
use App\Models\Booking;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    // Create roles
    Role::create(['name' => 'admin']);
    Role::create(['name' => 'member']);
});

test('member can create booking', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create([
        'is_available' => true,
        'price_per_hour' => 25.00
    ]);

    $bookingData = [
        'space_id' => $space->id,
        'date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '09:00',
        'duration' => 2,
        'notes' => 'Team meeting'
    ];

    $response = $this->actingAs($member)->post('/bookings', $bookingData);

    $response->assertRedirect();
    $this->assertDatabaseHas('bookings', [
        'user_id' => $member->id,
        'space_id' => $space->id,
        'duration_hours' => 2,
        'total_price' => 50.00, // 2 hours * $25
        'status' => 'confirmed'
    ]);
});

test('guest cannot create booking', function () {
    $space = Space::factory()->create(['is_available' => true]);

    $bookingData = [
        'space_id' => $space->id,
        'date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '09:00',
        'duration' => 2
    ];

    $response = $this->post('/bookings', $bookingData);

    $response->assertRedirect('/login');
});

test('booking validation prevents past dates', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create(['is_available' => true]);

    $bookingData = [
        'space_id' => $space->id,
        'date' => now()->subDay()->format('Y-m-d'), // Yesterday
        'start_time' => '09:00',
        'duration' => 2
    ];

    $response = $this->actingAs($member)->post('/bookings', $bookingData);

    $response->assertSessionHasErrors(['date']);
});

test('booking validation prevents overlapping bookings', function () {
    $member1 = User::factory()->create();
    $member1->assignRole('member');

    $member2 = User::factory()->create();
    $member2->assignRole('member');

    $space = Space::factory()->create(['is_available' => true]);

    $tomorrow = now()->addDay();

    // Create first booking
    Booking::create([
        'user_id' => $member1->id,
        'space_id' => $space->id,
        'start_time' => $tomorrow->setTime(9, 0),
        'end_time' => $tomorrow->copy()->setTime(11, 0),
        'duration_hours' => 2,
        'total_price' => 50.00,
        'status' => 'confirmed'
    ]);

    // Try to create overlapping booking
    $bookingData = [
        'space_id' => $space->id,
        'date' => $tomorrow->format('Y-m-d'),
        'start_time' => '10:00', // Overlaps with existing booking
        'duration' => 2
    ];

    $response = $this->actingAs($member2)->post('/bookings', $bookingData);

    $response->assertSessionHasErrors(['time']);
});

test('member can view their bookings', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create();

    // Create bookings for this member
    Booking::factory()->count(3)->create([
        'user_id' => $member->id,
        'space_id' => $space->id
    ]);

    // Create booking for another user
    $otherMember = User::factory()->create();
    $otherMember->assignRole('member');
    Booking::factory()->create([
        'user_id' => $otherMember->id,
        'space_id' => $space->id
    ]);

    $response = $this->actingAs($member)->get('/bookings');

    $response->assertStatus(200);
    $response->assertViewIs('bookings.index');
});

test('member can cancel their own booking', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create();

    $booking = Booking::factory()->create([
        'user_id' => $member->id,
        'space_id' => $space->id,
        'status' => 'confirmed',
        'start_time' => now()->addDay()
    ]);

    $response = $this->actingAs($member)->patch("/bookings/{$booking->id}/cancel");

    $response->assertRedirect();
    $this->assertDatabaseHas('bookings', [
        'id' => $booking->id,
        'status' => 'cancelled'
    ]);
});

test('member cannot cancel other users booking', function () {
    $member1 = User::factory()->create();
    $member1->assignRole('member');

    $member2 = User::factory()->create();
    $member2->assignRole('member');

    $space = Space::factory()->create();

    $booking = Booking::factory()->create([
        'user_id' => $member1->id,
        'space_id' => $space->id,
        'status' => 'confirmed'
    ]);

    $response = $this->actingAs($member2)->patch("/bookings/{$booking->id}/cancel");

    $response->assertStatus(403);
});

test('booking price calculation is correct', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create([
        'is_available' => true,
        'price_per_hour' => 30.00
    ]);

    $bookingData = [
        'space_id' => $space->id,
        'date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '14:00',
        'duration' => 3, // 3 hours
        'notes' => 'Workshop session'
    ];

    $response = $this->actingAs($member)->post('/bookings', $bookingData);

    $response->assertRedirect();
    $this->assertDatabaseHas('bookings', [
        'user_id' => $member->id,
        'space_id' => $space->id,
        'duration_hours' => 3,
        'total_price' => 90.00 // 3 hours * $30
    ]);
});

test('available slots endpoint returns correct data', function () {
    $space = Space::factory()->create(['is_available' => true]);

    // Create existing booking
    Booking::factory()->create([
        'space_id' => $space->id,
        'start_time' => now()->addDay()->setTime(10, 0),
        'end_time' => now()->addDay()->setTime(12, 0),
        'status' => 'confirmed'
    ]);

    $response = $this->get("/bookings/available-slots/{$space->id}?date=" . now()->addDay()->format('Y-m-d'));

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'slots' => [
            '*' => [
                'start',
                'label',
                'available'
            ]
        ]
    ]);
});
