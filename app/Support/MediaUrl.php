<?php

namespace App\Support;

class MediaUrl
{
    public static function resolve(?string $path, string $fallback = 'https://imagescdn.pantaloons.com/img/app/product/1/1280470-33001857.jpg?auto=format&w=450'): string
    {
        if (! $path || trim($path) === '') {
            return $fallback;
        }

        $trimmed = trim($path);

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, 'data:')) {
            return $trimmed;
        }

        return asset(ltrim($trimmed, '/'));
    }
}
