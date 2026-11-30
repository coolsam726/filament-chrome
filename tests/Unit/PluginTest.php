<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Themes\DefaultTheme;
use Coolsam\FilamentChrome\Themes\HarborTheme;
use Coolsam\FilamentChrome\Themes\MidnightGlassTheme;
use Coolsam\FilamentChrome\Themes\NavySidebarTheme;
use Coolsam\FilamentChrome\Themes\NeoBrutalistTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Coolsam\FilamentChrome\Themes\SoftNeumorphicTheme;
use Coolsam\FilamentChrome\Themes\WarmForestEditorialTheme;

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

it('sets the navigation type through per-case helpers', function (string $helper, NavigationType $expected) {
    $plugin = FilamentChromePlugin::make()->theme(SoftFloatingTheme::make());

    expect($plugin->{$helper}())->toBe($plugin)
        ->and($plugin->getNavigationType())->toBe($expected);
})->with([
    'side' => ['navigationTypeSide', NavigationType::Side],
    'top' => ['navigationTypeTop', NavigationType::Top],
    'app' => ['navigationTypeApp', NavigationType::App],
    'app inverse' => ['navigationTypeAppInverse', NavigationType::AppInverse],
]);

it('sets the side-nav mode through per-case helpers', function (string $helper, SideNavMode $expected, SideNavMode $themeDefault) {
    $theme = $themeDefault === SideNavMode::Static ? DefaultTheme::make() : SoftFloatingTheme::make();
    $plugin = FilamentChromePlugin::make()->theme($theme);

    expect($plugin->getSideNavMode())->toBe($themeDefault)
        ->and($plugin->{$helper}())->toBe($plugin)
        ->and($plugin->getSideNavMode())->toBe($expected);
})->with([
    'accordion over a static theme default' => ['sideNavModeAccordion', SideNavMode::Accordion, SideNavMode::Static],
    'static over an accordion theme default' => ['sideNavModeStatic', SideNavMode::Static, SideNavMode::Accordion],
]);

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

it('defaults to SIDE navigation with Static side-nav mode via DefaultTheme', function () {
    $plugin = FilamentChromePlugin::make();

    expect($plugin->getTheme())->toBeInstanceOf(DefaultTheme::class)
        ->and($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Static)
        ->and($plugin->hasTreeline())->toBeFalse();
});

it('applies soft-floating theme navigation defaults when plugin does not override', function () {
    $plugin = FilamentChromePlugin::make()->theme(SoftFloatingTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('applies midnight-glass theme navigation defaults when plugin does not override', function () {
    $plugin = FilamentChromePlugin::make()->theme(MidnightGlassTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('applies neo-brutalist theme navigation defaults when plugin does not override', function () {
    $plugin = FilamentChromePlugin::make()->theme(NeoBrutalistTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('applies soft-neumorphic theme navigation defaults when plugin does not override', function () {
    $plugin = FilamentChromePlugin::make()->theme(SoftNeumorphicTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('applies navy-sidebar theme navigation defaults when plugin does not override', function () {
    $plugin = FilamentChromePlugin::make()->theme(NavySidebarTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('applies warm-forest-editorial theme navigation defaults when plugin does not override', function () {
    $plugin = FilamentChromePlugin::make()->theme(WarmForestEditorialTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('lets explicit navigationType win over soft-floating theme default', function () {
    $plugin = FilamentChromePlugin::make()
        ->theme(SoftFloatingTheme::make())
        ->navigationType(NavigationType::Top);

    expect($plugin->getNavigationType())->toBe(NavigationType::Top)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('lets explicit sideNavMode win over soft-floating theme default', function () {
    $plugin = FilamentChromePlugin::make()
        ->theme(SoftFloatingTheme::make())
        ->sideNavMode(SideNavMode::Static);

    expect($plugin->getNavigationType())->toBe(NavigationType::Side)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Static);
});

it('lets navigationAccordion win over theme sideNavMode default', function () {
    $plugin = FilamentChromePlugin::make()
        ->theme(SoftFloatingTheme::make())
        ->navigationAccordion(false);

    expect($plugin->getSideNavMode())->toBe(SideNavMode::Static);
});

it('applies shamar theme AppInverse navigation default when plugin does not override', function () {
    $plugin = FilamentChromePlugin::make()->theme(ShamarTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::AppInverse)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('keeps package defaults when theme has no navigation preference', function () {
    $plugin = FilamentChromePlugin::make()->theme(HarborTheme::make());

    expect($plugin->getNavigationType())->toBe(NavigationType::App)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion);
});

it('enables treeline by default for Accordion side-nav mode', function () {
    $plugin = FilamentChromePlugin::make()->sideNavMode(SideNavMode::Accordion);

    expect($plugin->hasTreeline())->toBeTrue()
        ->and(SideNavMode::Accordion->defaultTreeline())->toBeTrue();
});

it('disables treeline by default for Static side-nav mode', function () {
    $plugin = FilamentChromePlugin::make()->sideNavMode(SideNavMode::Static);

    expect($plugin->hasTreeline())->toBeFalse()
        ->and(SideNavMode::Static->defaultTreeline())->toBeFalse();
});

it('lets explicit treeline override SideNavMode heuristic', function () {
    $onWithStatic = FilamentChromePlugin::make()
        ->sideNavMode(SideNavMode::Static)
        ->treeline(true);

    $offWithAccordion = FilamentChromePlugin::make()
        ->sideNavMode(SideNavMode::Accordion)
        ->treeline(false);

    expect($onWithStatic->hasTreeline())->toBeTrue()
        ->and($offWithAccordion->hasTreeline())->toBeFalse();
});

it('lets theme defaultTreeline win over SideNavMode heuristic', function () {
    $theme = new class extends SoftFloatingTheme
    {
        public function defaultTreeline(): ?bool
        {
            return false;
        }
    };

    $plugin = FilamentChromePlugin::make()
        ->theme($theme)
        ->sideNavMode(SideNavMode::Accordion);

    expect($plugin->hasTreeline())->toBeFalse();

    $forced = FilamentChromePlugin::make()
        ->theme($theme)
        ->sideNavMode(SideNavMode::Accordion)
        ->treeline(true);

    expect($forced->hasTreeline())->toBeTrue();
});

it('inherits SoftFloating Accordion treeline default when theme leaves treeline null', function () {
    $plugin = FilamentChromePlugin::make()->theme(SoftFloatingTheme::make());

    expect($plugin->getSideNavMode())->toBe(SideNavMode::Accordion)
        ->and($plugin->hasTreeline())->toBeTrue()
        ->and(SoftFloatingTheme::make()->defaultTreeline())->toBeNull();
});
