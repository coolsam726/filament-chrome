<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Navy Sidebar chrome — docked Filament shell with navy rail + light workspace.
 *
 * Spec `"base": "both"` — mock HTML ships authoritative light + dark tokens:
 * - light: page `#F4F6FA`, sidebar `#0F172A`, topbar/cards `#fff`, text `#0F172A`, muted `#64748B` / `#94A3B8`
 * - dark: page `#0B1120`, sidebar `#020617`, surface `#0F172A`, text `#E2E8F0`, muted `#94A3B8`
 *
 * CSS skins stock Filament chrome (`.fi-sidebar`, `.fi-topbar`, `.fi-main`, `.fi-section`)
 * under `html:not(.dark)` / `html.dark`. Continuous navy column through `.fi-topbar-start`
 * (SIDE / APP / APP_INVERSE) — no Soft Floating float-card geometry.
 *
 * Color chrome is **primary-first**: active washes/rings and subtle canvas tints
 * derive from `--primary-*` (plugin `->primary()`). Mock blue (`#2563EB` / `#3B82F6`)
 * and slate active pill (`#1E293B`) remain only as `var()` / `color-mix` fallbacks.
 * Do not paint active states from accent.
 *
 * Default layout when the plugin does not override: {@see NavigationType::Side}
 * + {@see SideNavMode::Accordion}.
 *
 * References:
 * - `docs/moodboards/navy-sidebar-mock.html`
 * - `docs/moodboards/navy-sidebar-light.png` / `navy-sidebar-dark.png`
 * - `docs/moodboards/dark/04-navy-sidebar.png`
 */
class NavySidebarTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'navy-sidebar';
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
        return 'navy-sidebar.css';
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
            'primary' => '#2563EB',
            'accent' => '#2563EB',
            'surface' => '#FFFFFF',
            'heading' => '#0F172A',
            'font' => 'Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
            'radius' => '8px',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '4rem',
            'bodyBackground' => '#F4F6FA',
            'darkPrimary' => '#3B82F6',
            'darkSurface' => '#0F172A',
            'darkHeading' => '#F1F5F9',
        ];
    }
}
