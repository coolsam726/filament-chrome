<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\FilamentChromePlugin;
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
