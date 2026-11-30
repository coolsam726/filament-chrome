<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome;

use Coolsam\FilamentChrome\Livewire\ChromeSidebar;
use Coolsam\FilamentChrome\Livewire\ChromeThemeSwitcher;
use Coolsam\FilamentChrome\Livewire\ChromeTopbar;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentChromeServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-chrome';

    public static string $viewNamespace = 'filament-chrome';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews(static::$viewNamespace)
            ->hasTranslations();
    }

    public function packageBooted(): void
    {
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName(),
        );

        if (class_exists(Livewire::class) && $this->app->bound('livewire')) {
            Livewire::component('coolsam.filament-chrome.sidebar', ChromeSidebar::class);
            Livewire::component('coolsam.filament-chrome.topbar', ChromeTopbar::class);
            Livewire::component(ChromeThemeSwitcher::NAME, ChromeThemeSwitcher::class);
        }

        $this->publishes([
            __DIR__ . '/../resources/dist' => public_path('vendor/filament-chrome'),
        ], 'filament-chrome-assets');
    }

    protected function getAssetPackageName(): ?string
    {
        return 'coolsam/filament-chrome';
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets(): array
    {
        // Loaded on request: `filament:assets` publishes every pack, but only
        // panels that register FilamentChromePlugin link them (render hooks).
        return array_map(
            static fn (Asset $asset): Asset => $asset->loadedOnRequest(),
            [
                Css::make('filament-chrome', __DIR__ . '/../resources/dist/css/chrome.css'),
                Css::make('filament-chrome-shamar', __DIR__ . '/../resources/dist/css/shamar.css'),
                Css::make('filament-chrome-harbor', __DIR__ . '/../resources/dist/css/harbor.css'),
                Css::make('filament-chrome-obsidian', __DIR__ . '/../resources/dist/css/obsidian.css'),
                Css::make('filament-chrome-soft-floating', __DIR__ . '/../resources/dist/css/soft-floating.css'),
                Css::make('filament-chrome-midnight-glass', __DIR__ . '/../resources/dist/css/midnight-glass.css'),
                Css::make('filament-chrome-navy-sidebar', __DIR__ . '/../resources/dist/css/navy-sidebar.css'),
                Css::make('filament-chrome-warm-forest-editorial', __DIR__ . '/../resources/dist/css/warm-forest-editorial.css'),
                Css::make('filament-chrome-neo-brutalist', __DIR__ . '/../resources/dist/css/neo-brutalist.css'),
                Css::make('filament-chrome-soft-neumorphic', __DIR__ . '/../resources/dist/css/soft-neumorphic.css'),
                Js::make('filament-chrome-nav', __DIR__ . '/../resources/dist/js/chrome-nav.js'),
            ],
        );
    }
}
