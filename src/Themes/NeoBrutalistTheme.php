<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Neo Brutalist chrome — docked Filament shell with hard borders + offset shadows.
 *
 * Spec `"base": "both"` — mock HTML ships authoritative light + dark tokens:
 * - light: page `#FFF6DC`, sidebar `#FFE14D`, stroke `#111`, cards `#fff`, accent `#FF6B9D`
 * - dark: page `#14130F`, sidebar `#23211A`, stroke `#F4EFE0`, accent `#FF6B9D` /
 *   yellow active `#FFE14D`
 *
 * CSS skins stock Filament chrome (`.fi-sidebar`, `.fi-topbar`, `.fi-main`, `.fi-section`)
 * under `html:not(.dark)` / `html.dark`. Continuous yellow (light) / ink (dark) column
 * through `.fi-topbar-start` (SIDE / APP / APP_INVERSE) — no Soft Floating float-card
 * geometry. Mock `pad` / floating silhouette are collage flourishes; docked skin stays flush.
 *
 * Color chrome is **primary-first**: canvas tint, hover washes, treeline, and chart soft
 * derive from `--primary-*` (plugin `->primary()`). Mock pink (`#FF6B9D`) remains only as
 * `var()` / `color-mix` fallbacks. Stroke black / cream and yellow rail are structural
 * neo-brutal surfaces — not painted from accent.
 *
 * Radii stay sharp (`ir`/`cr`/`sr` = 4). Hard offset shadows (`4px 4px 0`, `3px 3px 0`)
 * with zero blur.
 *
 * Default layout when the plugin does not override: {@see NavigationType::Side}
 * + {@see SideNavMode::Accordion}.
 *
 * References:
 * - `docs/moodboards/neo-brutalist-mock.html`
 * - `docs/moodboards/neo-brutalist-light.png` / `neo-brutalist-dark.png`
 */
class NeoBrutalistTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'neo-brutalist';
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
        return ['Space Grotesk'];
    }

    public function fontFamily(): ?string
    {
        return '"Space Grotesk", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif';
    }

    public function stylesheet(): ?string
    {
        return 'neo-brutalist.css';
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
            'primary' => '#FF6B9D',
            'accent' => '#FF6B9D',
            'surface' => '#FFFFFF',
            'heading' => '#111111',
            'font' => '"Space Grotesk", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif',
            'radius' => '4px',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '4rem',
            'bodyBackground' => '#FFF6DC',
            'darkPrimary' => '#FF6B9D',
            'darkSurface' => '#23211A',
            'darkHeading' => '#F4EFE0',
        ];
    }
}
