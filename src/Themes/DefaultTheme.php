<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Stock Filament Chrome theme — Filament-like active nav (gray wash + primary).
 *
 * Default layout when the plugin does not override: {@see NavigationType::Side}
 * + {@see SideNavMode::Static} (full tree open; treeline off via Static heuristic).
 */
class DefaultTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'default';
    }

    public function stylesheet(): ?string
    {
        return 'chrome.css';
    }

    public function defaultNavigationType(): ?NavigationType
    {
        return NavigationType::Side;
    }

    public function defaultSideNavMode(): ?SideNavMode
    {
        return SideNavMode::Static;
    }

    /**
     * Filament stock hook class — chrome.css styles fi-active + fi-chrome-nav-active.
     */
    public function navigationItemActive(): string
    {
        return 'fi-active';
    }

    /**
     * Parent / group headers use the same hook; CSS colors the icon only (no wash).
     */
    public function navigationGroupActive(): string
    {
        return 'fi-active';
    }

    /**
     * @return array<string, string>
     */
    public function tokens(): array
    {
        return [
            'primary' => '#f1511b',
            'accent' => '#286291',
            'surface' => '#ffffff',
            'heading' => '#111827',
            'font' => 'ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji"',
            'radius' => '0.5rem',
            'sidebarWidth' => '16rem',
            'topbarHeight' => '3.75rem',
            'bodyBackground' => '#f8fafc',
            'darkPrimary' => '#C9A57B',
            'darkSurface' => '#1F2937',
            'darkHeading' => '#F3F4F6',
        ];
    }
}
