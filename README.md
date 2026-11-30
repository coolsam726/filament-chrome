# Filament Chrome

**Make Filament’s chrome yours.**

Themes own the look; navigation modes own the layout.

Filament Chrome lets you customize Filament’s panel chrome — themes control nearly every visual detail of the shell (sidebar, topbar, brand, content, auth, fonts, surfaces, and more), while navigation modes add **APP** and **APP_INVERSE** alongside Filament’s side and top layouts.

## Requirements

- PHP **8.2–8.5** (Laravel 13 needs PHP 8.3+)
- Filament **v4** or **v5**
- Laravel **11** / **12** / **13** (via Filament)

## Installation

```bash
composer require coolsam/filament-chrome
```

Register the plugin on a panel:

```php
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(
            FilamentChromePlugin::make()
                ->navigationType(NavigationType::App)
                ->sideNavMode(SideNavMode::Accordion)
                ->theme(ShamarTheme::make())
                ->primary('#F1511B')
                ->darkPrimary('#C9A57B') // optional .dark override only
                ->accent('#286291')
                ->darkAccent('#8FCBD6')  // optional; omit → Filament default dark logic
        );
}
```

## Navigation modes

| Mode | Level 1 | Levels 2–3 |
|------|---------|------------|
| `NavigationType::Side` | Sidebar | Sidebar |
| `NavigationType::Top` | Top bar | Top bar (desktop sidebar offcanvas) |
| `NavigationType::App` | Sidebar | Top bar (active L1 children) |
| `NavigationType::AppInverse` | Top bar | Sidebar (active L1 children; offcanvas when none) |

### `SideNavMode`

Applies to **SIDE** desktop sidebars (multi-level trees). APP / APP_INVERSE ignore this on desktop — inverse secondary is always a flat list:

- `Accordion` (default) — exclusive open groups
- `Static` — groups stay expanded

```php
->sideNavMode(SideNavMode::Static)
// or
->navigationAccordion(false)
```

Mobile always uses an accordion drawer regardless.

Filament’s native depth remains **3 levels** (group → item → child). Use clusters / page sub-navigation for deeper IA.

### Treeline

Nested-nav rail/tick connectors are optional. Resolution order:

1. Explicit `->treeline(true|false)` on the plugin
2. Theme `defaultTreeline()` when non-null
3. Resolved `SideNavMode` heuristic: **Accordion → on**, **Static → off**

| Setting | Treeline |
|---------|----------|
| `SideNavMode::Accordion` (default) | shown |
| `SideNavMode::Static` | hidden |
| `->treeline(true)` / `->treeline(false)` | forced on/off (wins) |

```php
->sideNavMode(SideNavMode::Static) // treeline off by default
->treeline(true)                   // force connectors back on
```

TOP dropdown / More nested trees follow the same resolved flag (gated via `data-fi-chrome-treeline` / `.fi-chrome-nav--treeline`).

## Themes

Ship with ten presets; author your own by implementing `ChromeTheme`:

| Theme | `base()` | Role |
|-------|----------|------|
| `DefaultTheme` | `both` | Stock Filament + chrome nav plumbing |
| `ShamarTheme` | `both` | Flat primary-tinted chrome, Poppins/Outfit, accent treeline |
| `HarborTheme` | `both` | Sample alternate full chrome |
| `ObsidianTheme` | `dark` | Linear / Obsidian (JSON=dark) + invented light twin |
| `SoftFloatingTheme` | `light` | Soft Floating / Soft UI (periwinkle light mock + Soft Floating dark panel) |
| `SoftNeumorphicTheme` | `both` | Soft Neumorphic float shell (dual/inset shadows; blue mock light + dark) |
| `MidnightGlassTheme` | `both` | Midnight Glass docked shell (violet mock light + dark; hairline / glass) |
| `NeoBrutalistTheme` | `both` | Neo Brutalist docked shell (yellow rail + hard borders/shadows; pink mock) |
| `NavySidebarTheme` | `both` | Navy sidebar + light workspace (blue mock light + dark twin; continuous navy rail) |
| `WarmForestEditorialTheme` | `both` | Warm Forest Editorial docked shell (forest rail + cream workspace; serif) |

### Light / dark `base` (JSON → theme)

JSON theme specs should set `"base": "dark" | "light"`. That is the Filament mode the
provided canvas/surface/border/text tokens describe — **not** permission to paint those
colors in the other mode.

1. Map JSON `base` to `ChromeTheme::base()` (`'dark'`, `'light'`, or `'both'`).
2. Scope those tokens with Filament’s `html.dark` / `html:not(.dark)` selectors.
3. Invent a coherent twin for the opposite mode (don’t leave unthemed chrome).
4. Dual flat shells (Shamar/Harbor) use `base(): 'both'` and style both modes on purpose.
5. Plugin `->primary()` / `->accent()` still win over theme fallbacks.

