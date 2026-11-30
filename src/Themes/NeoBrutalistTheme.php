<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Neo-Brutalist — hard borders, hard offset shadows, mono type, chunky active nav.
 *
 * JSON / spec `"base": "light"` — provided tokens describe **light mode only**:
 * - canvas `#FFFFFF`, paper `#F4F4F0`, stroke `#111111`
 * - text `#111111` / inverted `#FFFFFF`, accent `#FF4D00`, badge `#D9F99D`
 * - hard shadow `3px 3px 0 #111111`, 1.5px stroke borders, 0 radius cards/buttons
 * - nav active: stroke fill + inverted text; nav radius 2px
 *
 * Invented **dark twin** (same neo-brutal grammar, inverted stroke):
 * - canvas `#0A0A0A`, paper `#161616`, stroke `#F4F4F0`
 * - text `#F4F4F0` / inverted `#0A0A0A`, accent `#FF4D00` (kept punchy)
 * - badge `#3F6212` (muted acid green that still pops on near-black)
 * - hard shadow `3px 3px 0 #F4F4F0`
 *
 * Pairs well with `NavigationType::Top` for QA (JSON `structure: top_nav` is a
 * suggestion only — nav mode stays on the plugin, not this class).
 *
 * Plugin `->primary()` / `->accent()` still win over `#FF4D00` fallbacks.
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
        return ['JetBrains Mono'];
    }

    public function fontFamily(): ?string
    {
        return '"JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace';
    }

    public function stylesheet(): ?string
    {
        return 'neo-brutalist.css';
    }

    /**
     * @return array<string, string>
     */
    public function tokens(): array
    {
        return [
            'primary' => '#FF4D00',
            'accent' => '#FF4D00',
            'surface' => '#F4F4F0',
            'heading' => '#111111',
            'font' => '"JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace',
            'radius' => '0px',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '64px',
            'bodyBackground' => '#FFFFFF',
            'darkPrimary' => '#FF4D00',
            'darkSurface' => '#161616',
            'darkHeading' => '#F4F4F0',
        ];
    }
}
