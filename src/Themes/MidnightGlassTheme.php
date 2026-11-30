<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Midnight Glass chrome — docked Filament shell with glass hairline borders.
 *
 * Spec `"base": "both"` — mock HTML ships authoritative light + dark tokens:
 * - light: page `#F6F7FB`, sidebar/topbar `#fff`, text `#14161F`, muted `#6B7080` / `#7A7F92`
 * - dark: page `#0A0C13`, sidebar `#0E1019`, text `#C9CDE0`, muted `#7F849E`, glassy panels
 *
 * CSS skins stock Filament chrome (`.fi-sidebar`, `.fi-topbar`, `.fi-main`, `.fi-section`)
 * under `html:not(.dark)` / `html.dark`. No Soft Floating float-card geometry.
 *
 * Color chrome is **primary-first**: active washes/text/rings and subtle canvas tints
 * derive from `--primary-*` (plugin `->primary()`). Mock violet (`#7C3AED` / `#8B5CF6`)
 * remains only as `var()` fallbacks. Do not hardcode purple that shadows branding.
 *
 * Default layout when the plugin does not override: {@see NavigationType::Side}
 * + {@see SideNavMode::Accordion}.
 *
 * References:
 * - `docs/moodboards/midnight-glass-mock.html`
 * - `docs/moodboards/midnight-glass-light.png` / `midnight-glass-dark.png`
 */
class MidnightGlassTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'midnight-glass';
    }

    /**
     * @return 'dark'|'light'|'both'
     */
    public function base(): string
    {
        return 'both';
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
        return 'Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif';
    }

    public function stylesheet(): ?string
    {
        return 'midnight-glass.css';
    }

    public function defaultNavigationType(): ?NavigationType
    {
        return NavigationType::Side;
    }

    public function defaultSideNavMode(): ?SideNavMode
    {
        return SideNavMode::Accordion;
    }

    /**
     * @return array<string, string>
     */
    public function tokens(): array
    {
        return [
            'primary' => '#7C3AED',
            'accent' => '#7C3AED',
            'surface' => '#FFFFFF',
            'heading' => '#14161F',
            'font' => 'Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
            'radius' => '10px',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '4rem',
            'bodyBackground' => '#F6F7FB',
            'darkPrimary' => '#8B5CF6',
            'darkSurface' => '#0E1019',
            'darkHeading' => '#FFFFFF',
        ];
    }
}
