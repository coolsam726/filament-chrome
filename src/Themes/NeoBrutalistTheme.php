<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Soft Floating / Soft UI chrome (class name kept for API stability).
 *
 * Despite the historical "neo-brutalist" id, this theme matches the soft
 * periwinkle dashboard mock — not hard orange neo-brutal (no #FF4D00, no hard
 * offset shadows, no 0 radius, no JetBrains Mono).
 *
 * Spec `"base": "light"` — light tokens from the HTML mock under `html:not(.dark)`:
 * - canvas `#EEF0F7`, surface `#FFFFFF`, text `#1E2340`
 * - muted `#6B7194`, labels `#8A90B0`, accent `#5B5BF0`
 * - active nav `#ECECFE` / `#4545D8`, radius 12px
 * - sidebar float card radius 20px, soft shadow `0 8px 30px rgba(40,50,120,.10)`
 * - cards radius 16px, soft shadow `0 6px 20px rgba(40,50,120,.07)`
 *
 * Dark twin from the purple-charcoal reference screenshot (`html.dark`):
 * - canvas `#0C1018`, surface `#101418`, border/edge `#1C2030`
 * - text `#F8F8FC`, muted `#7C8090`, accent `#8B5CF6`
 * - active nav wash `#201838` + soft purple ring
 *
 * Default layout when the plugin does not override: {@see NavigationType::Side}
 * + {@see SideNavMode::Accordion} (sidebar tree with exclusive open groups).
 *
 * Plugin `->primary()` / `->accent()` still win over `#5B5BF0` / `#8B5CF6` fallbacks.
 *
 * Reference: `docs/moodboards/neo-brutalist-light-mock.html`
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
            'primary' => '#5B5BF0',
            'accent' => '#5B5BF0',
            'surface' => '#FFFFFF',
            'heading' => '#1E2340',
            'font' => 'Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
            'radius' => '16px',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '4rem',
            'bodyBackground' => '#EEF0F7',
            'darkPrimary' => '#8B5CF6',
            'darkSurface' => '#101418',
            'darkHeading' => '#F8F8FC',
        ];
    }
}
