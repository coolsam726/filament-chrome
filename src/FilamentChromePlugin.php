<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Livewire\ChromeSidebar;
use Coolsam\FilamentChrome\Livewire\ChromeTopbar;
use Coolsam\FilamentChrome\Menu\NavigationBridge;
use Coolsam\FilamentChrome\Support\BrandingCss;
use Coolsam\FilamentChrome\Support\ColorFactory;
use Coolsam\FilamentChrome\Themes\ChromeTheme;
use Coolsam\FilamentChrome\Themes\DefaultTheme;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\View\PanelsRenderHook;

class FilamentChromePlugin implements Plugin
{
    public const ID = 'filament-chrome';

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

    /**
     * Resolved navigation type: explicit plugin config → theme default → App.
     */
    public function getNavigationType(): NavigationType
    {
        return $this->navigationType
            ?? $this->theme->defaultNavigationType()
            ?? NavigationType::App;
    }

    public function sideNavMode(SideNavMode | string $mode): static
    {
        $this->sideNavMode = SideNavMode::normalize($mode);

        return $this;
    }

    /**
     * Resolved side-nav mode: explicit plugin config → theme default → Accordion.
     */
    public function getSideNavMode(): SideNavMode
    {
        return $this->sideNavMode
            ?? $this->theme->defaultSideNavMode()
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
     * Resolved treeline: explicit plugin → theme default → SideNavMode heuristic.
     */
    public function hasTreeline(): bool
    {
        return $this->treeline
            ?? $this->theme->defaultTreeline()
            ?? $this->getSideNavMode()->defaultTreeline();
    }

    public function theme(ChromeTheme $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    public function getTheme(): ChromeTheme
    {
        return $this->theme;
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
            darkPrimary: $this->darkPrimary,
            darkAccent: $this->darkAccent,
            darkGray: $this->darkGray,
        );
    }

    public function getPanelId(): ?string
    {
        return $this->panelId;
    }

    public function shouldSidebarOffcanvas(bool $secondaryEmpty = false): bool
    {
        $type = $this->getNavigationType();

        return $type === NavigationType::Top
            || ($type === NavigationType::AppInverse && $secondaryEmpty);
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
        if ($this->getNavigationType() === NavigationType::Top) {
            $panel->topNavigation();
        }

        if ($this->primary !== null) {
            $primaryScale = ColorFactory::hex($this->primary);

            if ($primaryScale !== null) {
                $panel->colors([
                    'primary' => $primaryScale,
                ]);
            }
        } elseif ($tokenPrimary = $this->theme->tokens()['primary'] ?? null) {
            $primaryScale = ColorFactory::hex($tokenPrimary);

            if ($primaryScale !== null) {
                $panel->colors([
                    'primary' => $primaryScale,
                ]);
            }
        }

        $fontFamily = $this->theme->fontFamily();

        if (filled($fontFamily)) {
            $panel->font($fontFamily);
        }

        $panel->renderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn (): string => view('filament-chrome::hooks.styles', [
                'plugin' => $this,
                'theme' => $this->theme,
                'brandingCss' => $this->brandingDarkCss(),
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
                ])->render();
            },
        );
    }

    public function boot(Panel $panel): void
    {
        $assets = [
            Css::make('filament-chrome', __DIR__ . '/../resources/dist/css/chrome.css'),
            Js::make('filament-chrome-nav', __DIR__ . '/../resources/dist/js/chrome-nav.js'),
        ];

        $stylesheet = $this->theme->stylesheet();

        if (filled($stylesheet) && ! str_starts_with((string) $stylesheet, 'http') && ! str_contains((string) $stylesheet, '/')) {
            $path = __DIR__ . '/../resources/dist/css/' . $stylesheet;

            if (is_file($path)) {
                // Match ServiceProvider pack IDs (`filament-chrome-{theme}`) so
                // `php artisan filament:assets` publishes a file the <link> can hit.
                $assets[] = Css::make('filament-chrome-' . $this->theme->id(), $path);
            }
        }

        FilamentAsset::register($assets, 'coolsam/filament-chrome');
    }
}
