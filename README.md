# Filament Chrome

**Make Filament’s chrome yours.**

Themes own the look; navigation modes own the layout.

Filament Chrome lets you customize Filament’s panel chrome — themes control nearly every visual detail of the shell (sidebar, topbar, brand, content, auth, fonts, surfaces, and more), while navigation modes add **APP** and **APP_INVERSE** alongside Filament’s side and top layouts.

> **Filament Chrome is a paid, premium Filament plugin.** A license is required to install
> and use it in production — [buy it on Privato](https://savannabits.privato.pub/portal/filament-chrome/checkout).
> See [Purchase](#purchase) and [License](#license).

## Purchase

Filament Chrome is sold through [Privato](https://privato.pub):
**[Buy Filament Chrome →](https://savannabits.privato.pub/portal/filament-chrome/checkout)**

| License | Production Projects | Updates |
|---------|---------------------|---------|
| **Single Project** | 1 | 1 year, keep every version released in that year forever |
| **Unlimited Projects** | Unlimited (yours or your clients’) | 1 year, keep every version released in that year forever |

Payment is handled by Stripe. After checkout Privato emails you a **license key**. Sign in to
the [customer portal](https://savannabits.privato.pub/portal) with your purchase email (Privato
sends a magic link, no password) to see your licenses, receipts and releases, copy the exact
install commands, or roll a new key if one leaks.

Licensing questions: [maosa.sam@gmail.com](mailto:maosa.sam@gmail.com).

## Requirements

- PHP **8.2–8.5** (Laravel 13 needs PHP 8.3+)
- Filament **v4** or **v5**
- Laravel **11** / **12** / **13** (via Filament)

## Installation

Filament Chrome is installed with Composer from the private Savannabits registry on Privato,
`https://savannabits.privato.pub/composer`. It is **not** published on public Packagist, and
the GitHub source is not an install source.

### 1. Add the private repository

```bash
composer config repositories.savannabits composer https://savannabits.privato.pub/composer
```

This adds the following to your app’s `composer.json`:

```json
{
    "repositories": {
        "savannabits": {
            "type": "composer",
            "url": "https://savannabits.privato.pub/composer"
        }
    }
}
```

### 2. Authenticate with your license key

Privato uses HTTP basic auth on the registry host: the **username** is the email address you
purchased with and the **password** is your **license key**.

```bash
composer config --auth http-basic.savannabits.privato.pub "you@example.com" "YOUR-LICENSE-KEY"
```

This writes an `auth.json` next to your `composer.json`. **Never commit `auth.json`** — add
it to `.gitignore`. Add `--global` to store the credentials in Composer’s home directory for
every project on the machine instead.

### 3. Require the package

```bash
composer require coolsam/filament-chrome
```

### CI and deployments

Provide the same credentials without committing them, using the `COMPOSER_AUTH`
environment variable (GitHub Actions secret, Laravel Cloud / Forge environment, etc.):

```bash
export COMPOSER_AUTH='{"http-basic":{"savannabits.privato.pub":{"username":"you@example.com","password":"YOUR-LICENSE-KEY"}}}'
composer install --no-dev --prefer-dist
```

On Laravel Forge you can instead add the credentials under the server’s **Composer Package
Authentication** settings (repository URL `savannabits.privato.pub`).

### Register the plugin

Add the plugin to a panel:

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

Each case has a fluent shorthand that sets the same state as passing the enum:

| Helper | Equivalent |
|--------|------------|
| `->navigationTypeSide()` | `->navigationType(NavigationType::Side)` |
| `->navigationTypeTop()` | `->navigationType(NavigationType::Top)` |
| `->navigationTypeApp()` | `->navigationType(NavigationType::App)` |
| `->navigationTypeAppInverse()` | `->navigationType(NavigationType::AppInverse)` |

Resolution order: theme switcher override (when enabled) → explicit `->navigationType()` → theme `defaultNavigationType()` → App.

### `SideNavMode`

Applies to **SIDE** desktop sidebars (multi-level trees). APP / APP_INVERSE ignore this on desktop — inverse secondary is always a flat list:

- `Accordion` (default) — exclusive open groups
- `Static` — groups stay expanded

Resolution order: theme switcher override (when enabled) → explicit `->sideNavMode()` → theme `defaultSideNavMode()` → Accordion.

```php
->sideNavMode(SideNavMode::Static)
// or
->sideNavModeStatic()
// or
->navigationAccordion(false)

->sideNavModeAccordion() // same as ->sideNavMode(SideNavMode::Accordion)
```

Mobile always uses an accordion drawer regardless.

Filament’s native depth remains **3 levels** (group → item → child). Use clusters / page sub-navigation for deeper IA.

### Treeline

Nested-nav rail/tick connectors are optional. Resolution order:

1. Theme switcher override (when enabled)
2. Explicit `->treeline(true|false)` on the plugin
3. Theme `defaultTreeline()` when non-null
4. Resolved `SideNavMode` heuristic: **Accordion → on**, **Static → off**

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

1. Theme switcher override (when enabled)
2. Explicit `->navigationType()` / `->sideNavMode()` / `->navigationAccordion()` / `->treeline()` on the plugin
3. Theme `defaultNavigationType()` / `defaultSideNavMode()` / `defaultTreeline()` when non-null
4. Package defaults: `NavigationType::App` + `SideNavMode::Accordion` (+ Accordion treeline heuristic)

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

## Theme switcher

Let signed-in users pick a theme, brand colors, and navigation overrides from a slide-over aside. Off by default.

```php
use Coolsam\FilamentChrome\Themes\MidnightGlassTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Coolsam\FilamentChrome\Themes\SoftNeumorphicTheme;

FilamentChromePlugin::make()
    ->theme(SoftFloatingTheme::make())
    ->themeSwitcher([
        SoftFloatingTheme::class,                          // label: "Soft Floating"
        MidnightGlassTheme::class => 'Midnight Glass',     // custom label (string or Htmlable)
        SoftNeumorphicTheme::make(),                       // instance (customised themes)
    ]);

->themeSwitcher()      // every bundled theme (ThemeSwitcher::BUNDLED_THEMES)
->themeSwitcher(false) // disable (default)
```

The array may mix three shapes: a class string (the label is the title-cased theme
`id()`, so `soft-floating` becomes `Soft Floating`), a class-keyed map of labels, or a
theme instance. An `Htmlable` label is shown as its text content.

**Trigger:** a swatch icon button rendered at `PanelsRenderHook::GLOBAL_SEARCH_AFTER`
(inside the topbar end cluster, before notifications / the user menu). To move it, pass
another hook:

```php
->themeSwitcherRenderHook(PanelsRenderHook::USER_MENU_BEFORE)
```

The aside itself (a Livewire component with a Filament slide-over action) mounts at
`BODY_END`, so themed topbars with transforms / backdrop filters cannot trap the modal.

**Aside:** a radio list of the offered themes (with palette swatches), four optional color
pickers (light primary + accent and dark primary + accent), plus optional navigation
overrides for `NavigationType` (Side / Top / App / App Inverse), `SideNavMode`
(Accordion / Static), and treeline (show / hide). Empty colors and “Theme default”
navigation options fall back to the plugin
`->primary()` / `->accent()` / `->darkPrimary()` / `->darkAccent()` /
`->navigationType()` / `->sideNavMode()` / `->treeline()`, then the active theme’s
tokens / `defaultNavigationType()` / `defaultSideNavMode()` / `defaultTreeline()`.

**Apply on close:** dismissing the aside (X, backdrop click, Escape) persists the current
form the same way **Apply** does, then reloads the page so the theme stylesheet, body
attributes, and navigation layout re-render. **Apply** remains as an explicit apply+close.
**Reset to defaults** clears the stored session + cookie overrides (theme, colors,
navigation type, side-nav mode, treeline) so theme / panel defaults apply again.

**Default theme:** the panel’s `->theme()` when the switcher offers it, otherwise the first
theme in the array.

**Persistence:** per panel, in the session (`filament-chrome.theme-switcher.{panel}`) and a
one-year cookie (`filament_chrome_theme_{panel}`, encrypted by the panel’s `EncryptCookies`
middleware) that restores the choice after the session expires. Unknown theme ids and
malformed colors are ignored.

**What switches:** the active theme drives the body `data-fi-chrome-theme` / class, the
theme stylesheet (every offered theme’s pack is registered, only the active one is linked),
Google fonts / font family, theme classes, and the theme’s layout defaults
(`defaultNavigationType()` / `defaultSideNavMode()` / `defaultTreeline()`). Theme switcher
navigation overrides win over explicit plugin config. Colors are applied as `--primary-*`
(`:root`) and `.dark`
`--primary-*` / `--accent-*` overrides after Filament’s own color variables, the same path
`->darkPrimary()` / `->darkAccent()` already use.

## How chrome replaces Filament’s shell

Themes are **CSS skins** over Filament’s own layout. The plugin does not replace the
panel layout, the page shell, or any render hooks — it swaps only the two navigation
Livewire components:

- `sidebarLivewireComponent(ChromeSidebar::class)`
- `topbarLivewireComponent(ChromeTopbar::class)`

Both views are copies of Filament’s stock `livewire/sidebar` / `livewire/topbar` with the
navigation tree replaced. Every shell render hook (`SIDEBAR_START`, `SIDEBAR_NAV_START`,
`SIDEBAR_NAV_END`, `SIDEBAR_FOOTER`, `TOPBAR_*`, `GLOBAL_SEARCH_*`, …), the tenant menu,
global search, database notifications, and the user menu stay where Filament puts them.
When Filament’s own top navigation is active and chrome has no items to show, the topbar
falls back to Filament’s stock top-navigation markup.

`NavigationBridge` converts Filament `NavigationGroup` / `NavigationItem` trees into chrome
`MenuItem`s, then `MenuLayout` splits them for the active mode.

### Filament navigation contract

Chrome nav keeps the stock `NavigationItem` / `NavigationGroup` features:

- badges (`badge()`, badge color, `badgeTooltip()`)
- `openUrlInNewTab()` and SPA mode (`->spa()`, prefetching, `spaUrlExceptions()`) via Filament’s `generate_href_html()`
- `extraAttributes()` on items; `extraSidebarAttributes()` / `extraTopbarAttributes()` on groups
- `Htmlable` labels (rendered as HTML, like Filament); plain strings are escaped
- `aria-current="page"` on the active item
- group `collapsible()` / `collapsed()` with Filament’s persisted `filament:sidebar:collapsed_groups`
  state in **Static** mode. In **Accordion** mode the active group opens and the rest stay closed;
  `collapsible(false)` groups render always-expanded.

Chrome markup also carries Filament’s stock class names alongside chrome classes —
`fi-sidebar-item`, `fi-sidebar-item-btn`, `fi-sidebar-item-label`, `fi-sidebar-item-badge-ctn`,
`fi-active`, `fi-sidebar-group`, `fi-sidebar-group-btn`, `fi-sidebar-group-label`,
`fi-sidebar-group-items`, `data-group-label`, `fi-topbar-item`, `fi-topbar-item-btn`,
`fi-topbar-item-label` — in stock-like `<ul>` / `<li>` nesting so plugin selectors keep
matching, including child combinators such as `.fi-sidebar-item > .fi-sidebar-item-btn`.
Stock paint for those classes is neutralized in `chrome.css` with zero-specificity resets
so themes keep control.

### Assets and scope

`chrome.css`, the theme packs, and `chrome-nav.js` are registered `loadedOnRequest()`:
`php artisan filament:assets` publishes them, but only panels that register
`FilamentChromePlugin` link them (via panel render hooks). Rules that target stock Filament
classes are scoped to `body.fi-chrome`, so other panels — including ones reached through SPA
navigation — are unaffected.

### Offcanvas sidebar

**TOP** hides the desktop sidebar column, matching Filament’s `topNavigation()`.
**APP_INVERSE** hides it only when the active root has no children **and** the sidebar holds
nothing else; a sidebar render hook, tenant menu, sidebar global search, or sidebar user menu /
database notifications keeps the column docked.

## Local demo

See sibling app [`filament-chrome-demo`](../filament-chrome-demo) (Composer path repo + smoke tests).

## Releasing

Maintainers only. Versions come from git tags (`composer.json` has no `version` field), and
customers receive releases through Privato, never public Packagist.

1. Move the `## Unreleased` notes in `CHANGELOG.md` under `## [1.0.0] - YYYY-MM-DD` and merge to `main`.
2. Tag the merged commit and push the tag:

   ```bash
   git checkout main && git pull
   git tag -a v1.0.0 -m "v1.0.0"
   git push origin v1.0.0
   ```

   Or run **Actions → Release → Run workflow** on `main` with a `bump` (patch / minor /
   major) or an explicit `version`; `dry_run` runs the checks without tagging.
3. `.github/workflows/release.yml` validates `composer.json`, checks the tag is on `main`,
   runs the full test matrix, then publishes the GitHub release with that version's
   `CHANGELOG.md` section (`-beta.1` style versions become pre-releases).
4. Privato's GitHub webhook syncs the published release into
   `https://savannabits.privato.pub/composer` within 1–2 minutes. If it does not appear, open the
   package in Privato → **Releases** → **Sync releases**. With the `PRIVATO_USERNAME` /
   `PRIVATO_LICENSE_KEY` repository secrets set (the perpetual license from the package's
   Privato **Overview** tab), the workflow waits until the version is installable.

Privato cannot yank a synced release, so do not publish releases from the GitHub UI — they
skip the test gate. The repository must stay **private**, with the Privato GitHub App granted
access to it.

## License

Filament Chrome is **commercial software** © Sam Maosa (Savannabits). It is licensed, not
sold, under the [Filament Chrome Commercial License](LICENSE.md). In short:

- **Single Project** — one production Project (one app + domain); **Unlimited Projects** —
  any number of production Projects you own or build for clients.
- Unlimited local, staging, CI, and preview environments for licensed Projects.
- You may modify the code for your own licensed Projects.
- You may **not** redistribute, resell, sublicense, or publish the source (including in public
  repositories), share your license key, or build a competing theme / chrome product from it.
- One year of updates through the Privato Composer registry; when the license expires,
  Composer access is restricted to the releases published in that year, which stay usable
  forever. Renew through Privato for later releases.

This summary is not a substitute for [LICENSE.md](LICENSE.md), which governs. If you need
certainty about how the terms apply to your organisation, consult your own legal counsel.
