<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Linear / Obsidian — chrome shell with mode-scoped twins.
 *
 * JSON / spec `"base": "dark"` — the listed tokens describe **dark mode only**:
 * - canvas `#0A0A0C`, surface `#111115`, border `#1F1F26`
 * - text `#F4F4F6`, muted `#8A8A98`
 * - accent `#6366F1`, translucent white active wash
 *
 * Invented **light twin** (Linear-style, on-brand):
 * - canvas `#F7F7F8`, surface `#FFFFFF`, border `#E8E8ED`
 * - text `#111113`, muted `#6B6B76`
 * - same indigo accent; active = soft indigo wash + subtle black edge
 *   (`rgba(99,102,241,0.08)` / `box-shadow` ring — not a layout `border`)
 *
 * CSS scopes dark tokens under `html.dark` and light under `html:not(.dark)`.
 * Plugin `->accent()` / `->primary()` win through `:root` branding + `--primary-*`.
 *
 * No preferred navigation layout (`defaultNavigationType` / `defaultSideNavMode`
 * are null) — package defaults (App + Accordion) apply unless the plugin overrides.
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
     * @return 'dark'|'light'|'both'
     */
    public function base(): string
    {
        return 'dark';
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
