<?php

namespace App\Services\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductImageProcessor
{
    private const MAX_WIDTH = 1200;

    private const THUMB_WIDTH = 300;

    private const JPEG_QUALITY = 82;

    /**
     * @return array{path: string, thumbnail_path: string|null}
     */
    public function process(UploadedFile $file, string $directory): array
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::uuid().'.'.$extension;
        $path = trim($directory, '/').'/'.$filename;
        $disk = Storage::disk('public');

        $disk->put($path, file_get_contents($file->getRealPath()));

        $fullPath = $disk->path($path);
        $optimizedPath = $this->resizeImage($fullPath, self::MAX_WIDTH, $extension);

        if ($optimizedPath !== $fullPath) {
            $disk->put($path, file_get_contents($optimizedPath));
            @unlink($optimizedPath);
        }

        $thumbnailPath = $this->createThumbnail($disk->path($path), $directory, $extension);

        return [
            'path' => $path,
            'thumbnail_path' => $thumbnailPath,
        ];
    }

    private function createThumbnail(string $sourcePath, string $directory, string $extension): ?string
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $thumbFilename = 'thumb_'.basename($sourcePath);
        $thumbRelative = trim($directory, '/').'/'.$thumbFilename;
        $thumbAbsolute = Storage::disk('public')->path($thumbRelative);

        $resized = $this->resizeImage($sourcePath, self::THUMB_WIDTH, $extension, $thumbAbsolute);

        return $resized ? $thumbRelative : null;
    }

    private function resizeImage(string $source, int $maxWidth, string $extension, ?string $destination = null): string
    {
        if (! extension_loaded('gd')) {
            return $source;
        }

        $image = $this->createImageResource($source, $extension);

        if (! $image) {
            return $source;
        }

        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= $maxWidth) {
            imagedestroy($image);

            return $source;
        }

        $newWidth = $maxWidth;
        $newHeight = (int) round($height * ($maxWidth / $width));
        $canvas = imagecreatetruecolor($newWidth, $newHeight);

        if (in_array($extension, ['png', 'webp'], true)) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
        }

        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);

        $target = $destination ?? $source.'_optimized';
        $this->saveImage($canvas, $target, $extension);
        imagedestroy($canvas);

        return $target;
    }

    /**
     * @return resource|false|null
     */
    private function createImageResource(string $path, string $extension)
    {
        return match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            'gif' => @imagecreatefromgif($path),
            default => false,
        };
    }

    /**
     * @param  resource  $image
     */
    private function saveImage($image, string $path, string $extension): void
    {
        match ($extension) {
            'png' => imagepng($image, $path, 6),
            'webp' => function_exists('imagewebp') ? imagewebp($image, $path, self::JPEG_QUALITY) : imagejpeg($image, $path, self::JPEG_QUALITY),
            'gif' => imagegif($image, $path),
            default => imagejpeg($image, $path, self::JPEG_QUALITY),
        };
    }
}
