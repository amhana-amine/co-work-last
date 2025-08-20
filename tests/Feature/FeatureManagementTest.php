<?php

use App\Models\User;
use App\Models\Feature;
use App\Models\Space;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create roles if they don't exist
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'member']);
});

test('admin can view features index', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin)->get('/admin/features');

    $response->assertStatus(200);
    $response->assertViewIs('admin.features.index');
});

test('admin can create feature', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $featureData = [
        'name' => 'Test Feature',
        'description' => 'A test feature for testing purposes',
        'icon' => 'star',
    ];

    $response = $this->actingAs($admin)->post('/admin/features', $featureData);

    $response->assertRedirect('/admin/features');
    $this->assertDatabaseHas('features', [
        'name' => 'Test Feature',
        'description' => 'A test feature for testing purposes',
        'icon' => 'star',
    ]);
});

test('admin can edit feature', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $feature = Feature::create([
        'name' => 'Original Feature',
        'description' => 'Original description',
        'icon' => 'wifi',
    ]);

    $updatedData = [
        'name' => 'Updated Feature',
        'description' => 'Updated description',
        'icon' => 'coffee',
    ];

    $response = $this->actingAs($admin)->put("/admin/features/{$feature->id}", $updatedData);

    $response->assertRedirect('/admin/features');
    $this->assertDatabaseHas('features', [
        'id' => $feature->id,
        'name' => 'Updated Feature',
        'description' => 'Updated description',
        'icon' => 'coffee',
    ]);
});

test('admin can delete unused feature', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $feature = Feature::create([
        'name' => 'Unused Feature',
        'description' => 'This feature is not used by any space',
        'icon' => 'star',
    ]);

    $response = $this->actingAs($admin)->delete("/admin/features/{$feature->id}");

    $response->assertRedirect('/admin/features');
    $this->assertDatabaseMissing('features', ['id' => $feature->id]);
});

test('admin cannot delete feature used by spaces', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $feature = Feature::create([
        'name' => 'Used Feature',
        'description' => 'This feature is used by a space',
        'icon' => 'wifi',
    ]);

    $space = Space::create([
        'title' => 'Test Space',
        'description' => 'A test space',
        'price_per_hour' => 25.00,
        'capacity' => 10,
        'type' => 'meeting room',
        'is_available' => true,
    ]);

    $space->features()->attach($feature);

    $response = $this->actingAs($admin)->delete("/admin/features/{$feature->id}");

    $response->assertRedirect('/admin/features');
    $response->assertSessionHas('error');
    $this->assertDatabaseHas('features', ['id' => $feature->id]);
});

test('spaces can be filtered by features', function () {
    $wifiFeature = Feature::create(['name' => 'WiFi', 'description' => 'Internet', 'icon' => 'wifi']);
    $projectorFeature = Feature::create(['name' => 'Projector', 'description' => 'HD Projector', 'icon' => 'projector']);

    $space1 = Space::create([
        'title' => 'Space with WiFi',
        'description' => 'A space with WiFi',
        'price_per_hour' => 25.00,
        'capacity' => 10,
        'type' => 'meeting room',
        'is_available' => true,
    ]);

    $space2 = Space::create([
        'title' => 'Space with Projector',
        'description' => 'A space with projector',
        'price_per_hour' => 30.00,
        'capacity' => 15,
        'type' => 'conference room',
        'is_available' => true,
    ]);

    $space1->features()->attach($wifiFeature);
    $space2->features()->attach($projectorFeature);

    // Filter by WiFi feature
    $response = $this->get('/spaces?features[]=' . $wifiFeature->id);
    $response->assertStatus(200);
    $response->assertSee('Space with WiFi');
    $response->assertDontSee('Space with Projector');

    // Filter by Projector feature
    $response = $this->get('/spaces?features[]=' . $projectorFeature->id);
    $response->assertStatus(200);
    $response->assertSee('Space with Projector');
    $response->assertDontSee('Space with WiFi');
});

test('feature validation works', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    // Test with invalid data
    $invalidData = [
        'name' => '', // Required
        'description' => '', // Required
        'icon' => '', // Required
    ];

    $response = $this->actingAs($admin)->post('/admin/features', $invalidData);

    $response->assertSessionHasErrors(['name', 'description', 'icon']);
});

test('feature name must be unique', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Feature::create([
        'name' => 'Unique Feature',
        'description' => 'A unique feature',
        'icon' => 'star',
    ]);

    $duplicateData = [
        'name' => 'Unique Feature', // Duplicate name
        'description' => 'Another description',
        'icon' => 'wifi',
    ];

    $response = $this->actingAs($admin)->post('/admin/features', $duplicateData);

    $response->assertSessionHasErrors(['name']);
});
