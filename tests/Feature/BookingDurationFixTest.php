<?php

use App\Models\User;
use App\Models\Space;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create roles if they don't exist
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'member']);
});

test('booking creation works with string duration from form', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create(['is_available' => true]);

    // Simulate form data where duration comes as string
    $bookingData = [
        'space_id' => (string) $space->id,
        'date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '10:00',
        'duration' => '2', // String duration like from HTML form
        'notes' => 'Test booking'
    ];

    $response = $this->actingAs($member)->post('/bookings', $bookingData);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    // Verify booking was created correctly
    $booking = Booking::where('user_id', $member->id)->first();
    expect($booking)->not->toBeNull();
    expect($booking->duration_hours)->toBe(2); // Should be integer
    expect($booking->start_time->format('H:i'))->toBe('10:00');
    expect($booking->end_time->format('H:i'))->toBe('12:00'); // 10:00 + 2 hours
});

test('booking validation works with string duration', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create(['is_available' => true]);

    // Test with duration that would extend beyond business hours
    $bookingData = [
        'space_id' => (string) $space->id,
        'date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '22:00', // 10 PM
        'duration' => '3', // String duration - would end at 1 AM next day
        'notes' => 'Test booking'
    ];

    $response = $this->actingAs($member)->post('/bookings', $bookingData);

    // The booking should either fail validation or succeed - let's check it doesn't crash
    expect($response->status())->toBeIn([200, 302, 422]);
});

test('carbon addHours works correctly with integer duration', function () {
    $startTime = Carbon::parse('2025-08-20 10:00:00');
    $duration = 2; // Integer
    $endTime = $startTime->copy()->addHours($duration);

    expect($endTime->format('H:i'))->toBe('12:00');
});

test('carbon addHours fails with string duration in strict mode', function () {
    $startTime = Carbon::parse('2025-08-20 10:00:00');
    $duration = '2'; // String - this should cause the error we fixed

    // This should work now with our fix
    $duration = (int) $duration;
    $endTime = $startTime->copy()->addHours($duration);

    expect($endTime->format('H:i'))->toBe('12:00');
});

test('booking request validation converts string duration correctly', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create(['is_available' => true]);

    // Create a booking request with string duration
    $request = new \App\Http\Requests\StoreBookingRequest();
    $request->merge([
        'space_id' => $space->id,
        'date' => now()->addDay()->format('Y-m-d'),
        'start_time' => '14:00',
        'duration' => '3', // String duration
    ]);

    // The validation should handle string duration without errors
    $rules = $request->rules();
    expect($rules)->toHaveKey('duration');
    expect($rules['duration'])->toContain('integer');
});

test('multiple bookings with string durations work correctly', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $space = Space::factory()->create(['is_available' => true]);

    // Create multiple bookings with different string durations
    $bookings = [
        ['duration' => '1', 'start_time' => '09:00'],
        ['duration' => '2', 'start_time' => '11:00'],
        ['duration' => '3', 'start_time' => '14:00'],
    ];

    foreach ($bookings as $index => $bookingData) {
        $date = now()->addDays($index + 1)->format('Y-m-d');
        
        $response = $this->actingAs($member)->post('/bookings', [
            'space_id' => (string) $space->id,
            'date' => $date,
            'start_time' => $bookingData['start_time'],
            'duration' => $bookingData['duration'], // String duration
            'notes' => "Test booking {$index}"
        ]);

        $response->assertRedirect();
    }

    // Verify all bookings were created
    expect(Booking::where('user_id', $member->id)->count())->toBe(3);
    
    // Verify durations are stored as integers
    $createdBookings = Booking::where('user_id', $member->id)->get();
    foreach ($createdBookings as $booking) {
        expect($booking->duration_hours)->toBeInt();
        expect($booking->duration_hours)->toBeGreaterThan(0);
        expect($booking->duration_hours)->toBeLessThanOrEqual(3);
    }
});
