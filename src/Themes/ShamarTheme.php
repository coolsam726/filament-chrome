<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

/**
 * Port of the Savannabits / Shamar look for Filament chrome.
 *
 * Active nav uses `shamar-nav-active rounded-tl-none rounded-br-none`.
 * Primary #F1511B, accent #286291. Fonts: Poppins / Outfit.
 *
 * No preferred navigation layout (null defaults) — pair with any
 * `NavigationType` / `SideNavMode` via the plugin; historically used with App.
 */
class ShamarTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    private const ACTIVE = 'shamar-nav-active rounded-tl-none rounded-br-none';

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'shamar';
    }

    /**
     * @return array<int, string>
     */
    public function googleFonts(): array
    {
        return ['Poppins', 'Outfit'];
    }

    public function fontFamily(): ?string
    {
        return '"Poppins", "Outfit", ui-sans-serif, system-ui, sans-serif';
    }

    public function stylesheet(): ?string
    {
        return 'shamar.css';
    }

    public function navigationItemActive(): string
    {
        return self::ACTIVE;
    }

    public function navigationGroupActive(): string
    {
        return self::ACTIVE;
    }

    /**
     * @return array<string, string>
     */
    public function tokens(): array
    {
        return [
            ...(new DefaultTheme)->tokens(),
            'font' => '"Poppins", "Outfit", ui-sans-serif, system-ui, sans-serif',
            'primary' => '#F1511B',
            'accent' => '#286291',
        ];
    }
}
