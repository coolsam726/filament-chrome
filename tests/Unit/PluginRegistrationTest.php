<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Livewire\ChromeSidebar;
use Coolsam\FilamentChrome\Livewire\ChromeTopbar;
use Coolsam\FilamentChrome\Themes\HarborTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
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
