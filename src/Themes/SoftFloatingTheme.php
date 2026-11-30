<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Soft Floating / Soft UI chrome.
 *
 * Spec `"base": "light"` — light tokens from the HTML mock under `html:not(.dark)`:
 * - canvas `#EEF0F7`, surface `#FFFFFF`, text `#1E2340`
 * - muted `#6B7194`, labels `#8A90B0`, accent `#5B5BF0` (token / CSS fallback)
 * - active nav wash/text via `color-mix` / `--primary-*` (mock look when unset)
 * - floating sidebar card radius 20px, soft shadow `0 8px 30px rgba(40,50,120,.10)`
 * - TOP: float only the chrome nav cluster (pill), not the whole topbar
 * - cards radius 16px, soft shadow `0 6px 20px rgba(40,50,120,.07)`
 *
 * Dark twin — more vivid reading of Soft Floating collage (`html.dark`):
 * - canvas `#0E0E1A`, surface `#24243A`, soft edge `#3A3A58`
 * - text `#F5F5FF`, muted `#9A9AB8`, accent `#9B9FFF` (token / CSS fallback)
 * - active nav wash/text from accent / primary vars (periwinkle when unset)
 * - stronger soft elevation (still soft — not Midnight Glass / hard offsets)
 *
 * Default layout when the plugin does not override: {@see NavigationType::Side}
 * + {@see SideNavMode::Accordion} (sidebar tree with exclusive open groups).
 *
 * Plugin `->primary()` / `->accent()` win through Filament `--primary-*` and
 * `:root --fi-chrome-accent`. Do not hardcode accent/primary on the body.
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
