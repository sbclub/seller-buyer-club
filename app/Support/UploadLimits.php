<?php

namespace App\Support;

/**
 * The size limits a visitor can really use: our own limit, or the server's when that is lower.
 */
final class UploadLimits
{
    public static function perFileKb(int $wantedKb): int
    {
        $server = self::toKb((string) ini_get('upload_max_filesize'));

        return $server > 0 ? min($wantedKb, $server) : $wantedKb;
    }

    /** Leaves room for the text fields sent with the files. Null means no server limit. */
    public static function totalKb(): ?int
    {
        $server = self::toKb((string) ini_get('post_max_size'));

        return $server > 0 ? max(1024, $server - 512) : null;
    }

    public static function label(int $kb): string
    {
        return $kb >= 1024 ? rtrim(rtrim(number_format($kb / 1024, 1), '0'), '.').' MB' : "{$kb} KB";
    }

    private static function toKb(string $value): int
    {
        $number = (float) $value;

        return (int) match (strtolower(substr(trim($value), -1))) {
            'g' => $number * 1024 * 1024,
            'm' => $number * 1024,
            'k' => $number,
            default => $number / 1024,
        };
    }
}
