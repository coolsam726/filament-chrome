<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Livewire\ChromeThemeSwitcher;
use Coolsam\FilamentChrome\Support\ThemePreferenceStore;
use Coolsam\FilamentChrome\Themes\MidnightGlassTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Coolsam\FilamentChrome\Themes\SoftNeumorphicTheme;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Facades\FilamentAsset;
use Filament\View\PanelsRenderHook;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Cookie;
use Livewire\Livewire;

/**
 * @return array<string, array<int, array{hook: Closure}>>
 */
function themeSwitcherPanelHooks(Panel $panel): array
{
    return (fn (): array => $this->renderHooks)->call($panel);
}

function themeSwitcherPanel(?FilamentChromePlugin $plugin = null): Panel
{
    $plugin ??= FilamentChromePlugin::make()->themeSwitcher([SoftFloatingTheme::class, MidnightGlassTheme::class]);

    $panel = Panel::make()->id('switcher')->path('switcher')->plugin($plugin);

    Filament::registerPanel($panel);
    Filament::setCurrentPanel($panel);

    return $panel;
}

function actingAsThemeSwitcherUser(): void
{
    $user = new User;
    $user->forceFill(['id' => 1]);

    test()->actingAs($user);
}

beforeEach(function () {
    app('session.store')->start();
});

it('registers no theme switcher hooks when disabled', function () {
    $hooks = themeSwitcherPanelHooks(themeSwitcherPanel(FilamentChromePlugin::make()));

    expect($hooks)->not->toHaveKey(PanelsRenderHook::GLOBAL_SEARCH_AFTER)
        ->and($hooks)->not->toHaveKey(PanelsRenderHook::BODY_END);
});

it('renders the trigger at GLOBAL_SEARCH_AFTER and the aside at BODY_END for signed-in users', function () {
    $hooks = themeSwitcherPanelHooks(themeSwitcherPanel());
    $trigger = $hooks[PanelsRenderHook::GLOBAL_SEARCH_AFTER][0]['hook'];
    $aside = $hooks[PanelsRenderHook::BODY_END][0]['hook'];

    expect($trigger())->toBe('')
        ->and($aside())->toBe('');

    actingAsThemeSwitcherUser();

    expect($trigger())->toContain('fi-chrome-theme-switcher-trigger')
        ->and($trigger())->toContain(ChromeThemeSwitcher::OPEN_EVENT)
        ->and($aside())->toContain('wire:id')
        ->and($aside())->toContain('fi-chrome-theme-switcher');
});

it('moves the trigger to a custom render hook', function () {
    $hooks = themeSwitcherPanelHooks(themeSwitcherPanel(
        FilamentChromePlugin::make()
            ->themeSwitcher([SoftFloatingTheme::class])
            ->themeSwitcherRenderHook(PanelsRenderHook::USER_MENU_BEFORE),
    ));

    expect($hooks)->toHaveKey(PanelsRenderHook::USER_MENU_BEFORE)
        ->and($hooks)->not->toHaveKey(PanelsRenderHook::GLOBAL_SEARCH_AFTER);
});

it('registers stylesheets for every switcher theme on boot', function () {
    $custom = new class extends SoftNeumorphicTheme
    {
        public function id(): string
        {
            return 'custom-neumorphic';
        }
    };

    $panel = themeSwitcherPanel(FilamentChromePlugin::make()->themeSwitcher([SoftFloatingTheme::class, $custom]));
    $panel->getPlugin(FilamentChromePlugin::ID)->boot($panel);

    $ids = collect(FilamentAsset::getStyles([FilamentChromePlugin::ASSET_PACKAGE]))->map->getId();

    expect($ids)->toContain('filament-chrome-soft-floating')
        ->and($ids)->toContain('filament-chrome-custom-neumorphic');
});

