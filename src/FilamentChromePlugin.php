<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome;

use Closure;
use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Livewire\ChromeSidebar;
use Coolsam\FilamentChrome\Livewire\ChromeThemeSwitcher;
use Coolsam\FilamentChrome\Livewire\ChromeTopbar;
use Coolsam\FilamentChrome\Menu\MenuLayout;
use Coolsam\FilamentChrome\Menu\NavigationBridge;
use Coolsam\FilamentChrome\Support\BrandingCss;
use Coolsam\FilamentChrome\Support\ColorFactory;
use Coolsam\FilamentChrome\Support\ThemePreferences;
use Coolsam\FilamentChrome\Support\ThemePreferenceStore;
use Coolsam\FilamentChrome\Support\ThemeSwitcher;
use Coolsam\FilamentChrome\Themes\ChromeTheme;
use Coolsam\FilamentChrome\Themes\DefaultTheme;
use Filament\Contracts\Plugin;
use Filament\Enums\DatabaseNotificationsPosition;
use Filament\Enums\GlobalSearchPosition;
use Filament\Enums\UserMenuPosition;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;

class FilamentChromePlugin implements Plugin
{
    public const ID = 'filament-chrome';

    public const ASSET_PACKAGE = 'coolsam/filament-chrome';

    /**
     * Explicit navigation type from `->navigationType()`. Null = not set by the
     * consumer; resolve via theme default then package default (App).
     */
    protected ?NavigationType $navigationType = null;

    /**
     * Explicit side-nav mode from `->sideNavMode()` / `->navigationAccordion()`.
     * Null = not set; resolve via theme default then package default (Accordion).
     */
    protected ?SideNavMode $sideNavMode = null;

    /**
     * Explicit treeline from `->treeline()`. Null = not set; resolve via theme
     * `defaultTreeline()` then {@see SideNavMode::defaultTreeline()}.
     */
    protected ?bool $treeline = null;

    protected ChromeTheme $theme;

    protected ?string $primary = null;

    protected ?string $darkPrimary = null;

    protected ?string $accent = null;

    protected ?string $darkAccent = null;

    protected ?string $darkGray = null;

    protected ?string $panelId = null;

    protected ?ThemeSwitcher $themeSwitcher = null;

    protected string $themeSwitcherRenderHook = PanelsRenderHook::GLOBAL_SEARCH_AFTER;

    public function __construct()
    {
        $this->theme = DefaultTheme::make();
    }

