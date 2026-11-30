<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Linear / Obsidian — dark chrome shell with translucent active nav.
 *
 * Canvas/surface/border tokens paint the shell under `body.fi-chrome-theme-obsidian`
 * (works even when the panel is not in Filament dark mode). Recommend enabling
 * Filament dark mode so content surfaces match the shell.
 *
 * Accent default `#6366F1` via `--fi-chrome-accent` fallbacks; plugin
 * `->accent()` / `->primary()` win through `:root` branding + Filament `--primary-*`.
 */
class ObsidianTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'obsidian';
    }

    /**
     * @return array<int, string>
     */
    public function googleFonts(): array
    {
        return ['Inter'];
    }

    public function fontFamily(): ?string
    {
        return 'Inter, system-ui, sans-serif';
    }

    public function stylesheet(): ?string
    {
        return 'obsidian.css';
    }

    /**
     * @return array<string, string>
     */
    public function tokens(): array
    {
        return [
            'primary' => '#6366F1',
            'accent' => '#6366F1',
            'surface' => '#111115',
            'heading' => '#F4F4F6',
            'font' => 'Inter, system-ui, sans-serif',
            'radius' => '8px',
            'sidebarWidth' => '240px',
            'topbarHeight' => '3.75rem',
            'bodyBackground' => '#0A0A0C',
            'darkPrimary' => '#818CF8',
            'darkSurface' => '#111115',
            'darkHeading' => '#F4F4F6',
        ];
    }
}
