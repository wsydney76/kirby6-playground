<?php

namespace Cookbook\AudioBlock;

function audioBackgroundContrastRatio(?string $value): ?float
{
    if ($value === null || preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/iD', $value) !== 1) {
        return null;
    }

    $hex = substr($value, 1);
    $channels = strlen($hex) === 3
        ? array_map(fn ($digit) => str_repeat($digit, 2), str_split($hex))
        : str_split($hex, 2);

    [$red, $green, $blue] = array_map(function (string $channel): float {
        $srgb = hexdec($channel) / 255;

        return $srgb <= 0.04045
            ? $srgb / 12.92
            : (($srgb + 0.055) / 1.055) ** 2.4;
    }, $channels);

    $luminance = 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;

    // White has a relative luminance of 1.
    return 1.05 / ($luminance + 0.05);
}

return function (?string $value): bool {
    if ($value === null || $value === '') {
        return true;
    }

    $ratio = audioBackgroundContrastRatio($value);
    return $ratio !== null && $ratio >= 4.5;
};
