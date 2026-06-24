<?php

if (! function_exists('storage_public_url')) {
    /**
     * Resolve a public disk path to a browser-accessible URL.
     */
    function storage_public_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        if (str_starts_with($normalized, 'storage/')) {
            return asset($normalized);
        }

        return asset('storage/'.$normalized);
    }
}

if (! function_exists('marketplace_image')) {
    /**
     * Local bundled marketplace image (always served from /public).
     */
    function marketplace_image(string $filename): string
    {
        return asset('assets/marketplace/images/'.$filename);
    }
}
