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
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Symfony\Component\Console\Input\InputOption;

class FilamentChromeServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-chrome';

    public static string $viewNamespace = 'filament-chrome';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews(static::$viewNamespace)
            ->hasTranslations()
            ->hasInstallCommand(static::configureInstallCommand(...));
    }

    /**
     * `php artisan filament-chrome:install`: publishes the translations
     * (opt out with --without-translations; existing files are kept unless
     * --force) and installs the compiled assets with `filament:assets`.
     */
    protected static function configureInstallCommand(InstallCommand $command): void
    {
        $command
            ->setHidden(false)
            ->setDescription('Install Filament Chrome: publish translations and Filament assets')
            ->addOption('without-translations', null, InputOption::VALUE_NONE, 'Do not publish the translation files')
            ->addOption('force', 'f', InputOption::VALUE_NONE, 'Overwrite translation files that already exist');

        $command->startWith(static function (InstallCommand $command): void {
            if (! $command->option('without-translations')) {
                $command->comment('Publishing translations...');

                $command->callSilently('vendor:publish', array_filter([
                    '--tag' => 'filament-chrome-translations',
                    '--force' => $command->option('force'),
                ]));
            }

            $command->comment('Installing Filament assets...');

            if ($command->callSilently('filament:assets') !== 0) {
                $command->warn('Could not run `php artisan filament:assets`. Run it manually.');
            }
        });

        $command->endWith(static function (InstallCommand $command): void {
            $command->line('Next, register <comment>FilamentChromePlugin::make()</comment> on your panel with <comment>->plugin()</comment>.');
            $command->line('Docs: https://filament.savannabits.com/filament-chrome');
        });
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