    public static function make(): static
    {
        return new static;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function navigationType(NavigationType | string $type): static
    {
        $this->navigationType = NavigationType::normalize($type);

        return $this;
    }

    public function navigationTypeSide(): static
    {
        return $this->navigationType(NavigationType::Side);
    }

    public function navigationTypeTop(): static
    {
        return $this->navigationType(NavigationType::Top);
    }

    public function navigationTypeApp(): static
    {
        return $this->navigationType(NavigationType::App);
    }

    public function navigationTypeAppInverse(): static
    {
        return $this->navigationType(NavigationType::AppInverse);
    }

    /**
     * Resolved navigation type: theme switcher override → explicit plugin config →
     * active theme default → App.
     */
    public function getNavigationType(): NavigationType
    {
        return $this->getThemePreferences()->navigationType
            ?? $this->navigationType
            ?? $this->getTheme()->defaultNavigationType()
            ?? NavigationType::App;
    }

    public function sideNavMode(SideNavMode | string $mode): static
    {
        $this->sideNavMode = SideNavMode::normalize($mode);

        return $this;
    }

    public function sideNavModeAccordion(): static
    {
        return $this->sideNavMode(SideNavMode::Accordion);
    }

    public function sideNavModeStatic(): static
    {
        return $this->sideNavMode(SideNavMode::Static);
    }

    /**
     * Resolved side-nav mode: theme switcher override → explicit plugin config →
     * active theme default → Accordion.
     */
    public function getSideNavMode(): SideNavMode
    {
        return $this->getThemePreferences()->sideNavMode
            ?? $this->sideNavMode
            ?? $this->getTheme()->defaultSideNavMode()
            ?? SideNavMode::Accordion;
    }

    public function navigationAccordion(bool $accordion = true): static
    {
        $this->sideNavMode = $accordion ? SideNavMode::Accordion : SideNavMode::Static;

        return $this;
    }

    /**
     * Force nested-nav treeline connectors on or off.
     *
     * When unset, theme {@see ChromeTheme::defaultTreeline()} applies, then the
     * resolved {@see SideNavMode} heuristic (Accordion → on, Static → off).
     * Applies globally — including TOP dropdown / More nested trees.
     */
    public function treeline(bool $enabled = true): static
    {
        $this->treeline = $enabled;

        return $this;
    }

    /**
     * Resolved treeline: theme switcher override → explicit plugin → theme default →
     * SideNavMode heuristic.
     */
    public function hasTreeline(): bool
    {
        return $this->getThemePreferences()->treeline
            ?? $this->treeline
            ?? $this->getTheme()->defaultTreeline()
            ?? $this->getSideNavMode()->defaultTreeline();
    }

    public function theme(ChromeTheme $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    /**
     * Active theme: the user's theme switcher choice → switcher default → `->theme()`.
     */
    public function getTheme(): ChromeTheme
    {
        if ($this->themeSwitcher === null) {
            return $this->theme;
        }

        $chosen = $this->themeSwitcher->find($this->getThemePreferences()->theme);

        if ($chosen === null) {
            return $this->getDefaultTheme();
        }

        return $chosen->id() === $this->theme->id() ? $this->theme : $chosen;
    }

    /**
     * Theme from `->theme()`, ignoring any theme switcher choice.
     */
    public function getConfiguredTheme(): ChromeTheme
    {
        return $this->theme;
    }

    /**
     * Theme used before a user picks one: `->theme()` when the switcher offers it,
     * otherwise the first switcher theme.
     */
    public function getDefaultTheme(): ChromeTheme
    {
        return $this->themeSwitcher?->defaultTheme($this->theme) ?? $this->theme;
    }

    /**
     * Let users pick a theme and brand colors from an aside modal.
     *
     * `false` disables it. An array lists the offered themes — class strings (label
     * from `filament-chrome::themes.{id}` or the theme id), a class-keyed map of labels
     * (string, Htmlable, or a Closure resolved per request), or theme instances.
     *
     * @param  false|array<int|class-string<ChromeTheme>, class-string<ChromeTheme>|ChromeTheme|string|Htmlable|Closure>  $themes
     */
    public function themeSwitcher(false | array $themes = ThemeSwitcher::BUNDLED_THEMES): static
    {
        $this->themeSwitcher = $themes === false ? null : ThemeSwitcher::make($themes);

        return $this;
    }

    /**
     * Panel render hook that renders the theme switcher trigger button.
     */
    public function themeSwitcherRenderHook(string $hook): static
    {
        $this->themeSwitcherRenderHook = $hook;

        return $this;
    }

    public function hasThemeSwitcher(): bool
    {
        return $this->themeSwitcher !== null;
    }

    public function getThemeSwitcher(): ?ThemeSwitcher
    {
        return $this->themeSwitcher;
    }

    public function getThemeSwitcherRenderHook(): string
    {
        return $this->themeSwitcherRenderHook;
    }

    public function getThemePreferences(): ThemePreferences
    {
        if ($this->themeSwitcher === null) {
            return new ThemePreferences;
        }

        return ThemePreferenceStore::load($this->panelId);
    }

    /**
     * Effective light primary: user choice → `->primary()` → active theme token.
     */
    public function getResolvedPrimary(): ?string
    {
        return $this->getThemePreferences()->primary
            ?? $this->primary
            ?? ColorFactory::normalizeHex($this->getTheme()->tokens()['primary'] ?? null);
    }

    /**
     * Effective light accent: user choice → `->accent()` → theme token.
     */
    public function getResolvedAccent(?ChromeTheme $theme = null): ?string
    {
        return $this->getThemePreferences()->accent
            ?? $this->accent
            ?? (($theme ?? $this->getTheme())->tokens()['accent'] ?? null);
    }

    public function getResolvedDarkPrimary(): ?string
    {
        return $this->getThemePreferences()->darkPrimary ?? $this->darkPrimary;
    }

    public function getResolvedDarkAccent(): ?string
    {
        return $this->getThemePreferences()->darkAccent ?? $this->darkAccent;
    }

    public function primary(?string $hex): static
    {
        $this->primary = ColorFactory::normalizeHex($hex);

        return $this;
    }

    public function getPrimary(): ?string
    {
        return $this->primary;
    }

    public function darkPrimary(?string $hex): static
    {
        $this->darkPrimary = ColorFactory::normalizeHex($hex);

        return $this;
    }

    public function getDarkPrimary(): ?string
    {
        return $this->darkPrimary;
    }

    public function accent(?string $hex): static
    {
        $this->accent = ColorFactory::normalizeHex($hex);

        return $this;
    }

    public function getAccent(): ?string
    {
        return $this->accent;
    }

    public function darkAccent(?string $hex): static
    {
        $this->darkAccent = ColorFactory::normalizeHex($hex);

        return $this;
    }

    public function getDarkAccent(): ?string
    {
        return $this->darkAccent;
    }

    public function darkGray(?string $hex): static
    {
        $this->darkGray = ColorFactory::normalizeHex($hex);

        return $this;
    }

    public function getDarkGray(): ?string
    {
        return $this->darkGray;
    }

    public function brandingDarkCss(): string
    {
        return BrandingCss::build(
            darkPrimary: $this->getResolvedDarkPrimary(),
            darkAccent: $this->getResolvedDarkAccent(),
            darkGray: $this->darkGray,
        );
    }

    /**
     * Branding CSS for the STYLES_AFTER hook.
     *
     * With the theme switcher on, the light primary is re-emitted at render time
     * because the user's theme / color choice is only known once the session starts.
     */
    public function brandingCss(): string
    {
        $light = $this->themeSwitcher !== null
            ? BrandingCss::lightOverrides($this->getResolvedPrimary())
            : '';

        return $light . $this->brandingDarkCss();
    }

    public function getPanelId(): ?string
    {
        return $this->panelId;
    }

    public function shouldSidebarOffcanvas(bool $secondaryEmpty = false): bool
    {
        $type = $this->getNavigationType();

        return $type === NavigationType::Top
            || ($type === NavigationType::AppInverse && $secondaryEmpty && ! $this->sidebarHasPersistentContent());
    }

    /**
     * Effective desktop offcanvas for a resolved layout.
     *
     * TOP mirrors Filament `topNavigation()` (sidebar hidden on desktop). An
     * APP_INVERSE empty secondary only reclaims the column when nothing else
     * lives there — sidebar render hooks, tenant menu, sidebar global search,
     * or a sidebar user / database-notifications footer keep it docked.
     */
    public function resolveSidebarOffcanvas(MenuLayout $layout): bool
    {
        if (! $layout->sidebarOffcanvas) {
            return false;
        }

        return $layout->navigationType !== NavigationType::AppInverse
            || ! $this->sidebarHasPersistentContent();
    }

    /**
     * Whether the sidebar column renders content besides chrome navigation.
     */
    public function sidebarHasPersistentContent(): bool
    {
        try {
            foreach ([
                PanelsRenderHook::SIDEBAR_START,
                PanelsRenderHook::SIDEBAR_NAV_START,
                PanelsRenderHook::SIDEBAR_NAV_END,
                PanelsRenderHook::SIDEBAR_FOOTER,
            ] as $hook) {
                if (FilamentView::hasRenderHook($hook)) {
                    return true;
                }
            }

            if (filament()->getCurrentPanel() === null) {
                return false;
            }

            if (filament()->hasTenancy() && filament()->hasTenantMenu()) {
                return true;
            }

            if (filament()->isGlobalSearchEnabled() && filament()->getGlobalSearchPosition() === GlobalSearchPosition::Sidebar) {
                return true;
            }

            if (! filament()->auth()->check()) {
                return false;
            }

            return (filament()->hasDatabaseNotifications() && filament()->getDatabaseNotificationsPosition() === DatabaseNotificationsPosition::Sidebar)
                || (filament()->hasUserMenu() && filament()->getUserMenuPosition() === UserMenuPosition::Sidebar);
        } catch (\Throwable) {
            return false;
        }
    }

    public function showsChromeTopNav(): bool
    {
        return in_array($this->getNavigationType(), [
            NavigationType::App,
            NavigationType::AppInverse,
            NavigationType::Top,
        ], true);
    }

    public function register(Panel $panel): void
    {
        $this->panelId = $panel->getId();
        FilamentChrome::bind($panel, $this);

        $panel
            ->sidebarLivewireComponent(ChromeSidebar::class)
            ->topbarLivewireComponent(ChromeTopbar::class);

        // TOP uses Filament's top-navigation body class; APP/INVERSE keep a sidebar column.
        // With the switcher, the active theme's default is only known at render time.
        if ($this->themeSwitcher !== null) {
            $panel->topNavigation(fn (): bool => $this->getNavigationType() === NavigationType::Top);
        } elseif ($this->getNavigationType() === NavigationType::Top) {
            $panel->topNavigation();
        }

        $primaryScale = ColorFactory::hex($this->primary ?? ($this->getDefaultTheme()->tokens()['primary'] ?? null));

        if ($primaryScale !== null) {
            $panel->colors([
                'primary' => $primaryScale,
            ]);
        }

        if ($this->themeSwitcher !== null) {
            $panel->font(fn (): ?string => $this->getTheme()->fontFamily());
        } elseif (filled($fontFamily = $this->theme->fontFamily())) {
            $panel->font($fontFamily);
        }

        // Chrome assets are registered `loadedOnRequest()` (published, never
        // auto-linked), so only panels that use this plugin load them.
        $panel->renderHook(
            PanelsRenderHook::STYLES_BEFORE,
            fn (): string => $this->renderAssetHtml(FilamentAsset::getStyles([self::ASSET_PACKAGE]), 'filament-chrome'),
        );

        $panel->renderHook(
            PanelsRenderHook::SCRIPTS_BEFORE,
            fn (): string => $this->renderAssetHtml(FilamentAsset::getScripts([self::ASSET_PACKAGE]), 'filament-chrome-nav'),
        );

        $panel->renderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn (): string => view('filament-chrome::hooks.styles', [
                'plugin' => $this,
                'theme' => $this->getTheme(),
                'brandingCss' => $this->brandingCss(),
            ])->render(),
        );

        $panel->renderHook(
            PanelsRenderHook::BODY_START,
            function (): string {
                // Avoid resolving Filament navigation on guest/auth screens where
                // panel page routes may not be fully safe to generate yet.
                $layout = null;

                try {
                    if (filament()->auth()->check()) {
                        $layout = NavigationBridge::layout(
                            navigationType: $this->getNavigationType(),
                            sideNavMode: $this->getSideNavMode(),
                        );
                    }
                } catch (\Throwable) {
                    $layout = null;
                }

                return view('filament-chrome::hooks.body-attributes', [
                    'plugin' => $this,
                    'layout' => $layout,
                    'offcanvas' => $layout !== null
                        ? $this->resolveSidebarOffcanvas($layout)
                        : $this->shouldSidebarOffcanvas(),
                ])->render();
            },
        );

        if ($this->themeSwitcher !== null) {
            $this->registerThemeSwitcherHooks($panel);
        }
    }

    public function boot(Panel $panel): void
    {
        $themes = [$this->theme, ...array_values($this->themeSwitcher?->themes() ?? [])];

        foreach ($themes as $theme) {
            $this->registerThemeStylesheet($theme);
        }
    }

    protected function registerThemeSwitcherHooks(Panel $panel): void
    {
        $panel->renderHook(
            $this->themeSwitcherRenderHook,
            fn (): string => filament()->auth()->check()
                ? view('filament-chrome::theme-switcher.trigger')->render()
                : '',
        );

        // The aside lives at BODY_END so the slide-over is not trapped inside a themed
        // topbar (transforms / backdrop filters break `position: fixed`).
        $panel->renderHook(
            PanelsRenderHook::BODY_END,
            fn (): string => filament()->auth()->check()
                ? Blade::render("@livewire('" . ChromeThemeSwitcher::NAME . "', [], key('filament-chrome-theme-switcher'))")
                : '',
        );
    }

    protected function registerThemeStylesheet(ChromeTheme $theme): void
    {
        $stylesheet = $theme->stylesheet();

        if (blank($stylesheet) || str_starts_with((string) $stylesheet, 'http') || str_contains((string) $stylesheet, '/')) {
            return;
        }

        $id = 'filament-chrome-' . $theme->id();

        foreach (FilamentAsset::getStyles([self::ASSET_PACKAGE]) as $style) {
            if ($style->getId() === $id) {
                return;
            }
        }

        $path = __DIR__ . '/../resources/dist/css/' . $stylesheet;

        if (is_file($path)) {
            // Custom theme ids reusing a bundled pack: the STYLES_AFTER hook links
            // `filament-chrome-{theme}` explicitly, so keep it on-request too.
            FilamentAsset::register([
                Css::make($id, $path)->loadedOnRequest(),
            ], self::ASSET_PACKAGE);
        }
    }

    /**
     * @param  array<Css|Js>  $assets
     */
    protected function renderAssetHtml(array $assets, string $id): string
    {
        foreach ($assets as $asset) {
            if ($asset->getId() === $id) {
                return $asset->getHtml()->toHtml();
            }
        }

        return '';
    }
}
