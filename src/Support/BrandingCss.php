<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Support;

/**
 * Builds CSS for dark-mode brand overrides.
 *
 * Dark overrides are emitted ONLY when darkPrimary / darkAccent / darkGray are set.
 * When set, a full 50–950 scale is generated with 500 = the exact input hex.
 * When omitted, Filament's default dark logic applies (no CSS override).
 */
final class BrandingCss
{
    public static function build(
        ?string $darkPrimary = null,
        ?string $darkAccent = null,
        ?string $darkGray = null,
    ): string {
        return self::darkOverrides($darkPrimary, $darkAccent, $darkGray);
    }

    public static function darkOverrides(
        ?string $darkPrimary = null,
        ?string $darkAccent = null,
        ?string $darkGray = null,
    ): string {
        $rules = [];

        $darkPrimaryHex = ColorFactory::normalizeHex($darkPrimary);
        $darkAccentHex = ColorFactory::normalizeHex($darkAccent);
        $darkGrayHex = ColorFactory::normalizeHex($darkGray);

        if ($darkPrimaryHex !== null) {
            $rules[] = self::colorVarBlock('--primary', $darkPrimaryHex);
            $rules[] = self::colorVarBlock('--color-primary', $darkPrimaryHex);
        }

        if ($darkAccentHex !== null) {
            $rules[] = self::colorVarBlock('--accent', $darkAccentHex);
            $rules[] = sprintf('    --fi-chrome-accent: %s;', $darkAccentHex);
        }

        if ($darkGrayHex !== null) {
            $rules[] = self::colorVarBlock('--gray', $darkGrayHex);
            $rules[] = self::colorVarBlock('--color-gray', $darkGrayHex);
        }

        if ($rules === []) {
            return '';
        }

        return ".dark {\n" . implode("\n", $rules) . "\n}\n";
    }

    /**
     * `:root` primary scale for runtime (theme switcher) primaries.
     *
     * Emitted after Filament's own color variables, so it wins over register-time
     * `$panel->colors()`; a later `.dark` block from {@see darkOverrides()} still wins in dark mode.
     */
    public static function lightOverrides(?string $primary = null): string
    {
        $primaryHex = ColorFactory::normalizeHex($primary);

        if ($primaryHex === null) {
            return '';
        }

        return ":root {\n"
            . self::colorVarBlock('--primary', $primaryHex) . "\n"
            . self::colorVarBlock('--color-primary', $primaryHex)
            . "\n}\n";
    }

    public static function normalizeHex(?string $value): ?string
    {
        return ColorFactory::normalizeHex($value);
    }

    private static function colorVarBlock(string $prefix, string $hex): string
    {
        $palette = ColorFactory::hex($hex);

        if ($palette === null) {
            return '';
        }

        $lines = [];

        foreach ($palette as $shade => $color) {
            $lines[] = sprintf('    %s-%d: %s;', $prefix, $shade, $color);
        }

        return implode("\n", $lines);
    }
}
