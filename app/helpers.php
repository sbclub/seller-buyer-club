<?php

use Illuminate\Support\HtmlString;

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

if (! function_exists('accent_text')) {
    /**
     * Staff-written text as safe HTML: *starred* words become the given tag and line
     * breaks are kept. Everything else is escaped.
     */
    function accent_text(?string $text, string $tag = 'em'): HtmlString
    {
        $html = preg_replace('/\*([^*]+)\*/u', "<{$tag}>\$1</{$tag}>", e((string) $text));

        return new HtmlString(str_replace("\n", '<br>', $html));
    }
}
