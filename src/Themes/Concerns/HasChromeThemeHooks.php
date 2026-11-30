<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes\Concerns;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;

trait HasChromeThemeHooks
{
    public function id(): string
    {
        return 'custom';
    }

    /**
     * @return 'dark'|'light'|'both'
     */
    public function base(): string
    {
        return 'both';
    }

    public function fontFamily(): ?string
    {
        return $this->tokens()['font'] ?? null;
    }

    /**
     * @return array<int, string>
     */
    public function googleFonts(): array
    {
        return [];
    }

    public function stylesheet(): ?string
    {
        return null;
    }

    public function extraCss(): string
    {
        return '';
    }

    public function sidebar(): string
    {
        return '';
    }

    public function topbar(): string
    {
        return '';
    }

    public function brand(): string
    {
        return '';
    }

    public function navigation(): string
    {
        return '';
    }

    public function navigationItem(): string
    {
        return '';
    }

    public function navigationItemActive(): string
    {
        return '';
    }

    public function navigationGroup(): string
    {
        return '';
    }

    public function navigationGroupActive(): string
    {
        return '';
    }

    public function content(): string
    {
        return '';
    }

    public function sidebarFoot(): string
    {
        return '';
    }

    public function auth(): string
    {
        return '';
    }

    public function authCard(): string
    {
        return '';
    }

    /**
     * @return array<string, string>
     */
    public function tokens(): array
    {
        return [];
    }

    /**
     * No theme preference — plugin / package defaults apply.
     */
    public function defaultNavigationType(): ?NavigationType
    {
        return null;
    }

    /**
     * No theme preference — plugin / package defaults apply.
     */
    public function defaultSideNavMode(): ?SideNavMode
    {
        return null;
    }

    /**
     * No theme preference — SideNavMode heuristic applies.
     */
    public function defaultTreeline(): ?bool
    {
        return null;
    }
}