```php
use Coolsam\FilamentChrome\Themes\MidnightGlassTheme;
use Coolsam\FilamentChrome\Themes\NavySidebarTheme;
use Coolsam\FilamentChrome\Themes\NeoBrutalistTheme;
use Coolsam\FilamentChrome\Themes\ObsidianTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Coolsam\FilamentChrome\Themes\SoftNeumorphicTheme;
use Coolsam\FilamentChrome\Themes\WarmForestEditorialTheme;

->theme(ObsidianTheme::make())         // dark JSON + light twin
// or
->theme(SoftFloatingTheme::make())     // soft floating light mock + Soft Floating dark
// or
->theme(SoftNeumorphicTheme::make())   // Soft Neumorphic (float + dual/inset shadows)
// or
->theme(MidnightGlassTheme::make())    // Midnight Glass light + dark (docked hairline skin)
// or
->theme(NeoBrutalistTheme::make())     // Neo Brutalist (yellow rail + hard shadows)
// or
->theme(NavySidebarTheme::make())      // Navy sidebar + light workspace (light + dark)
// or
->theme(WarmForestEditorialTheme::make()) // Warm Forest Editorial (forest rail + cream)
```

```php
use Coolsam\FilamentChrome\Themes\ChromeTheme;
use Coolsam\FilamentChrome\Themes\Concerns\HasChromeThemeHooks;

class MidnightTheme implements ChromeTheme
{
    use HasChromeThemeHooks;

    public static function make(): static
    {
        return new static;
    }

    public function id(): string
    {
        return 'midnight';
    }

    public function base(): string
    {
        return 'dark'; // JSON base: dark → tokens under html.dark; invent light twin in CSS
    }

    public function extraCss(): string
    {
        return <<<'CSS'
html.dark body.fi-chrome-theme-midnight .fi-sidebar { background: #0b1220; }
html:not(.dark) body.fi-chrome-theme-midnight .fi-sidebar { background: #f4f6fb; }
CSS;
    }
}
```

Theme hooks cover sidebar, topbar, brand, navigation (item/group + active), content, sidebar foot, auth, auth card, fonts, stylesheet, `base()`, tokens, and optional layout defaults (`defaultNavigationType()` / `defaultSideNavMode()` / `defaultTreeline()`).

### Theme layout defaults

Themes may prefer a navigation type / side-nav mode / treeline. Resolution order:

1. Explicit `->navigationType()` / `->sideNavMode()` / `->navigationAccordion()` / `->treeline()` on the plugin
2. Theme `defaultNavigationType()` / `defaultSideNavMode()` / `defaultTreeline()` when non-null
3. Package defaults: `NavigationType::App` + `SideNavMode::Accordion` (+ Accordion treeline heuristic)

| Theme | `defaultNavigationType()` | `defaultSideNavMode()` | `defaultTreeline()` |
|-------|---------------------------|------------------------|---------------------|
| `SoftFloatingTheme` | `Side` | `Accordion` | `null` (→ Accordion on) |
| `SoftNeumorphicTheme` | `Side` | `Accordion` | `null` (→ Accordion on) |
| `MidnightGlassTheme` | `Side` | `Accordion` | `null` (→ Accordion on) |
| `NeoBrutalistTheme` | `Side` | `Accordion` | `null` (→ Accordion on) |
| `NavySidebarTheme` | `Side` | `Accordion` | `null` (→ Accordion on) |
| `WarmForestEditorialTheme` | `Side` | `Accordion` | `null` (→ Accordion on) |
| `DefaultTheme` | `Side` | `Static` | `null` (→ Static off) |
| `ShamarTheme` | `AppInverse` | `null` | `null` |
| `HarborTheme`, `ObsidianTheme` | `null` | `null` | `null` |

```php
// Uses SoftFloating Side + Accordion without calling ->navigationType()
FilamentChromePlugin::make()->theme(SoftFloatingTheme::make());

// Explicit plugin config always wins
FilamentChromePlugin::make()
    ->theme(SoftFloatingTheme::make())
    ->navigationType(NavigationType::Top);
```

## Branding colors

- `primary()` / `accent()` — brand colors (wired through Filament’s color path where applicable)
- `darkPrimary()` / `darkAccent()` / `darkGray()` — **only if set**, inject `.dark` CSS overrides
- If dark colors are omitted, **Filament’s default dark logic** applies (no shade derivation)

## How chrome replaces Filament’s shell

On register, the plugin swaps:

- `sidebarLivewireComponent(ChromeSidebar::class)`
- `topbarLivewireComponent(ChromeTopbar::class)`

`NavigationBridge` converts Filament `NavigationGroup` / `NavigationItem` trees into chrome `MenuItem`s, then `MenuLayout` splits them for the active mode. Assets: base `chrome.css` + theme CSS + `chrome-nav.js` (exclusive accordion, More overflow, offcanvas sync).

## Local demo

See sibling app [`filament-chrome-demo`](../filament-chrome-demo) (Composer path repo + smoke tests).

## License

MIT © Sam Maosa
