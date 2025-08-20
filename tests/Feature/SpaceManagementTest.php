<?php

use App\Models\User;
use App\Models\Space;
use App\Models\Feature;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    // Create roles
    Role::create(['name' => 'admin']);
    Role::create(['name' => 'member']);

    // Create features
    Feature::create(['name' => 'WiFi', 'description' => 'High-speed internet']);
    Feature::create(['name' => 'Projector', 'description' => 'HD projector']);
});

test('admin can view spaces index', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin)->get('/admin/spaces');

    $response->assertStatus(200);
    $response->assertViewIs('admin.spaces.index');
});

test('member cannot access admin spaces', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $response = $this->actingAs($member)->get('/admin/spaces');

    $response->assertStatus(403);
});

test('admin can create space', function () {
    Storage::fake('public');
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $spaceData = [
        'title' => 'Test Meeting Room',
        'description' => 'A beautiful meeting room for team collaboration',
        'price_per_hour' => 25.50,
        'capacity' => 8,
        'type' => 'meeting room',
        'is_available' => true,
        'features' => [1, 2], // WiFi and Projector
        'cover_image' => UploadedFile::fake()->image('space.jpg', 800, 600)
    ];

    $response = $this->actingAs($admin)->post('/admin/spaces', $spaceData);

    $response->assertRedirect();
    $this->assertDatabaseHas('spaces', [
        'title' => 'Test Meeting Room',
        'price_per_hour' => 25.50,
        'capacity' => 8,
        'type' => 'meeting room'
    ]);

    // Check if features are attached
    $space = Space::where('title', 'Test Meeting Room')->first();
    expect($space->features)->toHaveCount(2);
});

test('space creation validation works', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    // Test with invalid data
    $invalidData = [
        'title' => '', // Required
        'description' => 'Short', // Too short
        'price_per_hour' => -5, // Negative
        'capacity' => 0, // Too small
        'type' => 'invalid-type' // Invalid type
    ];

    $response = $this->actingAs($admin)->post('/admin/spaces', $invalidData);

    $response->assertSessionHasErrors([
        'title',
        'description',
        'price_per_hour',
        'capacity',
        'type'
    ]);
});

test('admin can update space', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $space = Space::factory()->create([
        'title' => 'Original Title',
        'price_per_hour' => 20.00
    ]);

    $updateData = [
        'title' => 'Updated Title',
        'description' => 'Updated description for the space',
        'price_per_hour' => 30.00,
        'capacity' => 10,
        'type' => 'workspace',
        'is_available' => true,
        'features' => [1]
    ];

    $response = $this->actingAs($admin)->put("/admin/spaces/{$space->id}", $updateData);

    $response->assertRedirect();
    $this->assertDatabaseHas('spaces', [
        'id' => $space->id,
        'title' => 'Updated Title',
        'price_per_hour' => 30.00
    ]);
});

test('admin can delete space', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $space = Space::factory()->create();

    $response = $this->actingAs($admin)->delete("/admin/spaces/{$space->id}");

    $response->assertRedirect();
    $this->assertDatabaseMissing('spaces', ['id' => $space->id]);
});

test('guest can view available spaces', function () {
    Space::factory()->create(['is_available' => true]);
    Space::factory()->create(['is_available' => false]);

    $response = $this->get('/spaces');

    $response->assertStatus(200);
    $response->assertViewIs('spaces.index');
});
