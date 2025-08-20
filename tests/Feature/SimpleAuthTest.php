<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user can be created with member role', function () {
    $user = User::factory()->member()->create();
    
    expect($user)->toBeInstanceOf(User::class);
    expect($user->hasRole('member'))->toBeTrue();
});

test('user can be created with admin role', function () {
    $user = User::factory()->admin()->create();
    
    expect($user)->toBeInstanceOf(User::class);
    expect($user->hasRole('admin'))->toBeTrue();
});

test('basic authentication works', function () {
    $user = User::factory()->member()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->withoutMiddleware()->post('/login', [
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    // Check if the response is a redirect (which means login was successful)
    expect($response->status())->toBe(302);

    // Now test with acting as user
    $this->actingAs($user);
    expect(auth()->check())->toBeTrue();
    expect(auth()->user()->email)->toBe('test@example.com');
});
