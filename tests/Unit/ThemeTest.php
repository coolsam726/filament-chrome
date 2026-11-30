<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\DefaultTheme;
use Coolsam\FilamentChrome\Themes\HarborTheme;
use Coolsam\FilamentChrome\Themes\NeoBrutalistTheme;
use Coolsam\FilamentChrome\Themes\ObsidianTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;

it('ships default shamar harbor obsidian and neo-brutalist themes', function () {
    expect(DefaultTheme::make()->id())->toBe('default')
        ->and(DefaultTheme::make()->stylesheet())->toBe('chrome.css')
        ->and(DefaultTheme::make()->base())->toBe('both')
        ->and(DefaultTheme::make()->navigationItemActive())->toBe('fi-active')
        ->and(DefaultTheme::make()->navigationGroupActive())->toBe('fi-active')
        ->and(ShamarTheme::make()->id())->toBe('shamar')
        ->and(ShamarTheme::make()->base())->toBe('both')
        ->and(ShamarTheme::make()->googleFonts())->toBe(['Poppins', 'Outfit'])
        ->and(ShamarTheme::make()->navigationItemActive())->toContain('shamar-nav-active')
        ->and(HarborTheme::make()->id())->toBe('harbor')
        ->and(HarborTheme::make()->base())->toBe('both')
        ->and(HarborTheme::make()->sidebar())->toBe('harbor-sidebar')
        ->and(HarborTheme::make()->navigationItemActive())->toBe('')
        ->and(ObsidianTheme::make()->id())->toBe('obsidian')
        ->and(ObsidianTheme::make()->base())->toBe('dark')
        ->and(ObsidianTheme::make()->stylesheet())->toBe('obsidian.css')
        ->and(ObsidianTheme::make()->googleFonts())->toBe(['Inter'])
        ->and(ObsidianTheme::make()->fontFamily())->toBe('Inter, system-ui, sans-serif')
        ->and(ObsidianTheme::make()->navigationItemActive())->toBe('')
        ->and(NeoBrutalistTheme::make()->id())->toBe('neo-brutalist')
        ->and(NeoBrutalistTheme::make()->base())->toBe('light')
        ->and(NeoBrutalistTheme::make()->stylesheet())->toBe('neo-brutalist.css')
        ->and(NeoBrutalistTheme::make()->googleFonts())->toBe(['Inter'])
        ->and(NeoBrutalistTheme::make()->fontFamily())->toContain('Inter')
        ->and(NeoBrutalistTheme::make()->tokens()['topbarHeight'])->toBe('4rem')
        ->and(NeoBrutalistTheme::make()->defaultNavigationType())->toBe(NavigationType::Side)
        ->and(NeoBrutalistTheme::make()->defaultSideNavMode())->toBe(SideNavMode::Accordion)
        ->and(DefaultTheme::make()->defaultNavigationType())->toBeNull()
        ->and(DefaultTheme::make()->defaultSideNavMode())->toBeNull()
        ->and(ShamarTheme::make()->defaultNavigationType())->toBeNull()
        ->and(HarborTheme::make()->defaultNavigationType())->toBeNull()
        ->and(ObsidianTheme::make()->defaultNavigationType())->toBeNull();
});

it('exposes shamar brand tokens', function () {
    $tokens = ShamarTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#F1511B')
        ->and($tokens['accent'])->toBe('#286291');
});

it('exposes obsidian brand tokens', function () {
    $tokens = ObsidianTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#6366F1')
        ->and($tokens['accent'])->toBe('#6366F1')
        ->and($tokens['surface'])->toBe('#111115')
        ->and($tokens['bodyBackground'])->toBe('#0A0A0C')
        ->and($tokens['sidebarWidth'])->toBe('240px')
        ->and($tokens['radius'])->toBe('8px');
});

it('exposes neo-brutalist brand tokens', function () {
    $tokens = NeoBrutalistTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#5B5BF0')
        ->and($tokens['accent'])->toBe('#5B5BF0')
        ->and($tokens['surface'])->toBe('#FFFFFF')
        ->and($tokens['bodyBackground'])->toBe('#EEF0F7')
        ->and($tokens['heading'])->toBe('#1E2340')
        ->and($tokens['radius'])->toBe('16px')
        ->and($tokens['darkPrimary'])->toBe('#8B5CF6')
        ->and($tokens['darkSurface'])->toBe('#101418');
});
