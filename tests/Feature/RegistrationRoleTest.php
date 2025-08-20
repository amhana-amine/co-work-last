<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('user can register with admin role', function () {
    Storage::fake('public');
    
    $response = $this->post('/register', [
        'name' => 'Test Admin',
        'email' => 'admin@test.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
        'profile_photo' => UploadedFile::fake()->image('avatar.jpg'),
    ]);

    $response->assertRedirect('/admin');
    
    $user = User::where('email', 'admin@test.com')->first();
    expect($user)->not->toBeNull();
    expect($user->hasRole('admin'))->toBeTrue();
});

test('user can register with member role', function () {
    Storage::fake('public');
    
    $response = $this->post('/register', [
        'name' => 'Test Member',
        'email' => 'member@test.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'member',
        'profile_photo' => UploadedFile::fake()->image('avatar.jpg'),
    ]);

    $response->assertRedirect('/member');
    
    $user = User::where('email', 'member@test.com')->first();
    expect($user)->not->toBeNull();
    expect($user->hasRole('member'))->toBeTrue();
});

test('roles are created automatically if they do not exist', function () {
    // Clear all roles first
    \Spatie\Permission\Models\Role::truncate();
    
    Storage::fake('public');
    
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@test.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
        'profile_photo' => UploadedFile::fake()->image('avatar.jpg'),
    ]);

    $response->assertRedirect('/admin');
    
    // Check that roles were created
    expect(\Spatie\Permission\Models\Role::where('name', 'admin')->exists())->toBeTrue();
    expect(\Spatie\Permission\Models\Role::where('name', 'member')->exists())->toBeTrue();
});
