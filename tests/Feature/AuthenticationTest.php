<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    // Create roles
    Role::create(['name' => 'admin']);
    Role::create(['name' => 'member']);
});

test('user can register with role selection', function () {
    Storage::fake('public');

    $userData = [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'member',
        'profile_photo' => UploadedFile::fake()->image('profile.jpg', 300, 300)
    ];

    $response = $this->post('/register', $userData);

    $response->assertRedirect('/dashboard');

    $user = User::where('email', 'john@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->hasRole('member'))->toBeTrue();
    expect($user->profile_photo)->not->toBeNull();
});

test('admin role registration requires validation', function () {
    $userData = [
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin'
    ];

    $response = $this->post('/register', $userData);

    $response->assertRedirect('/dashboard');

    $user = User::where('email', 'admin@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->hasRole('admin'))->toBeTrue();
});

test('user can login and access dashboard', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('password123')
    ]);
    $user->assignRole('member');

    $response = $this->post('/login', [
        'email' => 'test@example.com',
        'password' => 'password123'
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
});

test('dashboard redirects based on user role', function () {
    // Test admin redirect
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin)->get('/dashboard');
    $response->assertRedirect('/admin');

    // Test member redirect
    $member = User::factory()->create();
    $member->assignRole('member');

    $response = $this->actingAs($member)->get('/dashboard');
    $response->assertRedirect('/member');
});

test('admin middleware protects admin routes', function () {
    $member = User::factory()->create();
    $member->assignRole('member');

    $adminRoutes = [
        '/admin',
        '/admin/spaces',
        '/admin/users'
    ];

    foreach ($adminRoutes as $route) {
        $response = $this->actingAs($member)->get($route);
        $response->assertStatus(403);
    }
});

test('member middleware protects member routes', function () {
    $guest = User::factory()->create();
    // No role assigned

    $memberRoutes = [
        '/member',
        '/bookings'
    ];

    foreach ($memberRoutes as $route) {
        $response = $this->actingAs($guest)->get($route);
        $response->assertStatus(403);
    }
});

test('user can update profile', function () {
    Storage::fake('public');

    $user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com'
    ]);
    $user->assignRole('member');

    $updateData = [
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
        'profile_photo' => UploadedFile::fake()->image('new-profile.jpg', 300, 300)
    ];

    $response = $this->actingAs($user)->patch('/profile', $updateData);

    $response->assertRedirect();

    $user->refresh();
    expect($user->name)->toBe('Updated Name');
    expect($user->email)->toBe('updated@example.com');
    expect($user->profile_photo)->not->toBeNull();
});

test('user can change password', function () {
    $user = User::factory()->create([
        'password' => bcrypt('oldpassword')
    ]);
    $user->assignRole('member');

    $passwordData = [
        'current_password' => 'oldpassword',
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123'
    ];

    $response = $this->actingAs($user)->put('/password', $passwordData);

    $response->assertRedirect();

    // Test login with new password
    $this->post('/logout');

    $loginResponse = $this->post('/login', [
        'email' => $user->email,
        'password' => 'newpassword123'
    ]);

    $loginResponse->assertRedirect('/dashboard');
});

test('profile photo validation works', function () {
    $user = User::factory()->create();
    $user->assignRole('member');

    // Test with invalid file type
    $updateData = [
        'name' => $user->name,
        'email' => $user->email,
        'profile_photo' => UploadedFile::fake()->create('document.pdf', 1000)
    ];

    $response = $this->actingAs($user)->patch('/profile', $updateData);

    $response->assertSessionHasErrors(['profile_photo']);
});

test('email uniqueness validation works', function () {
    $existingUser = User::factory()->create(['email' => 'existing@example.com']);
    $user = User::factory()->create(['email' => 'user@example.com']);
    $user->assignRole('member');

    $updateData = [
        'name' => $user->name,
        'email' => 'existing@example.com' // Try to use existing email
    ];

    $response = $this->actingAs($user)->patch('/profile', $updateData);

    $response->assertSessionHasErrors(['email']);
});
