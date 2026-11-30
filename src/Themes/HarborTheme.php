<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Sample Harbor theme (teal / terracotta) for Filament Chrome.
 *
 * No preferred navigation layout (null defaults) — package App + Accordion apply.
 */
class HarborTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'harbor';
    }

    public function stylesheet(): ?string
    {
        return 'harbor.css';
    }

    public function sidebar(): string
    {
        return 'harbor-sidebar';
    }

    public function brand(): string
    {
        return 'harbor-brand';
    }

    public function extraCss(): string
    {
        // Prefer Filament --primary-500 (plugin branding / theme token) over a baked hex.
        return '.harbor-mark{color:var(--primary-500,#0F6E6E)}';
    }

    /**
     * @return array<string, string>
     */
    public function tokens(): array
    {
        return [
            'primary' => '#0F6E6E',
            'accent' => '#74453F',
            'surface' => '#F3F7F7',
            'heading' => '#102422',
            'font' => 'ui-sans-serif, system-ui, sans-serif',
            'radius' => '0.75rem',
            'sidebarWidth' => '18rem',
            'topbarHeight' => '4rem',
            'bodyBackground' => '#F3F7F7',
            'darkPrimary' => '#8FCBD6',
            'darkSurface' => '#102422',
            'darkHeading' => '#E8D4B8',
        ];
    }
}
