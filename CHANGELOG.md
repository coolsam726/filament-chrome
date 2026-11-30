# Changelog

All notable changes to `filament-chrome` will be documented in this file.

## Unreleased

### Added
- Initial Filament v4 / v5 chrome plugin: themes, navigation modes, branding overrides
- Themes: `DefaultTheme`, `ShamarTheme`, `HarborTheme`, `ObsidianTheme`, `NeoBrutalistTheme`
- `ChromeTheme::base()` (`dark`|`light`|`both`) for JSON→theme light/dark authoring
- Theme optional `defaultNavigationType()` / `defaultSideNavMode()` (null = no preference); plugin explicit config wins, then theme, then App + Accordion
- Obsidian: JSON dark tokens under `html.dark` + invented Linear light twin
- Neo-Brutalist: Soft Floating light mock (`#EEF0F7` / `#5B5BF0`) under `html:not(.dark)` + purple-charcoal dark twin from screenshot (not hard orange neo-brutal); defaults Side + Accordion
- Navigation types: Side, Top, App, AppInverse with `SideNavMode` Accordion|Static
- `MenuLayout` pure PHP splitter and Blade sidebar-nav component
- Base `chrome.css` / `chrome-nav.js` (treeline, exclusive accordion, top More overflow)

### Fixed
- Treeline vertical rail uses one shared `--fi-chrome-nav-tree-rail-x` (no jagged sibling offset)
- L2 accordion groups get horizontal ticks; last L2 stub caps on summary (no L3 bleed)
