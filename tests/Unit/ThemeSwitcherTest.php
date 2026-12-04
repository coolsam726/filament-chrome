<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Support\ThemePreferences;
use Coolsam\FilamentChrome\Support\ThemePreferenceStore;
use Coolsam\FilamentChrome\Support\ThemeSwitcher;
use Coolsam\FilamentChrome\Themes\DefaultTheme;
use Coolsam\FilamentChrome\Themes\MidnightGlassTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Coolsam\FilamentChrome\Themes\SoftNeumorphicTheme;
use Filament\Panel;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\HtmlString;

function startThemeSwitcherSession(): Session
{
    $session = app('session')->driver('array');
    $session->start();
    request()->setLaravelSession($session);

    return $session;
}

/**
 * @param  array<int|string, mixed>  $themes
 */
function registeredSwitcherPlugin(array $themes, ?FilamentChromePlugin $plugin = null, string $panelId = 'switcher'): FilamentChromePlugin
{
    $plugin ??= FilamentChromePlugin::make();
    $plugin->themeSwitcher($themes)->register(Panel::make()->id($panelId)->path($panelId));

    return $plugin;
}

it('keeps the theme switcher off by default and when passed false', function () {
    $plugin = FilamentChromePlugin::make();

    expect($plugin->hasThemeSwitcher())->toBeFalse()
        ->and($plugin->getThemeSwitcher())->toBeNull();

    $plugin->themeSwitcher([SoftFloatingTheme::class])->themeSwitcher(false);

    expect($plugin->hasThemeSwitcher())->toBeFalse();
});

it('offers every bundled theme when called without arguments', function () {
    $switcher = FilamentChromePlugin::make()->themeSwitcher()->getThemeSwitcher();

    expect(array_keys($switcher->themes()))->toHaveCount(count(ThemeSwitcher::BUNDLED_THEMES))
        ->and($switcher->has('soft-neumorphic'))->toBeTrue();
});

it('derives title-case labels from theme ids for class lists', function () {
    $switcher = ThemeSwitcher::make([SoftFloatingTheme::class, MidnightGlassTheme::class]);

    expect($switcher->labels())->toBe([
        'soft-floating' => 'Soft Floating',
        'midnight-glass' => 'Midnight Glass',
    ])
        ->and(ThemeSwitcher::labelFromId('warm-forest_editorial'))->toBe('Warm Forest Editorial');
});

it('uses labels from a class-keyed map and accepts theme instances', function () {
    $htmlLabel = new HtmlString('<strong>Glass</strong>');

    $switcher = ThemeSwitcher::make([
        SoftFloatingTheme::class => 'Soft UI',
        MidnightGlassTheme::class => $htmlLabel,
        ShamarTheme::make(),
    ]);

    expect($switcher->label('soft-floating'))->toBe('Soft UI')
        ->and($switcher->label('midnight-glass'))->toBe($htmlLabel)
        ->and($switcher->label('shamar'))->toBe('Shamar');
});

it('resolves closure labels when read, in the current locale', function () {
    app('translator')->addLines(['*.Glass' => 'Verre'], 'fr');
    $switcher = ThemeSwitcher::make([MidnightGlassTheme::class => fn (): string => __('Glass')]);

    app()->setLocale('fr');

    expect($switcher->label('midnight-glass'))->toBe('Verre')
        ->and($switcher->labels())->toBe(['midnight-glass' => 'Verre']);
});

it('translates bundled theme names and title-cases themes without a translation', function () {
    app('translator')->addLines(['themes.soft-floating' => 'Flottant doux'], 'fr', 'filament-chrome');
    $custom = new class extends SoftNeumorphicTheme
    {
        public function id(): string
        {
            return 'custom-neumorphic';
        }
    };
    $switcher = ThemeSwitcher::make([SoftFloatingTheme::class, $custom]);

    expect($switcher->label('soft-floating'))->toBe('Soft Floating');

    app()->setLocale('fr');

    expect($switcher->label('soft-floating'))->toBe('Flottant doux')
        ->and($switcher->label('custom-neumorphic'))->toBe('Custom Neumorphic')
        ->and($switcher->label('missing'))->toBeNull();
});

it('rejects empty lists and non-theme classes', function (array $themes) {
    ThemeSwitcher::make($themes);
})->with([
    'empty' => [[]],
    'not a theme' => [[stdClass::class]],
    'non-string label' => [[SoftFloatingTheme::class => 42]],
])->throws(InvalidArgumentException::class);

