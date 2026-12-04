# Filament Chrome

![Filament Chrome: several Filament panels shown in different themes and navigation modes](docs/images/thumbnail.png)

Customize Filament’s panel chrome: themes own the look; navigation modes own the layout.

[![Packagist Version](https://img.shields.io/packagist/v/coolsam/filament-chrome?style=for-the-badge&logo=packagist&logoColor=white&labelColor=1e2340&color=5b5bf0)](https://packagist.org/packages/coolsam/filament-chrome)
[![Packagist Downloads](https://img.shields.io/packagist/dt/coolsam/filament-chrome?style=for-the-badge&logo=packagist&logoColor=white&labelColor=1e2340&color=4545d8)](https://packagist.org/packages/coolsam/filament-chrome)
[![Tests](https://img.shields.io/github/actions/workflow/status/coolsam726/filament-chrome/run-tests.yml?branch=main&label=tests&style=for-the-badge&logo=github&logoColor=white&labelColor=1e2340)](https://github.com/coolsam726/filament-chrome/actions/workflows/run-tests.yml)
[![License: MIT](https://img.shields.io/github/license/coolsam726/filament-chrome?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=1e2340&color=5b5bf0)](LICENSE.md)
[![Plumb score](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fplumbphp.dev%2Fbadges%2Fcoolsam%2Ffilament-chrome%2Fcomposite.svg&query=substring-after%28%2F%2F%2A%5Blocal-name%28%29%3D%27title%27%5D%2C+%27%3A+%27%29&label=plumb&style=for-the-badge&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyMCAyMCI%2BPGxpbmUgeDE9IjEwIiB5MT0iMC43NSIgeDI9IjEwIiB5Mj0iNC40IiBzdHJva2U9IiNmZmYiIHN0cm9rZS13aWR0aD0iMS4zIiBzdHJva2UtbGluZWNhcD0icm91bmQiLz48Y2lyY2xlIGN4PSIxMCIgY3k9IjUuOSIgcj0iMS40IiBmaWxsPSJub25lIiBzdHJva2U9IiNmZmYiIHN0cm9rZS13aWR0aD0iMS4zIi8%2BPHBvbHlnb24gcG9pbnRzPSI4LjYsNy41IDExLjQsNy41IDEzLjYsMTAuMjUgMTAsMTkuMjUgNi40LDEwLjI1IiBmaWxsPSIjZmZmIi8%2BPC9zdmc%2B&labelColor=1e2340&color=4545d8&cacheSeconds=86400)](https://plumbphp.dev/packages/coolsam/filament-chrome)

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

## License

MIT. See [LICENSE.md](LICENSE.md).
