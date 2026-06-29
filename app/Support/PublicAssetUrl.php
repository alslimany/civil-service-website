<?php

namespace App\Support;

use Illuminate\Support\Str;

class PublicAssetUrl
{
    public static function normalize(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return null;
        }

        if (Str::startsWith($url, '/')) {
            return $url;
        }

        $path = parse_url($url, PHP_URL_PATH);

        if (is_string($path) && Str::startsWith($path, '/storage/')) {
            return $path;
        }

        return $url;
    }

    public static function forStoragePath(string $path): string
    {
        return '/storage/'.ltrim($path, '/');
    }
}