it('saves the chosen theme, colors and navigation overrides to the session and a cookie', function () {
    themeSwitcherPanel();

    Livewire::test(ChromeThemeSwitcher::class)
        ->callAction('themeSwitcher', data: [
            'theme' => 'midnight-glass',
            'primary' => '#F1511B',
            'accent' => null,
            'darkPrimary' => '#C9A57B',
            'darkAccent' => null,
            'navigationType' => NavigationType::Top->value,
            'sideNavMode' => SideNavMode::Static->value,
            'treeline' => '1',
        ])
        ->assertHasNoErrors();

    expect(session(ThemePreferenceStore::sessionKey('switcher')))->toBe([
        'theme' => 'midnight-glass',
        'primary' => '#f1511b',
        'darkPrimary' => '#c9a57b',
        'accent' => null,
        'darkAccent' => null,
        'navigationType' => 'top',
        'sideNavMode' => 'static',
        'treeline' => true,
    ])
        ->and(Cookie::hasQueued(ThemePreferenceStore::cookieName('switcher')))->toBeTrue()
        ->and(Filament::getCurrentPanel()->getPlugin(FilamentChromePlugin::ID)->getTheme()->id())->toBe('midnight-glass')
        ->and(Filament::getCurrentPanel()->getPlugin(FilamentChromePlugin::ID)->getNavigationType())->toBe(NavigationType::Top)
        ->and(Filament::getCurrentPanel()->getPlugin(FilamentChromePlugin::ID)->getSideNavMode())->toBe(SideNavMode::Static)
        ->and(Filament::getCurrentPanel()->getPlugin(FilamentChromePlugin::ID)->hasTreeline())->toBeTrue();
});

it('applies the mounted form when the aside is closed without Apply', function () {
    themeSwitcherPanel();

    Livewire::test(ChromeThemeSwitcher::class)
        ->mountAction('themeSwitcher')
        ->fillForm([
            'theme' => 'midnight-glass',
            'primary' => '#112233',
            'accent' => null,
            'darkPrimary' => null,
            'darkAccent' => null,
            'navigationType' => NavigationType::AppInverse->value,
            'sideNavMode' => SideNavMode::Accordion->value,
            'treeline' => '0',
        ])
        ->unmountAction()
        ->assertHasNoErrors();

    expect(session(ThemePreferenceStore::sessionKey('switcher')))->toMatchArray([
        'theme' => 'midnight-glass',
        'primary' => '#112233',
        'navigationType' => 'inverse',
        'sideNavMode' => 'accordion',
        'treeline' => false,
    ])
        ->and(Cookie::hasQueued(ThemePreferenceStore::cookieName('switcher')))->toBeTrue()
        ->and(Filament::getCurrentPanel()->getPlugin(FilamentChromePlugin::ID)->getTheme()->id())->toBe('midnight-glass')
        ->and(Filament::getCurrentPanel()->getPlugin(FilamentChromePlugin::ID)->getNavigationType())->toBe(NavigationType::AppInverse)
        ->and(Filament::getCurrentPanel()->getPlugin(FilamentChromePlugin::ID)->hasTreeline())->toBeFalse();
});

it('opens the aside when the trigger event is dispatched', function () {
    themeSwitcherPanel();

    Livewire::test(ChromeThemeSwitcher::class)
        ->dispatch(ChromeThemeSwitcher::OPEN_EVENT)
        ->assertActionMounted('themeSwitcher');
});

it('rejects themes the switcher does not offer', function () {
    themeSwitcherPanel();

    Livewire::test(ChromeThemeSwitcher::class)
        ->mountAction('themeSwitcher')
        ->fillForm(['theme' => 'shamar'])
        ->callMountedAction()
        ->assertHasActionErrors(['theme']);

    expect(session()->has(ThemePreferenceStore::sessionKey('switcher')))->toBeFalse();
});

it('resets stored preferences', function () {
    themeSwitcherPanel();
    session()->put(ThemePreferenceStore::sessionKey('switcher'), ['theme' => 'midnight-glass']);

    Livewire::test(ChromeThemeSwitcher::class)->call('resetPreferences');

    expect(session()->has(ThemePreferenceStore::sessionKey('switcher')))->toBeFalse()
        ->and(Filament::getCurrentPanel()->getPlugin(FilamentChromePlugin::ID)->getTheme()->id())->toBe('soft-floating');
});
