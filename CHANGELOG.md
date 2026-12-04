# Changelog

All notable changes to `filament-chrome` will be documented in this file.

## Unreleased

### Changed — licensing and distribution
- **Filament Chrome stays free and open source under the [MIT license](LICENSE.md)**
  © Sam Maosa (Savannabits). The short-lived commercial license and Privato private-registry
  distribution are withdrawn before any release; `composer.json` `license` is `MIT` again.
- Installed from public [Packagist](https://packagist.org/packages/coolsam/filament-chrome)
  with `composer require coolsam/filament-chrome`; no extra repository, credentials, or
  license key. `composer.json` support links point to the GitHub issues and source, with the
  docs site as homepage.
- Release pipeline: pushing a `v1.2.3` / `1.2.3` tag on `main` (or running the **Release**
  workflow with a semver bump) validates `composer.json`, runs the full test matrix, then
  publishes a GitHub release with the version's `CHANGELOG.md` notes; Packagist imports the
  tag through its GitHub webhook and a final job waits until the version is listed on
  Packagist. Design moodboards (`docs/`) are no longer shipped in the dist archive.

### Added
- `php artisan filament-chrome:install`: publishes the translations (tag `filament-chrome-translations`; existing files kept unless `--force`, skip with `--without-translations`) and runs `filament:assets`, then points to registering `FilamentChromePlugin::make()` on your panel. README installation steps use it, with the manual steps as an alternative
- Translatable chrome strings: the navigation landmarks, the app-rail label, the `:label menu` label and the top-nav **More** overflow now use `filament-chrome::navigation.*` keys instead of bare English strings, so apps can override them in `lang/vendor/filament-chrome`
- Translatable theme names: bundled themes take their switcher label from `filament-chrome::themes.{id}` (custom themes without a key fall back to the title-cased id), and `->themeSwitcher([Theme::class => fn () => __('…')])` accepts closure labels, resolved when the switcher renders so they follow the request locale
- Translations for Arabic, German, Spanish, French, Brazilian Portuguese, Swahili and Simplified Chinese, plus a README **Translations** section covering publishing (`--tag=filament-chrome-translations`), the files, and closure labels
- Navigation shorthands: `navigationTypeSide()`, `navigationTypeTop()`, `navigationTypeApp()`, `navigationTypeAppInverse()`, `sideNavModeAccordion()`, `sideNavModeStatic()`
- Theme switcher: `->themeSwitcher(false|array $themes = ThemeSwitcher::BUNDLED_THEMES)` — slide-over aside to pick a theme, light / dark primary and accent, plus optional `NavigationType` / `SideNavMode` / treeline overrides; trigger at `PanelsRenderHook::GLOBAL_SEARCH_AFTER` (override with `->themeSwitcherRenderHook()`), aside mounted at `BODY_END`; themes as class list (label from `id()`), class-keyed label map, or instances; default = configured `->theme()` when offered, else first; choice persisted per panel in the session + a one-year encrypted cookie; closing the aside (X / backdrop / Escape) auto-applies like **Apply**
- `getConfiguredTheme()` / `getDefaultTheme()` / `getResolvedPrimary()` / `getResolvedAccent()` / `brandingCss()` on the plugin; package translations (`filament-chrome::theme-switcher.*`)

### Changed
- `getTheme()` returns the active theme (the theme switcher choice when enabled); navigation type, side-nav mode and treeline defaults follow the active theme
- Chrome nav uses stock-like `<ul>` / `<li>` nesting (`li.fi-sidebar-item > a.fi-sidebar-item-btn`, topbar equivalents) so plugin child-combinator selectors match
- CI test matrix covers Laravel 11–13 and Filament ^4 / ^5 (Laravel 13 on PHP 8.3–8.5)

### Fixed
- Collapsed desktop rail: navigation badges stay visible — removed `.fi-chrome-nav-badge` from the icon-only `display:none` list and Alpine `x-show` hide; compact absolute pill on L1 tiles; flyout triggers show own badge or descendant presence dot; flyout panel rows keep normal badges
- APP_INVERSE empty secondary / TOP offcanvas: hide desktop sidebar collapse chevrons; force topbar brand to `--fi-chrome-text` so dark-rail logo ink (Warm Forest / Navy / …) does not leak onto the light topbar
- Treeline horizontal ticks + nested sidebar gaps after `<li>` wrap: keep `> li > .fi-chrome-nav-item` tick selectors; stop coexistence `display:block` on `.fi-chrome-nav-tree`; own flex + `--fi-chrome-nav-tree-row-gap` (and tighter tree `padding-bottom`) so L1/`display: contents` rhythm matches pre-wrap
- Soft Neumorphic: stronger dual elevate / inset press; flat topbar with only `.fi-chrome-top-nav` raised (items flat, active inset like sidebar); Filament section specificity beat; late theme-pack `<link>` after `app.css`; Soft Neumorphic CSS published via `filament:assets`
- Collapsed-rail flyout regression guards: Pest asserts Filament `<x-filament::dropdown teleport>` (forbids Alpine `x-teleport="body"`), L1 group+leaf exposure, floating-ui dropdown contract, and Soft Floating overflow:visible

### Added
- Initial Filament v4 / v5 chrome plugin: themes, navigation modes, branding overrides
- Themes: `DefaultTheme`, `ShamarTheme`, `HarborTheme`, `ObsidianTheme`, `SoftFloatingTheme`, `SoftNeumorphicTheme`, `MidnightGlassTheme`, `NeoBrutalistTheme`, `NavySidebarTheme`, `WarmForestEditorialTheme`
- Soft Neumorphic: Soft Floating float/sticky sidebar geometry with neumorphic dual elevate + inset press (`html:not(.dark)` / `html.dark`); canvas === surface (`#E6EAF2` / `#1E2230`); primary-first blue mock (`#4A6CF7` / `#7C9BFF`); sidebar radius 22; elevated cards; inset search/inputs; elevated buttons; defaults Side + Accordion
- Neo Brutalist: docked Filament CSS skin (`html:not(.dark)` / `html.dark`) with yellow rail + butter canvas (and dark twin); hard 2–3px stroke borders + zero-blur offset shadows; primary-first pink mock (`#FF6B9D`); continuous sidebar-through-topbar seam; Space Grotesk; defaults Side + Accordion; hard-offset buttons / inputs / checkbox / toggle (`.fi-btn`, `.fi-input-wrp`, etc.)
- Navy Sidebar: docked Filament CSS skin (`html:not(.dark)` / `html.dark`) with navy rail + light workspace (and dark twin); primary-first blue mock tokens; continuous sidebar-through-topbar seam; defaults Side + Accordion
- Warm Forest Editorial: docked Filament CSS skin (`html:not(.dark)` / `html.dark`) with primary-first forest/cream mock tokens; continuous forest rail through topbar-start; Georgia serif; pill search; defaults Side + Accordion
- Midnight Glass: docked Filament CSS skin (`html:not(.dark)` / `html.dark`) with primary-first violet mock tokens; hairline borders / glass panels (not Soft Floating float cards); defaults Side + Accordion
- `ChromeTheme::base()` (`dark`|`light`|`both`) for JSON→theme light/dark authoring
- Theme optional `defaultNavigationType()` / `defaultSideNavMode()` / `defaultTreeline()` (null = no preference); plugin explicit config wins, then theme, then App + Accordion (+ Accordion treeline heuristic)
- Optional treeline: `->treeline(true|false)` / `ChromeTheme::defaultTreeline()`; Accordion → on, Static → off; gated via `data-fi-chrome-treeline` / `.fi-chrome-nav--treeline`
- Soft Floating: slightly airier nav row gap (sidebar L1/nested + TOP dropdown/More)
- Obsidian: JSON dark tokens under `html.dark` + invented Linear light twin
- Soft Floating: light mock (`#EEF0F7` / `#5B5BF0`) under `html:not(.dark)` + Soft Floating dark panel (`#12121E` / `#1C1C2B` / `#888DF2`); defaults Side + Accordion
- Navigation types: Side, Top, App, AppInverse with `SideNavMode` Accordion|Static
- `MenuLayout` pure PHP splitter and Blade sidebar-nav component
- Base `chrome.css` / `chrome-nav.js` (treeline, exclusive accordion, top More overflow)

### Fixed
- Collapsed desktop sidebar: icon-only L1 rail for chrome nav (Static + Accordion) — hide labels / nested trees / group copy that clipped inside the narrow column; center icon tiles; teleported group flyouts for children (Filament parity)
- Docked themes: collapsed topbar-start tracks `--sidebar-collapsed-width` via `--fi-chrome-sidebar-rail-width` (continuous rail seam)
- Soft Floating: document and lock Filament `lg` (1024px) breakpoint contract — sticky float only at `min-width: 1024px`, closed-drawer translate overshoot only below; mobile UA at wide viewports still shows desktop (narrow width to collapse)
- Soft Floating: canvas, active/hover nav, and top chips are **primary-first** (`color-mix` / `--primary-*`); removed fixed indigo `#EEF0F7` canvas and accent-driven active washes so `->primary('#F1511B')` reads warm orange
- Treeline vertical rail uses one shared `--fi-chrome-nav-tree-rail-x` (no jagged sibling offset)
- L2 accordion groups get horizontal ticks; last L2 stub caps on summary (no L3 bleed)
