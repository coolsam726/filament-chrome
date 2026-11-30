<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Themes\DefaultTheme;
use Coolsam\FilamentChrome\Themes\HarborTheme;
use Coolsam\FilamentChrome\Themes\ObsidianTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;

it('ships default shamar harbor and obsidian themes', function () {
    expect(DefaultTheme::make()->id())->toBe('default')
        ->and(DefaultTheme::make()->stylesheet())->toBe('chrome.css')
        ->and(DefaultTheme::make()->navigationItemActive())->toBe('fi-active')
        ->and(DefaultTheme::make()->navigationGroupActive())->toBe('fi-active')
        ->and(ShamarTheme::make()->id())->toBe('shamar')
        ->and(ShamarTheme::make()->googleFonts())->toBe(['Poppins', 'Outfit'])
        ->and(ShamarTheme::make()->navigationItemActive())->toContain('shamar-nav-active')
        ->and(HarborTheme::make()->id())->toBe('harbor')
        ->and(HarborTheme::make()->sidebar())->toBe('harbor-sidebar')
        ->and(HarborTheme::make()->navigationItemActive())->toBe('')
        ->and(ObsidianTheme::make()->id())->toBe('obsidian')
        ->and(ObsidianTheme::make()->stylesheet())->toBe('obsidian.css')
        ->and(ObsidianTheme::make()->googleFonts())->toBe(['Inter'])
        ->and(ObsidianTheme::make()->fontFamily())->toBe('Inter, system-ui, sans-serif')
        ->and(ObsidianTheme::make()->navigationItemActive())->toBe('');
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
