<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Themes\NeoBrutalistTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;

it('configures fluent plugin options', function () {
    $plugin = FilamentChromePlugin::make()
        ->navigationType(NavigationType::AppInverse)
        ->sideNavMode(SideNavMode::Static)
        ->theme(ShamarTheme::make())
        ->primary('#F1511B')
        ->darkPrimary('#C9A57B')
        ->accent('#286291')
        ->darkAccent('#8FCBD6');

    expect($plugin->getId())->toBe('filament-chrome')
        ->and($plugin->getNavigationType())->toBe(NavigationType::AppInverse)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Static)
        ->and($plugin->getTheme()->id())->toBe('shamar')
        ->and($plugin->getPrimary())->toBe('#f1511b')
        ->and($plugin->getDarkPrimary())->toBe('#c9a57b')
        ->and($plugin->brandingDarkCss())->toContain('.dark')
        ->and($plugin->brandingDarkCss())->toContain('#c9a57b');
});

it('toggles accordion via navigationAccordion helper', function () {
    $plugin = FilamentChromePlugin::make()->navigationAccordion(false);

    expect($plugin->getSideNavMode())->toBe(SideNavMode::Static);

    $plugin->navigationAccordion();

    expect($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('leaves branding css empty without dark overrides', function () {
    $plugin = FilamentChromePlugin::make()->primary('#F1511B');

    expect($plugin->brandingDarkCss())->toBe('');
});

it('defaults to APP navigation', function () {
    expect(FilamentChromePlugin::make()->getNavigationType())->toBe(NavigationType::App);
});

it('applies neo-brutalist theme navigation defaults when plugin does not override', function () {
    $plugin = FilamentChromePlugin::make()->theme(NeoBrutalistTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('lets explicit navigationType win over neo-brutalist theme default', function () {
    $plugin = FilamentChromePlugin::make()
        ->theme(NeoBrutalistTheme::make())
        ->navigationType(NavigationType::Top);

    expect($plugin->getNavigationType())->toBe(NavigationType::Top)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('lets explicit sideNavMode win over neo-brutalist theme default', function () {
    $plugin = FilamentChromePlugin::make()
        ->theme(NeoBrutalistTheme::make())
        ->sideNavMode(SideNavMode::Static);

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Static);
});

it('lets navigationAccordion win over theme sideNavMode default', function () {
    $plugin = FilamentChromePlugin::make()
        ->theme(NeoBrutalistTheme::make())
        ->navigationAccordion(false);

    expect($plugin->getSideNavMode())->toBe(SideNavMode::Static);
});

it('keeps package defaults when theme has no navigation preference', function () {
    $plugin = FilamentChromePlugin::make()->theme(ShamarTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::App)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});
