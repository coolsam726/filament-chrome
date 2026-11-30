<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Warm Forest Editorial chrome — docked Filament shell with forest rail + cream workspace.
 *
 * Spec `"base": "both"` — mock HTML ships authoritative light + dark tokens:
 * - light: page `#F5EFE2`, sidebar `#1E3B2C`, cards `#FFFCF5`, text `#2B2A24`, muted `#8C846F`
 * - dark: page `#121A15`, sidebar `#0C1410`, cards `#18231C`, text `#ECE6D6`, muted `#8FA89A`
 *
 * CSS skins stock Filament chrome (`.fi-sidebar`, `.fi-topbar`, `.fi-main`, `.fi-section`)
 * under `html:not(.dark)` / `html.dark`. Continuous forest column through `.fi-topbar-start`
 * (SIDE / APP / APP_INVERSE) — no Soft Floating float-card geometry. Mock sidebar
 * `border-radius` / soft shadow are decorative collage flourishes; docked skin stays square.
 *
 * Color chrome is **primary-first**: active washes/rings and subtle canvas tints
 * derive from `--primary-*` (plugin `->primary()`). Mock green (`#2F7D5B` / `#4FB287`)
 * and forest active pill (`#2F5A43` / `#1F3A2C`) remain only as `var()` / `color-mix` fallbacks.
 * Do not paint active states from accent.
 *
 * Editorial typography: Georgia serif (mock `serif:1`). Search uses pill radius (`sr:999`).
 *
 * Default layout when the plugin does not override: {@see NavigationType::Side}
 * + {@see SideNavMode::Accordion}.
 *
 * References:
 * - `docs/moodboards/warm-forest-editorial-mock.html`
 * - `docs/moodboards/warm-forest-editorial-light.png` / `warm-forest-editorial-dark.png`
 * - `docs/moodboards/dark/03-warm-forest-editorial.png`
 */
class WarmForestEditorialTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'warm-forest-editorial';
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
        return [];
    }

    public function fontFamily(): ?string
    {
        return 'Georgia, ui-serif, "Times New Roman", Times, serif';
    }

    public function stylesheet(): ?string
    {
        return 'warm-forest-editorial.css';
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
            'primary' => '#2F7D5B',
            'accent' => '#2F7D5B',
            'surface' => '#FFFCF5',
            'heading' => '#2B2A24',
            'font' => 'Georgia, ui-serif, "Times New Roman", Times, serif',
            'radius' => '14px',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '4rem',
            'bodyBackground' => '#F5EFE2',
            'darkPrimary' => '#4FB287',
            'darkSurface' => '#18231C',
            'darkHeading' => '#ECE6D6',
        ];
    }
}
