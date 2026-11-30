<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Soft Neumorphic chrome — Soft Floating float geometry + dual/inset shadows.
 *
 * Spec `"base": "both"` — mock HTML / collage item 10 ship authoritative light + dark:
 * - light: page/surface `#E6EAF2`, dual elevate `10px 10px 20px #C5CAD6, -10px -10px 20px #FFFFFF`,
 *   inset active `inset 5px 5px 10px #C5CAD6, inset -5px -5px 10px #FFFFFF`, text `#3A4256`,
 *   muted `#8A93A8`, accent `#4A6CF7`, sidebar radius 22, cards ~18, search pill inset
 * - dark: page `#1E2230`, dual `10px 10px 20px #151822, -10px -10px 20px #272D3E`,
 *   inset with those shadow colors, text `#D8DEEF`, muted `#7E87A0`, accent `#7C9BFF`
 *
 * Layout reuses Soft Floating float/sticky sidebar hooks (`float:1` in the mock). Color
 * chrome is **primary-first**: active text, treeline, and focus rings derive from
 * `--primary-*` (plugin `->primary()`). Mock blue remains only as `var()` fallbacks.
 * Surface matches canvas (true neumorphism) — not Soft Floating’s white card look.
 *
 * Buttons elevate; inputs / search inset. Topbar stays flat — only `.fi-chrome-top-nav`
 * (TOP / APP / APP_INVERSE) is dual-elevated; items flat, active inset like sidebar.
 * Default layout when the plugin does not override: {@see NavigationType::Side} +
 * {@see SideNavMode::Accordion}.
 *
 * References:
 * - `docs/moodboards/soft-neumorphic-mock.html`
 */
class SoftNeumorphicTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'soft-neumorphic';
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
        return 'soft-neumorphic.css';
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
            'primary' => '#4A6CF7',
            'accent' => '#4A6CF7',
            'surface' => '#E6EAF2',
            'heading' => '#3A4256',
            'font' => 'Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
            'radius' => '18px',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '4rem',
            'bodyBackground' => '#E6EAF2',
            'darkPrimary' => '#7C9BFF',
            'darkSurface' => '#1E2230',
            'darkHeading' => '#D8DEEF',
        ];
    }
}
