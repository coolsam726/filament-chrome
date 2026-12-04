# Filament Chrome

![Filament Chrome: several Filament panels shown in different themes and navigation modes](docs/images/thumbnail.png)

Customize Filament’s panel chrome: themes own the look; navigation modes own the layout.

[![Packagist Version](https://img.shields.io/packagist/v/coolsam/filament-chrome?style=for-the-badge&logo=packagist&logoColor=white&labelColor=1e2340&color=5b5bf0)](https://packagist.org/packages/coolsam/filament-chrome)
[![Packagist Downloads](https://img.shields.io/packagist/dt/coolsam/filament-chrome?style=for-the-badge&logo=packagist&logoColor=white&labelColor=1e2340&color=4545d8)](https://packagist.org/packages/coolsam/filament-chrome)
[![Tests](https://img.shields.io/github/actions/workflow/status/coolsam726/filament-chrome/run-tests.yml?branch=main&label=tests&style=for-the-badge&logo=github&logoColor=white&labelColor=1e2340)](https://github.com/coolsam726/filament-chrome/actions/workflows/run-tests.yml)
[![License: MIT](https://img.shields.io/github/license/coolsam726/filament-chrome?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=1e2340&color=5b5bf0)](LICENSE.md)
[![Plumb score](https://img.shields.io/endpoint?url=https%3A%2F%2Fraw.githubusercontent.com%2Fcoolsam726%2Ffilament-chrome%2Fbadges%2Fplumb.json&style=for-the-badge&cacheSeconds=300)](https://plumbphp.dev/packages/coolsam/filament-chrome)

## Documentation

Full docs: [filament.savannabits.com/filament-chrome](https://filament.savannabits.com/filament-chrome)

## Screenshots

![Soft Floating · App · product View](docs/images/hero.png)

_Soft Floating · App navigation — product View_

Theme gallery, light/dark split, navigation crops, and theme-switcher screenshots live in the
[documentation](https://filament.savannabits.com/filament-chrome)
([Themes](https://filament.savannabits.com/filament-chrome/themes/),
[Theme switcher](https://filament.savannabits.com/filament-chrome/theme-switcher/),
[Navigation](https://filament.savannabits.com/filament-chrome/navigation/)).

## Installation and use

```bash
composer require coolsam/filament-chrome
php artisan filament-chrome:install
```

The install command publishes the translation files to `lang/vendor/filament-chrome` and runs `php artisan filament:assets` so the compiled CSS and JS are installed. Existing translation files are kept; add `--force` to overwrite them, or `--without-translations` to skip them.

Prefer to do it by hand? These two steps are equivalent:

```bash
php artisan vendor:publish --tag=filament-chrome-translations # optional
php artisan filament:assets
```

Register the plugin on your panel:

```php
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Themes\HarborTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;

$panel->plugin(
    FilamentChromePlugin::make()
        ->theme(SoftFloatingTheme::make())
        ->themeSwitcher([
            SoftFloatingTheme::class,
            HarborTheme::class,
        ])
        ->sideNavMode(SideNavMode::Accordion)
        ->navigationTypeApp()
        ->primary('#5B5BF0')
        ->accent('#4545D8')
        ->treeline()
);
```

More themes, navigation modes, and options: [documentation](https://filament.savannabits.com/filament-chrome).

## Translations

The plugin follows your app's locale, the same way Filament does. It ships with English, Arabic, German, Spanish, French, Brazilian Portuguese, Swahili and Simplified Chinese. Labels it shares with Filament, such as the sidebar's expand and collapse buttons, come from Filament's own translations.

`php artisan filament-chrome:install` publishes these files for you. To change a string or add a language later, or if you skipped them with `--without-translations`, publish the files and edit them in `lang/vendor/filament-chrome/{locale}`:

```bash
php artisan vendor:publish --tag=filament-chrome-translations
```

| File | Covers |
| --- | --- |
| `theme-switcher.php` | The theme switcher trigger and panel |
| `navigation.php` | Navigation landmarks, the app rail, and the top navigation's **More** menu |
| `themes.php` | Names of the bundled themes, keyed by theme id. Missing names fall back to English |

To label themes yourself, pass a closure so the label is translated for each request rather than once when the panel is configured:

```php
->themeSwitcher([
    SoftFloatingTheme::class => fn (): string => __('app.themes.soft'),
    HarborTheme::class,
])
```

Corrections and new languages are welcome as pull requests to `resources/lang`.

## License

MIT. See [LICENSE.md](LICENSE.md).