it('defaults to the configured theme when the switcher offers it', function () {
    $configured = SoftNeumorphicTheme::make();
    $plugin = FilamentChromePlugin::make()
        ->theme($configured)
        ->themeSwitcher([SoftFloatingTheme::class, SoftNeumorphicTheme::class]);

    expect($plugin->getDefaultTheme())->toBe($configured)
        ->and($plugin->getTheme())->toBe($configured);
});

it('defaults to the first switcher theme when the configured theme is not offered', function () {
    $plugin = FilamentChromePlugin::make()
        ->theme(ShamarTheme::make())
        ->themeSwitcher([MidnightGlassTheme::class, SoftFloatingTheme::class]);

    expect($plugin->getDefaultTheme()->id())->toBe('midnight-glass')
        ->and($plugin->getConfiguredTheme()->id())->toBe('shamar')
        ->and($plugin->getTheme()->id())->toBe('midnight-glass');
});

it('activates the stored theme and its layout defaults', function () {
    $session = startThemeSwitcherSession();
    $plugin = registeredSwitcherPlugin([DefaultTheme::class, ShamarTheme::class]);

    expect($plugin->getTheme()->id())->toBe('default')
        ->and($plugin->getNavigationType())->toBe(NavigationType::Side);

    $session->put(ThemePreferenceStore::sessionKey('switcher'), ['theme' => 'shamar']);

    expect($plugin->getTheme()->id())->toBe('shamar')
        ->and($plugin->getNavigationType())->toBe(NavigationType::AppInverse);

    $plugin->navigationTypeTop();

    expect($plugin->getNavigationType())->toBe(NavigationType::Top);
});

it('ignores stored themes the switcher does not offer', function () {
    $session = startThemeSwitcherSession();
    $plugin = registeredSwitcherPlugin([SoftFloatingTheme::class]);

    $session->put(ThemePreferenceStore::sessionKey('switcher'), ['theme' => 'shamar']);

    expect($plugin->getTheme()->id())->toBe('soft-floating');

    $configuredButNotOffered = registeredSwitcherPlugin(
        [SoftFloatingTheme::class],
        FilamentChromePlugin::make()->theme(ShamarTheme::make()),
    );

    expect($configuredButNotOffered->getTheme()->id())->toBe('soft-floating');
});

it('restores preferences from the cookie when the session has none', function () {
    $session = startThemeSwitcherSession();
    $plugin = registeredSwitcherPlugin([SoftFloatingTheme::class, MidnightGlassTheme::class]);

    request()->cookies->set(
        ThemePreferenceStore::cookieName('switcher'),
        json_encode(['theme' => 'midnight-glass', 'primary' => '#F1511B']),
    );

    expect($plugin->getTheme()->id())->toBe('midnight-glass')
        ->and($plugin->getResolvedPrimary())->toBe('#f1511b')
        ->and($session->get(ThemePreferenceStore::sessionKey('switcher')))->toMatchArray(['theme' => 'midnight-glass']);
});

it('drops malformed stored colors', function () {
    $preferences = ThemePreferences::fromArray([
        'theme' => 'soft-floating',
        'primary' => 'red;}body{display:none',
        'darkAccent' => '#ABC',
    ]);

    expect($preferences->primary)->toBeNull()
        ->and($preferences->darkAccent)->toBe('#aabbcc')
        ->and(ThemePreferences::fromArray('nope')->isEmpty())->toBeTrue();
});

it('parses navigation type, side nav mode and treeline overrides from stored preferences', function () {
    $preferences = ThemePreferences::fromArray([
        'navigationType' => 'inverse',
        'sideNavMode' => 'static',
        'treeline' => '0',
    ]);

    expect($preferences->navigationType)->toBe(NavigationType::AppInverse)
        ->and($preferences->sideNavMode)->toBe(SideNavMode::Static)
        ->and($preferences->treeline)->toBeFalse()
        ->and($preferences->toArray())->toMatchArray([
            'navigationType' => 'inverse',
            'sideNavMode' => 'static',
            'treeline' => false,
        ])
        ->and(ThemePreferences::fromArray(['navigationType' => 'app_inverse'])->navigationType)->toBe(NavigationType::AppInverse)
        ->and(ThemePreferences::fromArray(['navigationType' => '', 'sideNavMode' => '', 'treeline' => ''])->navigationType)->toBeNull()
        ->and(ThemePreferences::fromArray(['navigationType' => 'nope', 'sideNavMode' => 'nope', 'treeline' => 'maybe'])->navigationType)->toBeNull()
        ->and(ThemePreferences::fromArray(['sideNavMode' => 'nope', 'treeline' => 'maybe'])->treeline)->toBeNull();
});

