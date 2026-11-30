<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Themes;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;

/**
 * Panel chrome theme contract.
 *
 * Themes own nearly all visual chrome; navigation modes own layout.
 * Hooks return extra CSS classes appended onto Filament chrome slots.
 * Empty hooks leave the stock look.
 *
 * Themes are CSS skins: they never replace Filament's panel layout or render
 * hooks. The plugin itself swaps only the sidebar / topbar Livewire components
 * to render the chrome navigation tree; the surrounding shell (render hooks,
 * tenant menu, global search, notifications, user menu) stays stock.
 *
 * Themes may optionally prefer a {@see NavigationType} / {@see SideNavMode}
 * via {@see defaultNavigationType()} / {@see defaultSideNavMode()}. Those
 * apply only when the plugin does **not** call `->navigationType()` /
 * `->sideNavMode()` / `->navigationAccordion()`. Null means no preference
 * (package defaults: App + Accordion).
 *
 * ## Light / dark `base` (JSON → theme authoring)
 *
 * JSON theme specs should include `"base": "dark" | "light"`. That value is the
 * mode the provided canvas/surface/border/text tokens describe — **not** a
 * request to force that appearance in both Filament modes.
 *
 * | JSON `base` | Tokens apply under | Opposite mode |
 * |-------------|--------------------|---------------|
 * | `"dark"`    | `html.dark`        | Invent a coherent light twin (do not leave unthemed chrome) |
 * | `"light"`   | `html:not(.dark)`  | Invent a coherent dark twin |
 * | (dual / flat shells) | both modes as designed | e.g. Shamar/Harbor |
 *
 * Map JSON `base` to {@see base()}: `'dark'`, `'light'`, or `'both'`.
 * Filament mode is the `dark` class on `html` (use `html.dark` / `html:not(.dark)`).
 * Plugin `->primary()` / `->accent()` still win over theme fallbacks.
 *
 * @phpstan-type ThemeTokens array{
 *     primary?: string,
 *     accent?: string,
 *     surface?: string,
 *     heading?: string,
 *     font?: string,
 *     radius?: string,
 *     sidebarWidth?: string,
 *     topbarHeight?: string,
 *     bodyBackground?: string,
 *     darkPrimary?: string,
 *     darkSurface?: string,
 *     darkHeading?: string
 * }
 */
interface ChromeTheme
{
    /** Short name used in theme errors and data attributes. */
    public function id(): string;

    /**
     * Which Filament mode the theme’s primary JSON/spec colors describe.
     *
     * - `'dark'` — canvas/surface/text tokens target `html.dark`; light mode needs a twin
     * - `'light'` — tokens target `html:not(.dark)`; dark mode needs a twin
     * - `'both'` — intentionally dual (flat shells that restyle both modes)
     *
     * @return 'dark'|'light'|'both'
     */
    public function base(): string;

    /** CSS font-family stack for the panel body. */
    public function fontFamily(): ?string;

    /**
     * Google font family names (e.g. `Poppins`). Empty adds no font stylesheet.
     *
     * @return array<int, string>
     */
    public function googleFonts(): array;

    /**
     * Stylesheet asset name under dist/css (e.g. `shamar.css`), a public URL, or null.
     */
    public function stylesheet(): ?string;

    /** Extra CSS injected after the theme stylesheet. */
    public function extraCss(): string;

    /** Extra classes for the sidebar chrome. */
    public function sidebar(): string;

    /** Extra classes for the topbar chrome. */
    public function topbar(): string;

    /** Extra classes for brand marks. */
    public function brand(): string;

    /** Extra classes for navigation roots / lists. */
    public function navigation(): string;

    /** Extra classes for nav items / links. */
    public function navigationItem(): string;

    /** Extra classes for the open page leaf. */
    public function navigationItemActive(): string;

    /** Extra classes for nav groups. */
    public function navigationGroup(): string;

    /** Extra classes for a group that contains the open page. */
    public function navigationGroupActive(): string;

    /** Extra classes for main content. */
    public function content(): string;

    /** Extra classes for sidebar foot / user area. */
    public function sidebarFoot(): string;

    /** Extra classes for the guest auth document. */
    public function auth(): string;

    /** Extra classes for the auth card. */
    public function authCard(): string;

    /**
     * Optional palette / size tokens.
     *
     * @return ThemeTokens
     */
    public function tokens(): array;

    /**
     * Preferred navigation layout when the plugin does not set one explicitly.
     *
     * Return `null` to keep the package default ({@see NavigationType::App}).
     */
    public function defaultNavigationType(): ?NavigationType;

    /**
     * Preferred side-nav accordion/static mode when the plugin does not set one.
     *
     * Return `null` to keep the package default ({@see SideNavMode::Accordion}).
     * Only meaningful for navigation types that honor SideNavMode on desktop.
     */
    public function defaultSideNavMode(): ?SideNavMode;

    /**
     * Preferred nested-nav treeline visibility when the plugin does not call
     * `->treeline()`.
     *
     * Return `null` to follow the resolved {@see SideNavMode} heuristic
     * ({@see SideNavMode::defaultTreeline()} — Accordion on, Static off).
     * Explicit plugin `->treeline(true|false)` always wins.
     */
    public function defaultTreeline(): ?bool;
}
