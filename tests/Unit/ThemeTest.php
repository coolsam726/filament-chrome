<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\DefaultTheme;
use Coolsam\FilamentChrome\Themes\HarborTheme;
use Coolsam\FilamentChrome\Themes\MidnightGlassTheme;
use Coolsam\FilamentChrome\Themes\NavySidebarTheme;
use Coolsam\FilamentChrome\Themes\NeoBrutalistTheme;
use Coolsam\FilamentChrome\Themes\ObsidianTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Coolsam\FilamentChrome\Themes\SoftNeumorphicTheme;
use Coolsam\FilamentChrome\Themes\WarmForestEditorialTheme;

it('ships default shamar harbor obsidian soft-floating midnight-glass neo-brutalist soft-neumorphic navy-sidebar and warm-forest-editorial themes', function () {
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
        ->and(SoftFloatingTheme::make()->id())->toBe('soft-floating')
        ->and(SoftFloatingTheme::make()->base())->toBe('light')
        ->and(SoftFloatingTheme::make()->stylesheet())->toBe('soft-floating.css')
        ->and(SoftFloatingTheme::make()->googleFonts())->toBe(['Inter'])
        ->and(SoftFloatingTheme::make()->fontFamily())->toContain('Inter')
        ->and(SoftFloatingTheme::make()->tokens()['topbarHeight'])->toBe('4rem')
        ->and(SoftFloatingTheme::make()->defaultNavigationType())->toBe(NavigationType::Side)
        ->and(SoftFloatingTheme::make()->defaultSideNavMode())->toBe(SideNavMode::Accordion)
        ->and(SoftFloatingTheme::make()->defaultTreeline())->toBeNull()
        ->and(MidnightGlassTheme::make()->id())->toBe('midnight-glass')
        ->and(MidnightGlassTheme::make()->base())->toBe('both')
        ->and(MidnightGlassTheme::make()->stylesheet())->toBe('midnight-glass.css')
        ->and(MidnightGlassTheme::make()->googleFonts())->toBe(['Inter'])
        ->and(MidnightGlassTheme::make()->fontFamily())->toContain('Inter')
        ->and(MidnightGlassTheme::make()->tokens()['topbarHeight'])->toBe('4rem')
        ->and(MidnightGlassTheme::make()->defaultNavigationType())->toBe(NavigationType::Side)
        ->and(MidnightGlassTheme::make()->defaultSideNavMode())->toBe(SideNavMode::Accordion)
        ->and(MidnightGlassTheme::make()->defaultTreeline())->toBeNull()
        ->and(NeoBrutalistTheme::make()->id())->toBe('neo-brutalist')
        ->and(NeoBrutalistTheme::make()->base())->toBe('both')
        ->and(NeoBrutalistTheme::make()->stylesheet())->toBe('neo-brutalist.css')
        ->and(NeoBrutalistTheme::make()->googleFonts())->toBe(['Space Grotesk'])
        ->and(NeoBrutalistTheme::make()->fontFamily())->toContain('Space Grotesk')
        ->and(NeoBrutalistTheme::make()->tokens()['topbarHeight'])->toBe('4rem')
        ->and(NeoBrutalistTheme::make()->defaultNavigationType())->toBe(NavigationType::Side)
        ->and(NeoBrutalistTheme::make()->defaultSideNavMode())->toBe(SideNavMode::Accordion)
        ->and(NeoBrutalistTheme::make()->defaultTreeline())->toBeNull()
        ->and(SoftNeumorphicTheme::make()->id())->toBe('soft-neumorphic')
        ->and(SoftNeumorphicTheme::make()->base())->toBe('both')
        ->and(SoftNeumorphicTheme::make()->stylesheet())->toBe('soft-neumorphic.css')
        ->and(SoftNeumorphicTheme::make()->googleFonts())->toBe(['Inter'])
        ->and(SoftNeumorphicTheme::make()->fontFamily())->toContain('Inter')
        ->and(SoftNeumorphicTheme::make()->tokens()['topbarHeight'])->toBe('4rem')
        ->and(SoftNeumorphicTheme::make()->defaultNavigationType())->toBe(NavigationType::Side)
        ->and(SoftNeumorphicTheme::make()->defaultSideNavMode())->toBe(SideNavMode::Accordion)
        ->and(SoftNeumorphicTheme::make()->defaultTreeline())->toBeNull()
        ->and(NavySidebarTheme::make()->id())->toBe('navy-sidebar')
        ->and(NavySidebarTheme::make()->base())->toBe('both')
        ->and(NavySidebarTheme::make()->stylesheet())->toBe('navy-sidebar.css')
        ->and(NavySidebarTheme::make()->googleFonts())->toBe(['Inter'])
        ->and(NavySidebarTheme::make()->fontFamily())->toContain('Inter')
        ->and(NavySidebarTheme::make()->tokens()['topbarHeight'])->toBe('4rem')
        ->and(NavySidebarTheme::make()->defaultNavigationType())->toBe(NavigationType::Side)
        ->and(NavySidebarTheme::make()->defaultSideNavMode())->toBe(SideNavMode::Accordion)
        ->and(NavySidebarTheme::make()->defaultTreeline())->toBeNull()
        ->and(WarmForestEditorialTheme::make()->id())->toBe('warm-forest-editorial')
        ->and(WarmForestEditorialTheme::make()->base())->toBe('both')
        ->and(WarmForestEditorialTheme::make()->stylesheet())->toBe('warm-forest-editorial.css')
        ->and(WarmForestEditorialTheme::make()->googleFonts())->toBe([])
        ->and(WarmForestEditorialTheme::make()->fontFamily())->toContain('Georgia')
        ->and(WarmForestEditorialTheme::make()->tokens()['topbarHeight'])->toBe('4rem')
        ->and(WarmForestEditorialTheme::make()->defaultNavigationType())->toBe(NavigationType::Side)
        ->and(WarmForestEditorialTheme::make()->defaultSideNavMode())->toBe(SideNavMode::Accordion)
        ->and(WarmForestEditorialTheme::make()->defaultTreeline())->toBeNull()
        ->and(DefaultTheme::make()->defaultNavigationType())->toBe(NavigationType::Side)
        ->and(DefaultTheme::make()->defaultSideNavMode())->toBe(SideNavMode::Static)
        ->and(DefaultTheme::make()->defaultTreeline())->toBeNull()
        ->and(ShamarTheme::make()->defaultNavigationType())->toBe(NavigationType::AppInverse)
        ->and(ShamarTheme::make()->defaultSideNavMode())->toBeNull()
        ->and(ShamarTheme::make()->defaultTreeline())->toBeNull()
        ->and(HarborTheme::make()->defaultNavigationType())->toBeNull()
        ->and(ObsidianTheme::make()->defaultNavigationType())->toBeNull();
});

