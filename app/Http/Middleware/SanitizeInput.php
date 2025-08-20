<?php

namespace App\Http\Middleware;

use App\Helpers\SecurityHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip sanitization for certain routes or methods
        if ($this->shouldSkipSanitization($request)) {
            return $next($request);
        }

        // Sanitize input data
        $input = $request->all();
        $sanitized = $this->sanitizeInput($input);

        // Replace request input with sanitized data
        $request->replace($sanitized);

        return $next($request);
    }

    /**
     * Determine if sanitization should be skipped
     */
    private function shouldSkipSanitization(Request $request): bool
    {
        // Skip for file uploads or API routes that need raw data
        $skipRoutes = [
            'api/*',
            'chatify/*',
        ];

        foreach ($skipRoutes as $pattern) {
            if ($request->is($pattern)) {
                return true;
            }
        }

        // Skip for certain content types
        $contentType = $request->header('Content-Type', '');
        if (str_contains($contentType, 'multipart/form-data')) {
            return true; // File uploads handled separately
        }

        return false;
    }

    /**
     * Sanitize input data recursively
     */
    private function sanitizeInput(array $input): array
    {
        $sanitized = [];

        foreach ($input as $key => $value) {
            $sanitizedKey = SecurityHelper::sanitizeString((string) $key);

            if (is_array($value)) {
                $sanitized[$sanitizedKey] = $this->sanitizeInput($value);
            } elseif (is_string($value)) {
                // Don't sanitize password fields
                if (str_contains(strtolower($key), 'password')) {
                    $sanitized[$sanitizedKey] = $value;
                } else {
                    $sanitized[$sanitizedKey] = SecurityHelper::sanitizeString($value);
                }
            } else {
                $sanitized[$sanitizedKey] = $value;
            }
        }

        return $sanitized;
    }
}
