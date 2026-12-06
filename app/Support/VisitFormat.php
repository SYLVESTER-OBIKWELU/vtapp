<?php

namespace App\Support;

/** Display helpers for stored visit rows (device and location are JSON-encoded strings). */
class VisitFormat
{
    /** Decode a stored device/location value into a display string. */
    public static function plainValue(?string $raw): string
    {
        if ($raw === null || $raw === '') {
            return '';
        }
        $decoded = json_decode($raw, true);
        if (is_string($decoded)) {
            return $decoded;
        }
        if (is_array($decoded)) {
            return (string) ($decoded['location'] ?? $decoded['device_string']
                ?? implode(', ', array_filter([$decoded['city'] ?? null, $decoded['region'] ?? null, $decoded['country'] ?? null,
                    $decoded['browser'] ?? null, $decoded['platform'] ?? null])));
        }

        return $raw;
    }

    /** Split "Desktop-Windows 10.0-Chrome 158" into [type, os, browser, icon]. */
    public static function deviceParts(?string $raw): array
    {
        $parts = array_map('trim', explode('-', self::plainValue($raw), 3));
        [$type, $os, $browser] = array_pad($parts, 3, '');
        if ($type === 'WebKit') {
            $type = 'Desktop';
        }
        $icon = match (true) {
            stripos($type, 'tablet') !== false || stripos($type, 'ipad') !== false => 'icon-tablet',
            stripos($type, 'mobile') !== false || stripos($type, 'phone') !== false || stripos($os, 'android') !== false || stripos($os, 'ios') !== false => 'icon-phone',
            $type === '' => 'icon-question-circle',
            default => 'icon-laptop',
        };

        return [$type ?: 'Unknown', $os, $browser, $icon];
    }
}
