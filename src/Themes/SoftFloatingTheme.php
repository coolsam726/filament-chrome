<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Soft Floating / Soft UI chrome.
 *
 * Spec `"base": "light"` — soft silhouette from the HTML mock; **color chrome is
 * primary-first** under `html:not(.dark)`:
 * - canvas / body: `color-mix` of `--primary-500` into a light gray (mock indigo only as fallback)
 * - surface `#FFFFFF`, text `#1E2340`, muted `#6B7194`, labels `#8A90B0`
 * - active/hover nav + top chips: wash + text from `--primary-*` (not `--fi-chrome-accent`)
 * - floating sidebar card radius 20px, neutral soft shadow
 * - TOP: float only the chrome nav cluster (pill), not the whole topbar
 *
 * Dark twin (`html.dark`): same primary-first canvas / active wash; collage silhouette
 * (`#24243A` surfaces, soft elevation — not Midnight Glass).
 *
 * Default layout when the plugin does not override: {@see NavigationType::Side}
 * + {@see SideNavMode::Accordion} (sidebar tree with exclusive open groups).
 *
 * Plugin `->primary()` drives Soft Floating painted chrome via Filament `--primary-*`.
 * `->accent()` still sets `:root --fi-chrome-accent` for secondary uses elsewhere;
 * Soft Floating active / canvas styles do not consume accent.
 *
 * References:
 * - light: `docs/moodboards/soft-floating-light-mock.html`
 * - dark: `docs/moodboards/dark/01-soft-floating.png`
 */
class SoftFloatingTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'soft-floating';
    }

    /**
     * @return 'dark'|'light'|'both'
     */
    public function base(): string
    {
        return 'light';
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
        return 'soft-floating.css';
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
            'primary' => '#5B5BF0',
            'accent' => '#5B5BF0',
            'surface' => '#FFFFFF',
            'heading' => '#1E2340',
            'font' => 'Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
            'radius' => '16px',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '4rem',
            'bodyBackground' => '#EEF0F7',
            'darkPrimary' => '#9B9FFF',
            'darkSurface' => '#24243A',
            'darkHeading' => '#F5F5FF',
        ];
    }
}
