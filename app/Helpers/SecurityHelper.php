<?php

namespace App\Helpers;

class SecurityHelper
{
    /**
     * Sanitize string input to prevent XSS attacks
     */
    public static function sanitizeString(string $input): string
    {
        // Remove HTML tags and encode special characters
        $sanitized = strip_tags($input);
        $sanitized = htmlspecialchars($sanitized, ENT_QUOTES, 'UTF-8');
        
        // Remove any remaining script-like content
        $sanitized = preg_replace('/javascript:/i', '', $sanitized);
        $sanitized = preg_replace('/on\w+\s*=/i', '', $sanitized);
        
        return trim($sanitized);
    }

    /**
     * Sanitize HTML content while preserving safe tags
     */
    public static function sanitizeHtml(string $input): string
    {
        // Allow only safe HTML tags
        $allowedTags = '<p><br><strong><em><u><ol><ul><li><h1><h2><h3><h4><h5><h6>';
        
        $sanitized = strip_tags($input, $allowedTags);
        $sanitized = htmlspecialchars($sanitized, ENT_QUOTES, 'UTF-8', false);
        
        return trim($sanitized);
    }

    /**
     * Validate and sanitize file upload
     */
    public static function validateFileUpload($file, array $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], int $maxSize = 10485760): array
    {
        $errors = [];
        
        if (!$file || !$file->isValid()) {
            $errors[] = 'Invalid file upload.';
            return ['valid' => false, 'errors' => $errors];
        }
        
        // Check file size (default 10MB)
        if ($file->getSize() > $maxSize) {
            $errors[] = 'File size exceeds maximum allowed size.';
        }
        
        // Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowedTypes)) {
            $errors[] = 'File type not allowed. Allowed types: ' . implode(', ', $allowedTypes);
        }
        
        // Check MIME type
        $mimeType = $file->getMimeType();
        $allowedMimes = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp'
        ];
        
        if (!in_array($mimeType, $allowedMimes)) {
            $errors[] = 'Invalid file type detected.';
        }
        
        // Additional security checks for images
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $imageInfo = getimagesize($file->getPathname());
            if ($imageInfo === false) {
                $errors[] = 'File is not a valid image.';
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'extension' => $extension,
            'mime_type' => $mimeType,
            'size' => $file->getSize()
        ];
    }

    /**
     * Generate secure filename
     */
    public static function generateSecureFilename(string $originalName): string
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $filename = pathinfo($originalName, PATHINFO_FILENAME);
        
        // Sanitize filename
        $filename = preg_replace('/[^a-zA-Z0-9\-_]/', '', $filename);
        $filename = substr($filename, 0, 50); // Limit length
        
        // Add timestamp and random string for uniqueness
        $timestamp = time();
        $random = bin2hex(random_bytes(8));
        
        return $filename . '_' . $timestamp . '_' . $random . '.' . $extension;
    }

    /**
     * Validate and sanitize numeric input
     */
    public static function sanitizeNumeric($input, float $min = null, float $max = null): ?float
    {
        if (!is_numeric($input)) {
            return null;
        }
        
        $value = (float) $input;
        
        if ($min !== null && $value < $min) {
            return null;
        }
        
        if ($max !== null && $value > $max) {
            return null;
        }
        
        return $value;
    }

    /**
     * Validate email format with additional security checks
     */
    public static function validateEmail(string $email): bool
    {
        // Basic email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
        // Check for suspicious patterns
        $suspiciousPatterns = [
            '/\+.*\+/', // Multiple plus signs
            '/\.{2,}/', // Multiple consecutive dots
            '/@.*@/', // Multiple @ symbols
            '/[<>]/', // Angle brackets
        ];
        
        foreach ($suspiciousPatterns as $pattern) {
            if (preg_match($pattern, $email)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Rate limiting helper
     */
    public static function checkRateLimit(string $key, int $maxAttempts = 5, int $timeWindow = 300): bool
    {
        $cacheKey = 'rate_limit:' . $key;
        $attempts = cache()->get($cacheKey, 0);
        
        if ($attempts >= $maxAttempts) {
            return false;
        }
        
        cache()->put($cacheKey, $attempts + 1, $timeWindow);
        return true;
    }

    /**
     * Log security events
     */
    public static function logSecurityEvent(string $event, array $data = []): void
    {
        \Log::channel('security')->info($event, array_merge($data, [
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'user_id' => auth()->id(),
            'timestamp' => now()->toISOString(),
        ]));
    }

    /**
     * Validate CSRF token manually if needed
     */
    public static function validateCsrfToken(string $token): bool
    {
        return hash_equals(session()->token(), $token);
    }

    /**
     * Generate secure random token
     */
    public static function generateSecureToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    /**
     * Sanitize array input recursively
     */
    public static function sanitizeArray(array $input): array
    {
        $sanitized = [];
        
        foreach ($input as $key => $value) {
            $sanitizedKey = self::sanitizeString((string) $key);
            
            if (is_array($value)) {
                $sanitized[$sanitizedKey] = self::sanitizeArray($value);
            } elseif (is_string($value)) {
                $sanitized[$sanitizedKey] = self::sanitizeString($value);
            } else {
                $sanitized[$sanitizedKey] = $value;
            }
        }
        
        return $sanitized;
    }
}
