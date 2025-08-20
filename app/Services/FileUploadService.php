<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class FileUploadService
{
    /**
     * Upload and resize profile photo
     */
    public function uploadProfilePhoto(UploadedFile $file): string
    {
        try {
            // Create unique filename
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Try to use Intervention Image for resizing
            if (class_exists(ImageManager::class)) {
                try {
                    $manager = new ImageManager(new Driver());
                    $image = $manager->read($file->getPathname());
                    $image->resize(300, 300, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });

                    // Save to storage
                    $path = 'profile-photos/' . $filename;
                    Storage::disk('public')->put($path, $image->encode());

                    return $path;
                } catch (\Exception $e) {
                    // Fallback to simple file upload if image processing fails
                    return $this->simpleUpload($file, 'profile-photos');
                }
            } else {
                // Fallback if Intervention Image is not available
                return $this->simpleUpload($file, 'profile-photos');
            }
        } catch (\Exception $e) {
            // Ultimate fallback
            return $this->simpleUpload($file, 'profile-photos');
        }
    }

    /**
     * Upload and resize space cover image
     */
    public function uploadSpaceCoverImage(UploadedFile $file): string
    {
        try {
            // Create unique filename
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Try to use Intervention Image for resizing
            if (class_exists(ImageManager::class)) {
                try {
                    $manager = new ImageManager(new Driver());
                    $image = $manager->read($file->getPathname());
                    $image->resize(800, 600, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });

                    // Save to storage
                    $path = 'space-covers/' . $filename;
                    Storage::disk('public')->put($path, $image->encode());

                    return $path;
                } catch (\Exception $e) {
                    // Fallback to simple file upload if image processing fails
                    return $this->simpleUpload($file, 'space-photos');
                }
            } else {
                // Fallback if Intervention Image is not available
                return $this->simpleUpload($file, 'space-photos');
            }
        } catch (\Exception $e) {
            // Ultimate fallback
            return $this->simpleUpload($file, 'space-photos');
        }
    }

    /**
     * Simple file upload without image processing
     */
    private function simpleUpload(UploadedFile $file, string $directory): string
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $directory . '/' . $filename;

        // Store the file
        Storage::disk('public')->putFileAs($directory, $file, $filename);

        return $path;
    }

    /**
     * Delete file from storage
     */
    public function deleteFile(?string $path): bool
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }
}
