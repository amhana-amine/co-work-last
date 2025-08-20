<?php

use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('user can upload profile photo', function () {
    Storage::fake('public');
    
    $user = User::factory()->member()->create();
    
    $file = UploadedFile::fake()->image('avatar.jpg', 300, 300);
    
    $response = $this->actingAs($user)
        ->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'profile_photo' => $file,
        ]);

    $response->assertRedirect('/profile');
    
    $user->refresh();
    expect($user->profile_photo)->not->toBeNull();
});

test('file upload service works', function () {
    Storage::fake('public');
    
    $service = new FileUploadService();
    $file = UploadedFile::fake()->image('test.jpg', 300, 300);
    
    $path = $service->uploadProfilePhoto($file);
    
    expect($path)->toBeString();
    expect(Storage::disk('public')->exists($path))->toBeTrue();
});

test('admin can upload space cover image', function () {
    Storage::fake('public');
    
    $admin = User::factory()->admin()->create();
    
    $file = UploadedFile::fake()->image('space.jpg', 800, 600);
    
    $response = $this->actingAs($admin)
        ->post('/admin/spaces', [
            'title' => 'Test Space',
            'description' => 'Test Description',
            'price_per_hour' => 25.00,
            'capacity' => 10,
            'type' => 'meeting room',
            'cover_image' => $file,
            'is_available' => true,
        ]);

    $response->assertRedirect('/admin/spaces');
    
    expect(\App\Models\Space::first()->cover_image)->not->toBeNull();
});