it('exposes shamar brand tokens', function () {
    $tokens = ShamarTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#F1511B')
        ->and($tokens['accent'])->toBe('#286291');
});

it('exposes harbor brand tokens and branding-safe extraCss', function () {
    $tokens = HarborTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#0F6E6E')
        ->and($tokens['accent'])->toBe('#74453F')
        ->and(HarborTheme::make()->extraCss())->toContain('var(--primary-500,#0F6E6E)');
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

it('exposes soft-floating brand tokens', function () {
    $tokens = SoftFloatingTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#5B5BF0')
        ->and($tokens['accent'])->toBe('#5B5BF0')
        ->and($tokens['surface'])->toBe('#FFFFFF')
        ->and($tokens['bodyBackground'])->toBe('#EEF0F7')
        ->and($tokens['heading'])->toBe('#1E2340')
        ->and($tokens['radius'])->toBe('16px')
        ->and($tokens['darkPrimary'])->toBe('#9B9FFF')
        ->and($tokens['darkSurface'])->toBe('#24243A')
        ->and($tokens['darkHeading'])->toBe('#F5F5FF');
});

it('exposes midnight-glass brand tokens', function () {
    $tokens = MidnightGlassTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#7C3AED')
        ->and($tokens['accent'])->toBe('#7C3AED')
        ->and($tokens['surface'])->toBe('#FFFFFF')
        ->and($tokens['bodyBackground'])->toBe('#F6F7FB')
        ->and($tokens['heading'])->toBe('#14161F')
        ->and($tokens['radius'])->toBe('10px')
        ->and($tokens['darkPrimary'])->toBe('#8B5CF6')
        ->and($tokens['darkSurface'])->toBe('#0E1019')
        ->and($tokens['darkHeading'])->toBe('#FFFFFF');
});

it('exposes neo-brutalist brand tokens', function () {
    $tokens = NeoBrutalistTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#FF6B9D')
        ->and($tokens['accent'])->toBe('#FF6B9D')
        ->and($tokens['surface'])->toBe('#FFFFFF')
        ->and($tokens['bodyBackground'])->toBe('#FFF6DC')
        ->and($tokens['heading'])->toBe('#111111')
        ->and($tokens['radius'])->toBe('4px')
        ->and($tokens['darkPrimary'])->toBe('#FF6B9D')
        ->and($tokens['darkSurface'])->toBe('#23211A')
        ->and($tokens['darkHeading'])->toBe('#F4EFE0');
});

it('exposes soft-neumorphic brand tokens', function () {
    $tokens = SoftNeumorphicTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#4A6CF7')
        ->and($tokens['accent'])->toBe('#4A6CF7')
        ->and($tokens['surface'])->toBe('#E6EAF2')
        ->and($tokens['bodyBackground'])->toBe('#E6EAF2')
        ->and($tokens['heading'])->toBe('#3A4256')
        ->and($tokens['radius'])->toBe('18px')
        ->and($tokens['darkPrimary'])->toBe('#7C9BFF')
        ->and($tokens['darkSurface'])->toBe('#1E2230')
        ->and($tokens['darkHeading'])->toBe('#D8DEEF');
});

it('exposes navy-sidebar brand tokens', function () {
    $tokens = NavySidebarTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#2563EB')
        ->and($tokens['accent'])->toBe('#2563EB')
        ->and($tokens['surface'])->toBe('#FFFFFF')
        ->and($tokens['bodyBackground'])->toBe('#F4F6FA')
        ->and($tokens['heading'])->toBe('#0F172A')
        ->and($tokens['radius'])->toBe('8px')
        ->and($tokens['darkPrimary'])->toBe('#3B82F6')
        ->and($tokens['darkSurface'])->toBe('#0F172A')
        ->and($tokens['darkHeading'])->toBe('#F1F5F9');
});

it('exposes warm-forest-editorial brand tokens', function () {
    $tokens = WarmForestEditorialTheme::make()->tokens();

    expect($tokens['primary'])->toBe('#2F7D5B')
        ->and($tokens['accent'])->toBe('#2F7D5B')
        ->and($tokens['surface'])->toBe('#FFFCF5')
        ->and($tokens['bodyBackground'])->toBe('#F5EFE2')
        ->and($tokens['heading'])->toBe('#2B2A24')
        ->and($tokens['radius'])->toBe('14px')
        ->and($tokens['darkPrimary'])->toBe('#4FB287')
        ->and($tokens['darkSurface'])->toBe('#18231C')
        ->and($tokens['darkHeading'])->toBe('#ECE6D6');
});