it('lets stored navigation type, side nav mode and treeline win over plugin and theme defaults', function () {
    $session = startThemeSwitcherSession();
    $plugin = registeredSwitcherPlugin(
        [DefaultTheme::class, SoftFloatingTheme::class],
        FilamentChromePlugin::make()
            ->navigationType(NavigationType::Top)
            ->sideNavMode(SideNavMode::Accordion)
            ->treeline(true),
    );

    expect($plugin->getNavigationType())->toBe(NavigationType::Top)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Accordion)
        ->and($plugin->hasTreeline())->toBeTrue();

    $themeDefaultsOnly = registeredSwitcherPlugin(
        [DefaultTheme::class],
        null,
        'theme-defaults',
    );

    expect($themeDefaultsOnly->getNavigationType())->toBe(NavigationType::Side)
        ->and($themeDefaultsOnly->getSideNavMode())->toBe(SideNavMode::Static)
        ->and($themeDefaultsOnly->hasTreeline())->toBeFalse();

    $session->put(ThemePreferenceStore::sessionKey('switcher'), [
        'navigationType' => 'app',
        'sideNavMode' => 'static',
        'treeline' => false,
    ]);

    expect($plugin->getNavigationType())->toBe(NavigationType::App)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Static)
        ->and($plugin->hasTreeline())->toBeFalse();

    $session->put(ThemePreferenceStore::sessionKey('switcher'), [
        'theme' => 'soft-floating',
        'navigationType' => 'top',
        'sideNavMode' => 'static',
        'treeline' => true,
    ]);

    expect($plugin->getTheme()->id())->toBe('soft-floating')
        ->and($plugin->getNavigationType())->toBe(NavigationType::Top)
        ->and($plugin->getSideNavMode())->toBe(SideNavMode::Static)
        ->and($plugin->hasTreeline())->toBeTrue();
});

it('lets stored colors win over plugin and theme branding', function () {
    $session = startThemeSwitcherSession();
    $plugin = registeredSwitcherPlugin(
        [SoftFloatingTheme::class],
        FilamentChromePlugin::make()->primary('#286291')->darkPrimary('#c9a57b'),
    );

    expect($plugin->getResolvedPrimary())->toBe('#286291')
        ->and($plugin->getResolvedAccent())->toBe('#5B5BF0');

    $session->put(ThemePreferenceStore::sessionKey('switcher'), [
        'primary' => '#F1511B',
        'accent' => '#00AA55',
        'darkPrimary' => '#112233',
        'darkAccent' => '#445566',
    ]);

    $css = $plugin->brandingCss();

    expect($plugin->getResolvedPrimary())->toBe('#f1511b')
        ->and($plugin->getResolvedAccent())->toBe('#00aa55')
        ->and($css)->toContain(":root {\n    --primary-50:")
        ->and($css)->toContain('--primary-500: #f1511b;')
        ->and($css)->toContain('--primary-500: #112233;')
        ->and($css)->toContain('--fi-chrome-accent: #445566;')
        ->and($css)->not->toContain('#c9a57b');
});

it('emits the active theme primary at render time when the user switches theme', function () {
    $session = startThemeSwitcherSession();
    $plugin = registeredSwitcherPlugin([SoftFloatingTheme::class, ShamarTheme::class]);

    $session->put(ThemePreferenceStore::sessionKey('switcher'), ['theme' => 'shamar']);

    $shamarPrimary = strtolower(ShamarTheme::make()->tokens()['primary']);

    expect($plugin->brandingCss())->toContain("--primary-500: {$shamarPrimary};");
});

it('keeps branding css unchanged without the theme switcher', function () {
    $plugin = FilamentChromePlugin::make()->primary('#F1511B')->darkPrimary('#C9A57B');

    expect($plugin->brandingCss())->toBe($plugin->brandingDarkCss())
        ->and($plugin->brandingCss())->not->toContain(':root');
});
