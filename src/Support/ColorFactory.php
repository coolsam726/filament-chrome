<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Support;

final class ColorFactory
{
    /**
     * Tint / shade intensities relative to the 500 mid stop.
     * Mirrors Filament's generateV3Palette map so neighbors stay coherent,
     * while 500 remains the exact input hex (Filament's Color::hex() does not).
     *
     * @var array<int, float>
     */
    private const INTENSITY_MAP = [
        50 => 0.95,
        100 => 0.9,
        200 => 0.75,
        300 => 0.6,
        400 => 0.3,
        500 => 1.0,
        600 => 0.9,
        700 => 0.75,
        800 => 0.6,
        900 => 0.49,
        950 => 0.3,
    ];

    /**
     * Normalize `#rgb` / `#rrggbb` / bare hex to lowercase `#rrggbb`, or null.
     */
    public static function normalizeHex(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        if ($trimmed === '') {
            return null;
        }

        if (! preg_match('/^#?([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $trimmed, $matches)) {
            return null;
        }

        $hex = $matches[1];

        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        return '#' . strtolower($hex);
    }

    /**
     * Build a Filament-compatible 50–950 shade map anchored at 500 = exact input hex.
     *
     * Unlike Filament\Support\Colors\Color::hex() / generatePalette() (hue-only rebuild),
     * the supplied color is preserved exactly at the mid stop; lighter/darker stops are
     * derived by tinting toward white / shading toward black.
     *
     * @return array<int, string>|null
     */
    public static function hex(?string $value): ?array
    {
        $normalized = self::normalizeHex($value);

        if ($normalized === null) {
            return null;
        }

        [$baseRed, $baseGreen, $baseBlue] = sscanf($normalized, '#%02x%02x%02x');

        $colors = [];

        foreach (self::INTENSITY_MAP as $shade => $intensity) {
            if ($shade === 500) {
                $colors[500] = $normalized;

                continue;
            }

            if ($shade < 500) {
                $red = ((255 - $baseRed) * $intensity) + $baseRed;
                $green = ((255 - $baseGreen) * $intensity) + $baseGreen;
                $blue = ((255 - $baseBlue) * $intensity) + $baseBlue;
            } else {
                $red = $baseRed * $intensity;
                $green = $baseGreen * $intensity;
                $blue = $baseBlue * $intensity;
            }

            $colors[$shade] = sprintf(
                '#%02x%02x%02x',
                (int) round($red),
                (int) round($green),
                (int) round($blue),
            );
        }

        return $colors;
    }
}
