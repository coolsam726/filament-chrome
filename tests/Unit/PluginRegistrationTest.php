<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Livewire\ChromeSidebar;
use Coolsam\FilamentChrome\Livewire\ChromeTopbar;
use Coolsam\FilamentChrome\Themes\HarborTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Filament\Panel;

it('registers chrome livewire components and top navigation for TOP', function () {
    $panel = Panel::make()
        ->id('chrome-test')
        ->path('chrome-test');

    $plugin = FilamentChromePlugin::make()
        ->navigationType(NavigationType::Top)
        ->theme(HarborTheme::make())
        ->primary('#0F766E');

    $plugin->register($panel);

    expect($panel->getSidebarLivewireComponent())->toBe(ChromeSidebar::class)
        ->and($panel->getTopbarLivewireComponent())->toBe(ChromeTopbar::class)
        ->and($panel->hasTopNavigation())->toBeTrue()
        ->and($plugin->showsChromeTopNav())->toBeTrue();
});

it('registers primary palette with exact hex at 500', function () {
    $panel = Panel::make()
        ->id('chrome-primary')
        ->path('chrome-primary');

    FilamentChromePlugin::make()
        ->primary('#286291')
        ->register($panel);

    $colors = $panel->getColors();

    expect($colors)->toHaveKey('primary')
        ->and($colors['primary'][500])->toBe('#286291');
});

it('lets Harbor plugin branding win over theme primary and accent tokens', function () {
    $panel = Panel::make()
        ->id('harbor-branding')
        ->path('harbor-branding');

    $plugin = FilamentChromePlugin::make()
        ->theme(HarborTheme::make())
        ->primary('#286291')
        ->accent('#F1511B');

    $plugin->register($panel);

    $colors = $panel->getColors();
    $styles = view('filament-chrome::hooks.styles', [
        'plugin' => $plugin,
        'theme' => $plugin->getTheme(),
        'brandingCss' => $plugin->brandingDarkCss(),
    ])->render();

    expect($colors)->toHaveKey('primary')
        ->and($colors['primary'][500])->toBe('#286291')
        ->and($colors['primary'][500])->not->toBe('#0f6e6e')
        ->and($styles)->toContain('--fi-chrome-accent: #f1511b')
        ->and($styles)->not->toContain('#74453f')
        ->and($styles)->toContain('var(--primary-500,#0F6E6E)')
        ->and(HarborTheme::make()->extraCss())->not->toMatch('/color:\s*#0[Ff]6[Ee]6[Ee]/');
});

it('falls back to Harbor theme tokens when branding unset', function () {
    $panel = Panel::make()
        ->id('harbor-defaults')
        ->path('harbor-defaults');

    $plugin = FilamentChromePlugin::make()
        ->theme(HarborTheme::make());

    $plugin->register($panel);

    $colors = $panel->getColors();
    $styles = view('filament-chrome::hooks.styles', [
        'plugin' => $plugin,
        'theme' => $plugin->getTheme(),
        'brandingCss' => $plugin->brandingDarkCss(),
    ])->render();
    $tokens = HarborTheme::make()->tokens();

    expect($colors['primary'][500])->toBe('#0f6e6e')
        ->and($styles)->toContain('--fi-chrome-accent: ' . $tokens['accent']);
});

it('lets Soft Floating plugin branding win over theme primary and accent tokens', function () {
    $panel = Panel::make()
        ->id('soft-floating-branding')
        ->path('soft-floating-branding');

    $plugin = FilamentChromePlugin::make()
        ->theme(SoftFloatingTheme::make())
        ->primary('#F1511B')
        ->accent('#286291');

    $plugin->register($panel);

    $colors = $panel->getColors();
    $styles = view('filament-chrome::hooks.styles', [
        'plugin' => $plugin,
        'theme' => $plugin->getTheme(),
        'brandingCss' => $plugin->brandingDarkCss(),
    ])->render();
    $themeCss = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-floating.css');

    expect($colors)->toHaveKey('primary')
        ->and($colors['primary'][500])->toBe('#f1511b')
        ->and($colors['primary'][500])->not->toBe('#5b5bf0')
        ->and($styles)->toContain('--fi-chrome-accent: #286291')
        ->and($styles)->not->toContain('#5b5bf0')
        ->and($themeCss)->toContain('--fi-chrome-canvas: color-mix(in srgb, var(--primary-500, #5b5bf0) 7%, #f5f5f6)')
        ->and($themeCss)->toMatch('/color-mix\(\s*in srgb,\s*var\(--primary-500, #5b5bf0\) 12%,/s')
        ->and($themeCss)->toContain('--fi-chrome-nav-active-text: var(--primary-600, #4545d8)')
        ->and($themeCss)->not->toContain('var(--fi-chrome-accent, var(--primary-500')
        ->and($themeCss)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#5b5bf0/is');
});

it('falls back to Soft Floating theme accent when branding unset', function () {
    $panel = Panel::make()
        ->id('soft-floating-defaults')
        ->path('soft-floating-defaults');

    $plugin = FilamentChromePlugin::make()
        ->theme(SoftFloatingTheme::make());

    $plugin->register($panel);

    $colors = $panel->getColors();
    $styles = view('filament-chrome::hooks.styles', [
        'plugin' => $plugin,
        'theme' => $plugin->getTheme(),
        'brandingCss' => $plugin->brandingDarkCss(),
    ])->render();
    $tokens = SoftFloatingTheme::make()->tokens();

    expect($colors['primary'][500])->toBe('#5b5bf0')
        ->and($styles)->toContain('--fi-chrome-accent: ' . $tokens['accent']);
});

it('keeps sidebar for APP and APP_INVERSE without filament topNavigation flag', function (NavigationType $type) {
    $panel = Panel::make()->id('chrome-' . $type->value)->path('chrome-' . $type->value);

    FilamentChromePlugin::make()
        ->navigationType($type)
        ->theme(ShamarTheme::make())
        ->register($panel);

    expect($panel->hasTopNavigation())->toBeFalse()
        ->and($panel->getSidebarLivewireComponent())->toBe(ChromeSidebar::class);
})->with([
    NavigationType::App,
    NavigationType::AppInverse,
    NavigationType::Side,
]);
