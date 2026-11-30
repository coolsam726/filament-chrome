<?php

declare(strict_types=1);

it('constrains nav icon wraps so SIDE sidebar icons cannot expand', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-chrome-nav-icon-wrap')
        ->and($css)->toContain('width: 1.25rem')
        ->and($css)->toContain('height: 1.25rem')
        ->and($css)->toContain('flex-shrink: 0')
        ->and($css)->toContain('.fi-chrome-nav-icon-wrap--sm')
        ->and($css)->toContain('.fi-chrome-nav-label')
        ->and($css)->toContain('min-width: 0');
});

it('overrides Filament fi-sidebar-nav-groups gap-y-7 with compact L1 spacing', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-chrome-sidebar-nav.fi-sidebar-nav-groups')
        ->and($css)->toContain('row-gap: 0.125rem')
        ->and($css)->toContain('.fi-chrome-sidebar-nav--side');

    // Sibling margins must not reintroduce loose group gaps on top of flex gap.
    expect($css)->toMatch('/\.fi-chrome-sidebar-nav\s*>\s*:not\(\[hidden\]\)\s*~\s*:not\(\[hidden\]\)\s*\{\s*margin-top:\s*0;/s');
});

it('hides offcanvas sidebar without breaking fi-main mx-auto centering', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain("data-fi-chrome-sidebar-offcanvas='true'] .fi-sidebar")
        ->and($css)->toContain('display: none !important')
        ->and($css)->toContain('margin-inline: auto')
        // Zeroing only the start margin left-aligns Filament max-width content.
        ->and($css)->not->toContain('margin-inline-start: 0 !important')
        ->and($css)->toContain('.fi-main-ctn')
        ->and($css)->toContain('width: 100%')
        // No docked sidebar → hide desktop collapse chevrons (keep mobile hamburger).
        ->and($css)->toContain('.fi-topbar-collapse-sidebar-btn-ctn')
        // Offcanvas brand uses workspace ink (themes still paint sidebar-heading).
        ->and($css)->toContain("data-fi-chrome-sidebar-offcanvas='true']")
        ->and($css)->toContain('> a:has(.fi-logo)')
        ->and($css)->toContain('color: var(--fi-chrome-text, var(--gray-950, #030712)) !important');
});

it('sizes desktop topbar-start to sidebar width for SIDE APP and APP_INVERSE', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain("data-fi-chrome-nav='side'")
        ->and($css)->toContain("data-fi-chrome-nav='app'")
        ->and($css)->toContain("data-fi-chrome-nav='inverse'")
        ->and($css)->toContain('.fi-topbar-start')
        ->and($css)->toContain('--fi-chrome-sidebar-rail-width: var(--sidebar-width)')
        ->and($css)->toContain('--fi-chrome-sidebar-rail-width: var(--sidebar-collapsed-width)')
        ->and($css)->toContain('width: var(--fi-chrome-sidebar-rail-width)')
        ->and($css)->toContain('flex: 0 0 var(--fi-chrome-sidebar-rail-width)')
        ->and($css)->toContain("not([data-fi-chrome-sidebar-offcanvas='true']) .fi-topbar-start")
        // Collapsed Filament rail: remap --sidebar-width inside .fi-topbar so docked
        // theme hairlines (inset-inline-start: var(--sidebar-width)) track without
        // per-theme CSS, without mutating the sidebar's Filament width token.
        ->and($css)->toContain('fi-body-has-sidebar-collapsible-on-desktop')
        ->and($css)->toContain('.fi-sidebar:not(.fi-sidebar-open)')
        ->and($css)->toContain('--sidebar-width: var(--sidebar-collapsed-width)')
        // TOP mode must not get a forced brand column width.
        ->and($css)->not->toContain("data-fi-chrome-nav='top']:not([data-fi-chrome-sidebar-offcanvas='true']) .fi-topbar-start");
});

it('collapses chrome nav to icon-only tiles on the desktop rail', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Rail icon-only rules exclude the in-tree flyout panel subtree.
        ->and($css)->toContain('.fi-chrome-nav-label:not(.fi-chrome-sidebar-collapsed-panel *)')
        ->and($css)->toContain('.fi-chrome-nav-tree:not(.fi-chrome-sidebar-collapsed-panel *)')
        ->and($css)->toContain('.fi-chrome-nav-group:not(.fi-chrome-sidebar-collapsed-panel *)')
        ->and($css)->toContain('details.fi-chrome-nav-group-collapsible:not(.fi-chrome-sidebar-collapsed-panel *)')
        ->and($css)->toContain('display: none !important')
        ->and($css)->toContain('max-width: 2.5rem')
        ->and($css)->toContain('fi-chrome-nav-collapsed-trigger')
        ->and($css)->toContain('.fi-chrome-sidebar-collapsed-panel')
        // Badges stay visible on the rail as compact absolute indicators.
        ->and($css)->toContain('.fi-chrome-nav-badge:not(.fi-chrome-sidebar-collapsed-panel *)')
        ->and($css)->toContain('inset-block-start: 0.125rem')
        ->and($css)->toContain('.fi-chrome-sidebar-collapsed-panel .fi-chrome-nav-badge')
        // Collapsed rail must not clip Filament fixed-strategy flyouts (Soft Floating).
        ->and($css)->toContain('.fi-sidebar:not(.fi-sidebar-open) {')
        ->and($css)->toContain('overflow: visible')
        // Flyout restores full rows + pointer; shared chrome (all themes).
        ->and($css)->toContain('.fi-chrome-sidebar-collapsed-panel .fi-chrome-nav-item')
        ->and($css)->toContain('justify-content: flex-start')
        ->and($css)->toContain('.fi-chrome-nav-collapsed-flyout .fi-dropdown-panel::before')
        ->and($css)->toContain('.fi-chrome-nav-collapsed-flyout-panel')
        ->and($css)->toContain('--fi-chrome-flyout-surface')
        ->and($css)->toContain('z-index: 90')
        // Light-surface flyout tokens (dark-rail themes must not paint pale ink).
        ->and($css)->toContain('--fi-chrome-nav-active-bg: color-mix(in srgb, var(--primary-500, #6366f1) 12%, transparent)')
        ->and($css)->toContain('.fi-chrome-sidebar-collapsed-panel .fi-chrome-nav-item')
        // Collapsed brand after rail: color the .fi-logo node (themes paint logo, not <a>).
        ->and($css)->toContain('--fi-chrome-collapsed-brand-reserve')
        ->and($css)->toContain('inset-inline-start: 100%')
        ->and($css)->toContain('> a:has(.fi-logo)')
        ->and($css)->toContain('.fi-logo')
        ->and($css)->toContain('color: var(--fi-chrome-text, var(--gray-950, #030712)) !important')
        ->and($css)->toContain('opacity: 1 !important')
        ->and($css)->toContain('filter: none !important')
        // Crisp collapsed rail + flyout hover (no washed 6–8% theme mixes).
        ->and($css)->toContain('.fi-chrome-nav-collapsed-trigger):hover')
        ->and($css)->toContain('.fi-chrome-sidebar-collapsed-panel .fi-chrome-nav-item:hover')
        ->and($css)->toContain("data-fi-chrome-nav='app'")
        ->and($css)->toContain("data-fi-chrome-nav='inverse'")
        // Expanded sidebar must not keep flyout triggers in the L1 list.
        ->and($css)->toContain('.fi-sidebar.fi-sidebar-open .fi-chrome-nav-collapsed-flyout');
});

it('keeps source and dist chrome.css in sync for icon sizing', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/chrome.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($dist)->toBe($source);
});

it('styles Default theme active nav like Filament stock (wash + primary)', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('body.fi-chrome-theme-default')
        ->and($css)->toContain("body[data-fi-chrome-theme='default']")
        ->and($css)->toContain('.fi-chrome-nav-item:is(.fi-chrome-nav-active, .fi-active):not(summary)')
        ->and($css)->toContain('background-color: var(--gray-100, #f3f4f6)')
        ->and($css)->toContain('color: var(--primary-700, #4338ca)')
        ->and($css)->toContain('summary.fi-chrome-nav-item:is(.fi-chrome-nav-active, .fi-active)')
        ->and($css)->toContain('color: var(--primary-600, #4f46e5)');
});

it('does not put Default active wash rules into theme packs', function () {
    $shamar = file_get_contents(__DIR__ . '/../../resources/dist/css/shamar.css');
    $harbor = file_get_contents(__DIR__ . '/../../resources/dist/css/harbor.css');
    $obsidian = file_get_contents(__DIR__ . '/../../resources/dist/css/obsidian.css');
    $softFloating = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-floating.css');
    $midnightGlass = file_get_contents(__DIR__ . '/../../resources/dist/css/midnight-glass.css');
    $navySidebar = file_get_contents(__DIR__ . '/../../resources/dist/css/navy-sidebar.css');
    $warmForest = file_get_contents(__DIR__ . '/../../resources/dist/css/warm-forest-editorial.css');
    $neoBrutalist = file_get_contents(__DIR__ . '/../../resources/dist/css/neo-brutalist.css');
    $softNeumorphic = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-neumorphic.css');

    expect($shamar)->not->toContain("data-fi-chrome-theme='default'")
        ->and($shamar)->toContain('background-color: var(--primary-500, #f1511b)')
        ->and($harbor)->not->toContain("data-fi-chrome-theme='default'")
        ->and($harbor)->toContain('background-color: var(--primary-500, #0f6e6e)')
        ->and($obsidian)->not->toContain("data-fi-chrome-theme='default'")
        ->and($obsidian)->toContain('background-color: rgba(255, 255, 255, 0.06)')
        ->and($softFloating)->not->toContain("data-fi-chrome-theme='default'")
        ->and($softFloating)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($midnightGlass)->not->toContain("data-fi-chrome-theme='default'")
        ->and($midnightGlass)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($navySidebar)->not->toContain("data-fi-chrome-theme='default'")
        ->and($navySidebar)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($warmForest)->not->toContain("data-fi-chrome-theme='default'")
        ->and($warmForest)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($neoBrutalist)->not->toContain("data-fi-chrome-theme='default'")
        ->and($neoBrutalist)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($softNeumorphic)->not->toContain("data-fi-chrome-theme='default'")
        ->and($softNeumorphic)->toContain('background-color: var(--fi-chrome-nav-active-bg)');
});

it('keeps source and dist harbor.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/harbor.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/harbor.css');

    expect($dist)->toBe($source);
});

it('uses branding tokens for Harbor active fill and accent inset', function () {
    $harbor = file_get_contents(__DIR__ . '/../../resources/dist/css/harbor.css');

    expect($harbor)->toBeString()
        ->and($harbor)->toContain('background-color: var(--primary-500, #0f6e6e)')
        ->and($harbor)->toContain('box-shadow: inset 4px 0 0 0 var(--fi-chrome-accent, #74453f)')
        ->and($harbor)->toContain('--fi-chrome-nav-tree-line: var(--fi-chrome-accent, #74453f)')
        ->and($harbor)->toContain('color: var(--primary-500, #0f6e6e)')
        // Absolute hex as the value (not a var() fallback) must not paint chrome.
        ->and($harbor)->not->toMatch('/background-color:\s*#0f6e6e/i')
        ->and($harbor)->not->toMatch('/box-shadow:\s*inset[^;]*#74453f(?![^;]*\))/i')
        // Body must not shadow :root / branding --fi-chrome-accent.
        ->and($harbor)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#74453f/is');
});

it('keeps source and dist shamar.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/shamar.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/shamar.css');

    expect($dist)->toBe($source);
});

it('flattens Shamar chrome shells to one background without dividers or shadows', function () {
    $shamar = file_get_contents(__DIR__ . '/../../resources/dist/css/shamar.css');

    expect($shamar)->toBeString()
        ->and($shamar)->toContain('--fi-chrome-shell-bg: var(--primary-50, #fff7ed)')
        ->and($shamar)->toContain('--fi-chrome-shell-bg: var(--gray-950, #030712)')
        ->and($shamar)->toContain('background-color: var(--fi-chrome-shell-bg)')
        ->and($shamar)->toContain('.fi-topbar')
        ->and($shamar)->toContain('.fi-sidebar')
        ->and($shamar)->toContain('.fi-main')
        ->and($shamar)->toContain('box-shadow: none')
        ->and($shamar)->toContain('border-top: 0')
        ->and($shamar)->toContain('border-bottom: 0')
        ->and($shamar)->toContain('border-inline-end: 0')
        ->and($shamar)->toContain('--tw-ring-shadow: 0 0 #0000')
        // Active nav inset accent must remain; shell flattening must not remove it.
        ->and($shamar)->toContain('box-shadow: inset 5px 0 0 0 var(--fi-chrome-accent, #286291)')
        // Old mixed wash must not remain as the shell surface.
        ->and($shamar)->not->toContain('color-mix(in srgb, var(--primary-500, #f1511b) 6%, white)');
});

it('uses accent token for Shamar active inset and does not hardcode body accent', function () {
    $shamar = file_get_contents(__DIR__ . '/../../resources/dist/css/shamar.css');

    expect($shamar)->toBeString()
        ->and($shamar)->toContain('box-shadow: inset 5px 0 0 0 var(--fi-chrome-accent, #286291)')
        ->and($shamar)->toContain('background-color: var(--primary-500, #f1511b)')
        // Body must not shadow :root / branding --fi-chrome-accent.
        ->and($shamar)->not->toMatch('/body\.fi-chrome-theme-shamar[^{]*\{[^}]*--fi-chrome-accent:\s*#286291/s')
        // TOP chips: paint .fi-chrome-nav-item only — not bare .shamar-nav-active wrappers.
        ->and($shamar)->toContain('.fi-topbar .fi-chrome-nav-item.shamar-nav-active')
        ->and($shamar)->not->toContain('.fi-topbar .shamar-nav-active,')
        ->and($shamar)->toContain('border-top-right-radius: 0.375rem')
        ->and($shamar)->toContain('border-bottom-left-radius: 0.375rem')
        ->and($shamar)->toContain('.fi-chrome-top-nav__dropdown');
});

it('injects theme or plugin accent into branding styles hook', function () {
    $blade = file_get_contents(__DIR__ . '/../../resources/views/hooks/styles.blade.php');

    expect($blade)->toBeString()
        ->and($blade)->toContain("\$plugin->getAccent() ?? (\$theme->tokens()['accent'] ?? null)")
        ->and($blade)->toContain('--fi-chrome-accent: {{ $accent }}')
        ->and($blade)->toContain('data-fi-chrome-theme-override');
});

it('hides desktop mode nav below lg and mobile-only full tree at lg+', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-chrome-sidebar-nav--desktop')
        ->and($css)->toContain('.fi-chrome-sidebar-nav--mobile-only')
        ->and($css)->toContain('@media (max-width: 1023px)')
        ->and($css)->toContain('@media (min-width: 1024px)')
        ->and($css)->toContain('.fi-topbar .fi-chrome-top-nav');
});

it('uses a thin hover/focus sidebar scrollbar', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-sidebar .fi-sidebar-nav')
        ->and($css)->toContain('scrollbar-width: thin')
        ->and($css)->toContain('scrollbar-color: transparent transparent')
        ->and($css)->toContain('::-webkit-scrollbar')
        ->and($css)->toContain('width: 6px')
        ->and($css)->toContain(':hover::-webkit-scrollbar-thumb')
        ->and($css)->toContain(':focus-within::-webkit-scrollbar-thumb');
});

it('keeps the desktop sidebar viewport-pinned with an independently scrollable nav', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Wrapper must stay document-tall (flex stretch); flex-start on it kills sticky.
        ->and($css)->not->toContain('div:has(> .fi-sidebar.fi-main-sidebar)')
        ->and($css)->not->toMatch(
            '/\.fi-layout\s*>\s*div:has\(>\s*\.fi-sidebar\.fi-main-sidebar\)\s*\{[^}]*align-self:\s*flex-start/'
        )
        ->and($css)->toContain('.fi-sidebar .fi-sidebar-nav')
        ->and($css)->toContain('overflow-y: auto')
        ->and($css)->toContain('min-height: 0');
});

it('styles TOP dropdown panels for nested accordion subnav', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-chrome-top-nav__dropdown-panel')
        ->and($css)->toContain('max-height: min(24rem, calc(100vh - 5rem))')
        // L1 pills in dropdown + More get a small row gap; nested trees stay denser.
        ->and($css)->toMatch(
            '/\.fi-chrome-top-nav__dropdown-panel,\s*\.fi-chrome-top-nav__more-menu\s*\{[^}]*row-gap:\s*0\.25rem;/s'
        );
});

it('draws horizontal treeline branches for nested accordion group rows', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Treeline visuals gated by data attribute / body class.
        ->and($css)->toContain("[data-fi-chrome-treeline='true']")
        ->and($css)->toContain('.fi-chrome-nav--treeline')
        // Leaf ticks: list-item wraps the link (stock <li> nesting).
        ->and($css)->toContain('.fi-chrome-nav-tree > li > .fi-chrome-nav-item::before')
        // L2+ group rows: summary sits inside details under the list item.
        ->and($css)->toContain(
            '.fi-chrome-nav-tree > li > .fi-chrome-nav-group-collapsible > summary.fi-chrome-nav-item::before'
        )
        ->and($css)->toContain(
            '.fi-chrome-nav-tree > li:last-child > .fi-chrome-nav-group-collapsible > summary.fi-chrome-nav-item::before'
        )
        // Vertical rail still paints on every direct tree child (list items).
        ->and($css)->toContain('.fi-chrome-nav-tree > *::after')
        // Ticks use a 1px background (same paint path as the rail), not border-top.
        ->and($css)->toContain('background: var(--fi-chrome-nav-tree-line)');
});

it('bridges treeline vertical rails through flex row-gap between nav items', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Base chrome owns flex + a compact default gap so <li> nesting still breathes.
        ->and($css)->toContain('--fi-chrome-nav-tree-row-gap: 0.125rem')
        ->and($css)->toMatch(
            '/\.fi-chrome-nav-tree\s*\{[^}]*display:\s*flex;[^}]*flex-direction:\s*column;[^}]*gap:\s*var\(--fi-chrome-nav-tree-row-gap\)/s'
        )
        // Soft Floating (and others) may raise the gap var; rails extend by max(0.125rem, gap).
        ->and($css)->toContain('bottom: calc(-1 * max(0.125rem, var(--fi-chrome-nav-tree-row-gap, 0px)))')
        // Must not rely on a fixed -0.125rem alone (breaks when themes add airy gap).
        ->and($css)->not->toMatch(
            '/\.fi-chrome-nav-tree > \*::after[^{]*\{[^}]*bottom:\s*-0\.125rem;/s'
        );
});

it('lets L1 list items participate in sidebar flex gap via display contents', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-chrome-sidebar-nav > .fi-chrome-nav-list')
        ->and($css)->toContain('display: contents')
        // Coexistence must not force display:block on nested trees (kills flex gap).
        ->and($css)->not->toMatch(
            '/:where\([^)]*\.fi-chrome-nav-tree[^)]*\):where\([^)]*fi-sidebar-(?:group|sub-group)-items[^)]*\)\s*\{[^}]*display:\s*block/s'
        );
});

it('caps the outer vertical rail at the last L2 summary when nested L3 is open', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Last accordion group must not use the list-item ::after (50% of open nested content).
        ->and($css)->toContain('.fi-chrome-nav-tree > li:last-child:has(> .fi-chrome-nav-group-collapsible)::after')
        ->and($css)->toContain('content: none')
        // Stub is painted on the summary row so height tracks the L2 branch only.
        ->and($css)->toContain(
            '.fi-chrome-nav-tree > li:last-child > .fi-chrome-nav-group-collapsible > summary.fi-chrome-nav-item::after'
        )
        // Sole nested group keeps the first-child top nudge on the summary stub.
        ->and($css)->toContain(
            'li:first-child:last-child'
        )
        ->and($css)->toContain('height: calc(50% + 0.125rem + (var(--fi-chrome-nav-tree-line-width) / 2))');
});

it('caps last-child treeline L-joint at tick bottom with no stem overhang', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('--fi-chrome-nav-tree-line-width: 1px')
        // Vertical rail + horizontal tick share stroke width.
        ->and($css)->toContain('width: var(--fi-chrome-nav-tree-line-width)')
        ->and($css)->toContain('height: var(--fi-chrome-nav-tree-line-width)')
        ->and($css)->toContain('margin-top: calc(var(--fi-chrome-nav-tree-line-width) / -2)')
        // Last-item stem ends at midline + ½ thickness (tick bottom) — not + full thickness (T-tail).
        ->and($css)->toContain('height: calc(50% + (var(--fi-chrome-nav-tree-line-width) / 2))')
        ->and($css)->not->toContain('height: calc(50% + 1px)')
        ->and($css)->not->toContain('height: calc(50% + 0.125rem + 1px)');
});

it('keeps treeline rail and ticks on one shared X (no jagged sibling offset)', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('--fi-chrome-nav-tree-rail-x: calc(-1 * var(--fi-chrome-nav-tree-gutter))')
        ->and($css)->toContain('inset-inline-start: var(--fi-chrome-nav-tree-rail-x)')
        // Dual-coordinate left/-1px border hack must not return.
        ->and($css)->not->toContain('border-left: 1px solid transparent')
        ->and($css)->not->toContain('left: calc(-0.75rem - 1px)')
        ->and($css)->not->toContain('left: -0.75rem');
});

it('keeps nested tree indent without rails when treeline is off', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Ungated nest container still provides hierarchy indent.
        ->and($css)->toMatch('/\.fi-chrome-nav-tree\s*\{[^}]*margin-inline-start:\s*0\.5rem/s')
        // Rail gutters only under the treeline gate.
        ->and($css)->toMatch(
            "/\[data-fi-chrome-treeline='true'\][^{]*\.fi-chrome-nav-tree[^{]*\{[^}]*--fi-chrome-nav-tree-gutter:\s*0\.75rem/s"
        );
});

it('keeps source and dist obsidian.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/obsidian.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/obsidian.css');

    expect($dist)->toBe($source);
});

it('scopes Obsidian dark JSON tokens under html.dark and ships a light twin', function () {
    $obsidian = file_get_contents(__DIR__ . '/../../resources/dist/css/obsidian.css');

    expect($obsidian)->toBeString()
        ->and($obsidian)->toContain('body.fi-chrome-theme-obsidian')
        ->and($obsidian)->toContain("body[data-fi-chrome-theme='obsidian']")
        // Dark JSON tokens must be dark-scoped (not bare body-only).
        ->and($obsidian)->toContain('html.dark body.fi-chrome-theme-obsidian')
        ->and($obsidian)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-canvas:\s*#0a0a0c/s')
        ->and($obsidian)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-surface:\s*#111115/s')
        ->and($obsidian)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-border:\s*#1f1f26/s')
        ->and($obsidian)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-text:\s*#f4f4f6/s')
        // Light twin is designed, not bare Filament defaults.
        ->and($obsidian)->toContain('html:not(.dark) body.fi-chrome-theme-obsidian')
        ->and($obsidian)->toMatch('/html:not\(\.dark\)[^{]*\{[^}]*--fi-chrome-canvas:\s*#f7f7f8/s')
        ->and($obsidian)->toMatch('/html:not\(\.dark\)[^{]*\{[^}]*--fi-chrome-surface:\s*#ffffff/s')
        // Light active wash follows branding (indigo only as var fallback).
        ->and($obsidian)->toContain(
            'background-color: color-mix(in srgb, var(--fi-chrome-accent, var(--primary-500, #6366f1)) 8%, transparent)'
        )
        ->and($obsidian)->not->toContain('background-color: rgba(99, 102, 241, 0.08)')
        ->and($obsidian)->toContain('background-color: rgba(255, 255, 255, 0.06)')
        // Active ring must not use layout border (shifts treeline padding edge).
        ->and($obsidian)->toContain('box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08)')
        ->and($obsidian)->not->toContain('border: 1px solid rgba(255, 255, 255, 0.08)')
        ->and($obsidian)->toContain('--fi-chrome-nav-tree-line: var(--fi-chrome-accent, #6366f1)')
        ->and($obsidian)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#6366f1/is')
        ->and($obsidian)->not->toContain('background-color: var(--primary-500');
});

it('uses primary tokens for Soft Floating canvas and active wash (not accent)', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-floating.css');

    expect($css)->toBeString()
        ->and($css)->toContain('--fi-chrome-canvas: color-mix(in srgb, var(--primary-500, #5b5bf0) 7%, #f5f5f6)')
        ->and($css)->toContain('--fi-chrome-canvas: color-mix(in srgb, var(--primary-500, #9b9fff) 10%, #0c0c14)')
        ->and($css)->toMatch('/color-mix\(\s*in srgb,\s*var\(--primary-500, #5b5bf0\) 12%,/s')
        ->and($css)->toMatch('/color-mix\(\s*in srgb,\s*var\(--primary-500, #9b9fff\) 18%,/s')
        ->and($css)->toContain('--fi-chrome-nav-active-text: var(--primary-600, #4545d8)')
        ->and($css)->toContain('--fi-chrome-nav-active-text: var(--primary-300, #d8daff)')
        ->and($css)->toContain('color: var(--primary-500, #5b5bf0)')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #5b5bf0)')
        ->and($css)->not->toContain('var(--fi-chrome-accent, var(--primary-500')
        ->and($css)->not->toMatch('/--fi-chrome-nav-tree-line:\s*var\(--fi-chrome-accent/')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#5b5bf0/is')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#9b9fff/is')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#eef0f7/i')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-bg:\s*#ececfe/i')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-bg:\s*#353568/i');
});

it('keeps source and dist soft-floating.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/soft-floating.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-floating.css');

    expect($dist)->toBe($source);
});

it('keeps source and dist midnight-glass.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/midnight-glass.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/midnight-glass.css');

    expect($dist)->toBe($source);
});

it('keeps source and dist navy-sidebar.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/navy-sidebar.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/navy-sidebar.css');

    expect($dist)->toBe($source);
});

it('keeps source and dist warm-forest-editorial.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/warm-forest-editorial.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/warm-forest-editorial.css');

    expect($dist)->toBe($source);
});

it('keeps source and dist neo-brutalist.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/neo-brutalist.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/neo-brutalist.css');

    expect($dist)->toBe($source);
});

it('keeps source and dist soft-neumorphic.css in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/css/soft-neumorphic.css');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-neumorphic.css');

    expect($dist)->toBe($source);
});

it('skins Soft Neumorphic with Soft Floating float geometry and dual/inset shadows', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-neumorphic.css');

    expect($css)->toBeString()
        ->and($css)->toContain('body.fi-chrome-theme-soft-neumorphic')
        ->and($css)->toContain("body[data-fi-chrome-theme='soft-neumorphic']")
        ->and($css)->toContain('html:not(.dark) body.fi-chrome-theme-soft-neumorphic')
        ->and($css)->toContain('html.dark body.fi-chrome-theme-soft-neumorphic')
        // Canvas follows primary tint into mock surfaces.
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #4a6cf7) 4%, #e6eaf2)')
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #7c9bff) 5%, #1e2230)')
        ->and($css)->toContain('--fi-chrome-soft-shadow: 10px 10px 20px #c5cad6, -10px -10px 20px #ffffff')
        ->and($css)->toContain('--fi-chrome-soft-shadow: 10px 10px 20px #151822, -10px -10px 20px #272d3e')
        ->and($css)->toContain('--fi-chrome-card-shadow: 8px 8px 16px #c5cad6, -8px -8px 16px #ffffff')
        ->and($css)->toContain('--fi-chrome-inset-shadow: inset 5px 5px 10px #c5cad6, inset -5px -5px 10px #ffffff')
        ->and($css)->toContain('--fi-chrome-inset-shadow: inset 5px 5px 10px #151822, inset -5px -5px 10px #272d3e')
        ->and($css)->toContain('--fi-chrome-nav-active-text: var(--primary-500, #4a6cf7)')
        ->and($css)->toContain('--fi-chrome-nav-active-text: var(--primary-400, #7c9bff)')
        ->and($css)->toContain('--fi-chrome-sidebar-radius: 22px')
        ->and($css)->toContain('--fi-chrome-radius: 18px')
        ->and($css)->toContain('--fi-chrome-nav-radius: 14px')
        ->and($css)->toContain('--fi-chrome-search-radius: 999px')
        ->and($css)->toContain('box-shadow: var(--fi-chrome-inset-shadow)')
        ->and($css)->toContain('font-family: Inter')
        // Soft Floating float contract.
        ->and($css)->toContain('@media (max-width: 1023.98px)')
        ->and($css)->toContain('@media (min-width: 1024px)')
        ->and($css)->toMatch(
            '/@media \(min-width:\s*1024px\)\s*\{[^}]*\.fi-sidebar[^}]*position:\s*sticky/s'
        )
        ->and($css)->toContain('margin-inline: 0.75rem 0')
        ->and($css)->toContain('height: calc(100dvh - 1.5rem)')
        ->and($css)->toContain('fi-body-has-sidebar-collapsible-on-desktop.fi-chrome-theme-soft-neumorphic')
        ->and($css)->toContain('overflow: visible')
        ->and($css)->toContain('--tw-translate-x: calc(-100% - 0.75rem - 2rem)')
        // Buttons + inputs skinned; beat Filament section specificity.
        ->and($css)->toContain('.fi-btn')
        ->and($css)->toContain('.fi-input-wrp')
        ->and($css)->toContain('--fi-chrome-control-shadow')
        ->and($css)->toContain('.fi-section:not(.fi-section-not-contained):not(.fi-aside)')
        ->and($css)->toContain('.fi-chrome-nav-item:is(.fi-chrome-nav-active, .is-active, .fi-active):not(summary)')
        // Flat topbar; only the chrome top-nav strip is dual-elevated.
        ->and($css)->toMatch(
            '/\.fi-topbar,\s*body[^{]*\.fi-topbar-ctn,\s*body[^{]*\.fi-topbar,\s*body[^{]*\.fi-topbar-ctn\s*\{[^}]*background-color:\s*transparent/s'
        )
        ->and($css)->toMatch(
            '/\.fi-topbar,\s*body[^{]*\.fi-topbar-ctn,\s*body[^{]*\.fi-topbar,\s*body[^{]*\.fi-topbar-ctn\s*\{[^}]*box-shadow:\s*none/s'
        )
        ->and($css)->toContain('top: calc(var(--topbar-height, 4rem) + 0.75rem)')
        ->and($css)->toContain('height: calc(100dvh - var(--topbar-height, 4rem) - 1.5rem)')
        ->and($css)->toMatch(
            '/\.fi-topbar\s+\.fi-chrome-top-nav,\s*body[^{]*\.fi-topbar\s+\.fi-chrome-top-nav\s*\{[^}]*box-shadow:\s*var\(--fi-chrome-soft-shadow\)/s'
        )
        ->and($css)->toMatch(
            '/\.fi-topbar\s+\.fi-chrome-top-nav,\s*body[^{]*\.fi-topbar\s+\.fi-chrome-top-nav\s*\{[^}]*border-radius:\s*999px/s'
        )
        // Idle top-nav items stay flat on the raised strip (active uses inset).
        ->and($css)->toMatch(
            '/\.fi-topbar\s+\.fi-chrome-nav-item:not\(\.fi-chrome-nav-active\):not\(\.is-active\):not\(\.fi-active\),\s*body[^{]*\.fi-topbar\s+\.fi-chrome-nav-item:not\(\.fi-chrome-nav-active\):not\(\.is-active\):not\(\.fi-active\)\s*\{[^}]*box-shadow:\s*none/s'
        )
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #4a6cf7)')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-400, #7c9bff)')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#4a6cf7/is')
        ->and($css)->not->toContain('var(--fi-chrome-accent, var(--primary-500')
        ->and($css)->not->toContain('--fi-chrome-hard-shadow')
        ->and($css)->not->toContain('neo-brutalist');
});

it('late-links the theme pack stylesheet after Filament styles', function () {
    $blade = file_get_contents(__DIR__ . '/../../resources/views/hooks/styles.blade.php');

    expect($blade)->toBeString()
        ->and($blade)->toContain('data-fi-chrome-theme-override')
        ->and($blade)->toContain('FilamentAsset::getStyleHref')
        ->and($blade)->toContain("filament-chrome-' . \$theme->id()");
});

it('skins Neo Brutalist as docked Filament chrome with hard shadows and primary-first tokens', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/neo-brutalist.css');

    expect($css)->toBeString()
        ->and($css)->toContain('body.fi-chrome-theme-neo-brutalist')
        ->and($css)->toContain("body[data-fi-chrome-theme='neo-brutalist']")
        ->and($css)->toContain('html:not(.dark) body.fi-chrome-theme-neo-brutalist')
        ->and($css)->toContain('html.dark body.fi-chrome-theme-neo-brutalist')
        // Light + dark mock canvas bases survive as color-mix fallbacks.
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #ff6b9d) 4%, #fff6dc)')
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #ff6b9d) 5%, #14130f)')
        ->and($css)->toMatch('/html:not\(\.dark\)[^{]*\{[^}]*--fi-chrome-sidebar:\s*#ffe14d/s')
        ->and($css)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-sidebar:\s*#23211a/s')
        ->and($css)->toContain('--fi-chrome-nav-active-bg: #111111')
        ->and($css)->toContain('--fi-chrome-nav-active-bg: #ffe14d')
        ->and($css)->toContain('--fi-chrome-hard-shadow: 4px 4px 0 #111111')
        ->and($css)->toContain('--fi-chrome-hard-shadow: 4px 4px 0 #ff6b9d')
        ->and($css)->toContain('--fi-chrome-search-shadow: 3px 3px 0 #111111')
        ->and($css)->toContain('--fi-chrome-control-shadow: 3px 3px 0 #111111')
        ->and($css)->toContain('--fi-chrome-control-shadow: 3px 3px 0 #ff6b9d')
        ->and($css)->toContain('--fi-chrome-control-shadow-pressed: 1px 1px 0 #111111')
        ->and($css)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($css)->toContain('box-shadow: inset 0 0 0 2px var(--fi-chrome-nav-active-ring)')
        ->and($css)->toContain('--fi-chrome-nav-radius: 4px')
        ->and($css)->toContain('--fi-chrome-radius: 4px')
        ->and($css)->toContain('--fi-chrome-search-radius: 4px')
        ->and($css)->toContain('--fi-chrome-stroke-width: 3px')
        ->and($css)->toContain("font-family: 'Space Grotesk'")
        ->and($css)->toContain('border-inline-end: var(--fi-chrome-stroke-width) solid var(--fi-chrome-stroke)')
        ->and($css)->toContain('border-bottom: var(--fi-chrome-border-width) solid var(--fi-chrome-stroke)')
        // Brand column continues the rail; bottom stroke only past start.
        ->and($css)->toContain('.fi-topbar-start')
        ->and($css)->toContain('.fi-topbar::after')
        ->and($css)->toContain('inset-inline-start: var(--sidebar-width)')
        ->and($css)->toContain('background-color: var(--fi-chrome-sidebar)')
        ->and($css)->toContain('padding-inline-start: 0')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #ff6b9d)')
        ->and($css)->toContain('box-shadow: var(--fi-chrome-hard-shadow)')
        // Form controls — buttons + inputs share hard offset chrome.
        ->and($css)->toContain('.fi-btn')
        ->and($css)->toContain('.fi-btn.fi-color-primary')
        ->and($css)->toContain('box-shadow: var(--fi-chrome-control-shadow)')
        ->and($css)->toContain('box-shadow: var(--fi-chrome-control-shadow-pressed)')
        ->and($css)->toContain('transform: translate(2px, 2px)')
        ->and($css)->toContain('.fi-input-wrp')
        ->and($css)->toContain('.fi-input-wrp:focus-within')
        ->and($css)->toContain('input[type=\'checkbox\'].fi-checkbox-input')
        ->and($css)->toContain('.fi-toggle')
        ->and($css)->toContain('.fi-icon-btn')
        ->and($css)->toContain('.fi-btn-group')
        // Docked skin — no Soft Floating float geometry.
        ->and($css)->not->toContain('position: sticky')
        ->and($css)->not->toContain('height: calc(100dvh - 1.5rem)')
        ->and($css)->not->toContain('margin-inline: 0.75rem 0')
        ->and($css)->not->toContain('border-radius: 999px')
        ->and($css)->not->toContain('--fi-chrome-soft-shadow')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#ff6b9d/is')
        ->and($css)->not->toContain('var(--fi-chrome-accent, var(--primary-500')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#fff6dc/i')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#14130f/i')
        ->and($css)->not->toContain('#ff4d00')
        ->and($css)->not->toContain('JetBrains Mono');
});

it('skins Navy Sidebar as docked Filament chrome with primary-first tokens', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/navy-sidebar.css');

    expect($css)->toBeString()
        ->and($css)->toContain('body.fi-chrome-theme-navy-sidebar')
        ->and($css)->toContain("body[data-fi-chrome-theme='navy-sidebar']")
        ->and($css)->toContain('html:not(.dark) body.fi-chrome-theme-navy-sidebar')
        ->and($css)->toContain('html.dark body.fi-chrome-theme-navy-sidebar')
        // Light + dark mock canvas bases survive as color-mix fallbacks.
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #2563eb) 4%, #f4f6fa)')
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #3b82f6) 5%, #0b1120)')
        ->and($css)->toMatch('/html:not\(\.dark\)[^{]*\{[^}]*--fi-chrome-sidebar:\s*#0f172a/s')
        ->and($css)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-sidebar:\s*#020617/s')
        ->and($css)->toContain('--fi-chrome-nav-active-text: #ffffff')
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #2563eb) 22%, #1e293b)')
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #3b82f6) 18%, #1e293b)')
        ->and($css)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($css)->toContain('box-shadow: inset 0 0 0 1px var(--fi-chrome-nav-active-ring)')
        ->and($css)->toContain('--fi-chrome-nav-radius: 6px')
        ->and($css)->toContain('--fi-chrome-radius: 8px')
        ->and($css)->toContain('--fi-chrome-search-radius: 6px')
        ->and($css)->toContain('border-inline-end: 1px solid var(--fi-chrome-border)')
        ->and($css)->toContain('border-bottom: 1px solid var(--fi-chrome-border)')
        // Brand column continues the navy rail; bottom hairline only past start.
        ->and($css)->toContain('.fi-topbar-start')
        ->and($css)->toContain('.fi-topbar::after')
        ->and($css)->toContain('inset-inline-start: var(--sidebar-width)')
        ->and($css)->toContain('background-color: var(--fi-chrome-sidebar)')
        ->and($css)->toContain('padding-inline-start: 0')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #2563eb)')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #3b82f6)')
        // Docked skin — no Soft Floating float geometry.
        ->and($css)->not->toContain('position: sticky')
        ->and($css)->not->toContain('height: calc(100dvh - 1.5rem)')
        ->and($css)->not->toContain('margin-inline: 0.75rem 0')
        ->and($css)->not->toContain('border-radius: 999px')
        ->and($css)->not->toContain('--fi-chrome-soft-shadow')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#2563eb/is')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#3b82f6/is')
        ->and($css)->not->toContain('var(--fi-chrome-accent, var(--primary-500')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-bg:\s*#1e293b/i')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#f4f6fa/i')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#0b1120/i');
});

it('skins Warm Forest Editorial as docked Filament chrome with primary-first tokens', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/warm-forest-editorial.css');

    expect($css)->toBeString()
        ->and($css)->toContain('body.fi-chrome-theme-warm-forest-editorial')
        ->and($css)->toContain("body[data-fi-chrome-theme='warm-forest-editorial']")
        ->and($css)->toContain('html:not(.dark) body.fi-chrome-theme-warm-forest-editorial')
        ->and($css)->toContain('html.dark body.fi-chrome-theme-warm-forest-editorial')
        // Light + dark mock canvas bases survive as color-mix fallbacks.
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #2f7d5b) 4%, #f5efe2)')
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #4fb287) 5%, #121a15)')
        ->and($css)->toMatch('/html:not\(\.dark\)[^{]*\{[^}]*--fi-chrome-sidebar:\s*#1e3b2c/s')
        ->and($css)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-sidebar:\s*#0c1410/s')
        ->and($css)->toContain('--fi-chrome-nav-active-bg: color-mix(in srgb, var(--primary-500, #2f7d5b) 28%, #2f5a43)')
        ->and($css)->toContain('--fi-chrome-nav-active-bg: color-mix(in srgb, var(--primary-500, #4fb287) 22%, #1f3a2c)')
        ->and($css)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($css)->toContain('box-shadow: inset 0 0 0 1px var(--fi-chrome-nav-active-ring)')
        ->and($css)->toContain('--fi-chrome-nav-radius: 12px')
        ->and($css)->toContain('--fi-chrome-radius: 14px')
        ->and($css)->toContain('--fi-chrome-search-radius: 999px')
        ->and($css)->toContain('font-family: Georgia')
        ->and($css)->toContain('border-inline-end: 1px solid var(--fi-chrome-border)')
        ->and($css)->toContain('border-bottom: 1px solid var(--fi-chrome-border)')
        // Brand column continues the sidebar hairline; bottom hairline only past start.
        ->and($css)->toContain('.fi-topbar-start')
        ->and($css)->toContain('.fi-topbar::after')
        ->and($css)->toContain('inset-inline-start: var(--sidebar-width)')
        ->and($css)->toContain('background-color: var(--fi-chrome-sidebar)')
        ->and($css)->toContain('padding-inline-start: 0')
        // Rail (topbar-start + sidebar) rounds as one slab: mock sbR `0 24px 24px 0`.
        ->and($css)->toContain('--fi-chrome-rail-radius: 24px')
        ->and($css)->toMatch('/\.fi-topbar-start \{[^}]*border-start-end-radius:\s*var\(--fi-chrome-rail-radius\)/s')
        ->and($css)->toMatch('/\.fi-sidebar \{[^}]*border-start-end-radius:\s*0;[^}]*border-end-end-radius:\s*var\(--fi-chrome-rail-radius\)/s')
        ->and($css)->toContain('--fi-chrome-rail-shadow: 4px 0 20px rgba(30, 59, 44, 0.18)')
        ->and($css)->toContain('--fi-chrome-rail-shadow: 4px 0 20px rgba(0, 0, 0, 0.4)')
        ->and($css)->toContain('clip-path: inset(-2rem -2rem 0 -2rem)')
        ->and($css)->toContain('clip-path: inset(0 -2rem -2rem -2rem)')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #2f7d5b)')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #4fb287)')
        // Docked skin — no Soft Floating float geometry.
        ->and($css)->not->toContain('position: sticky')
        ->and($css)->not->toContain('height: calc(100dvh - 1.5rem)')
        ->and($css)->not->toContain('margin-inline: 0.75rem 0')
        ->and($css)->not->toContain('--fi-chrome-soft-shadow')
        ->and($css)->not->toContain('--fi-chrome-card-shadow')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#2f7d5b/is')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#4fb287/is')
        ->and($css)->not->toContain('var(--fi-chrome-accent, var(--primary-500')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-bg:\s*#2f5a43/i')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#f5efe2/i')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#121a15/i');
});

it('skins Midnight Glass as docked Filament chrome with primary-first tokens', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/midnight-glass.css');

    expect($css)->toBeString()
        ->and($css)->toContain('body.fi-chrome-theme-midnight-glass')
        ->and($css)->toContain("body[data-fi-chrome-theme='midnight-glass']")
        ->and($css)->toContain('html:not(.dark) body.fi-chrome-theme-midnight-glass')
        ->and($css)->toContain('html.dark body.fi-chrome-theme-midnight-glass')
        // Light + dark mock canvas bases survive as color-mix fallbacks.
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #7c3aed) 5%, #f6f7fb)')
        ->and($css)->toContain('color-mix(in srgb, var(--primary-500, #8b5cf6) 6%, #0a0c13)')
        ->and($css)->toMatch('/html:not\(\.dark\)[^{]*\{[^}]*--fi-chrome-sidebar:\s*#ffffff/s')
        ->and($css)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-sidebar:\s*#0e1019/s')
        ->and($css)->toContain('--fi-chrome-nav-active-text: var(--primary-700, #6d28d9)')
        ->and($css)->toContain('--fi-chrome-nav-active-text: var(--primary-300, #c4b0ff)')
        ->and($css)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($css)->toContain('box-shadow: inset 0 0 0 1px var(--fi-chrome-nav-active-ring)')
        ->and($css)->toContain('--fi-chrome-nav-radius: 8px')
        ->and($css)->toContain('--fi-chrome-radius: 10px')
        ->and($css)->toContain('--fi-chrome-search-radius: 8px')
        ->and($css)->toContain('border-inline-end: 1px solid var(--fi-chrome-border)')
        ->and($css)->toContain('border-bottom: 1px solid var(--fi-chrome-border)')
        // Brand column continues the sidebar hairline; bottom hairline only past start.
        ->and($css)->toContain('.fi-topbar-start')
        ->and($css)->toContain('.fi-topbar::after')
        ->and($css)->toContain('inset-inline-start: var(--sidebar-width)')
        ->and($css)->toContain('background-color: var(--fi-chrome-sidebar)')
        ->and($css)->toContain('padding-inline-start: 0')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #7c3aed)')
        ->and($css)->toContain('--fi-chrome-nav-tree-line: var(--primary-500, #8b5cf6)')
        // Docked skin — no Soft Floating float geometry.
        ->and($css)->not->toContain('position: sticky')
        ->and($css)->not->toContain('height: calc(100dvh - 1.5rem)')
        ->and($css)->not->toContain('margin-inline: 0.75rem 0')
        ->and($css)->not->toContain('border-radius: 999px')
        ->and($css)->not->toContain('--fi-chrome-soft-shadow')
        ->and($css)->not->toContain('--fi-chrome-card-shadow')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#7c3aed/is')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#8b5cf6/is')
        ->and($css)->not->toContain('var(--fi-chrome-accent, var(--primary-500')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-bg:\s*rgba\(124,\s*58,\s*237/i')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#f6f7fb/i')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#0a0c13/i');
});

it('gates Soft Floating sticky float at lg and closed-drawer overshoot below lg', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-floating.css');

    expect($css)->toBeString()
        ->and($css)->toContain('@media (max-width: 1023.98px)')
        ->and($css)->toContain('@media (min-width: 1024px)')
        // Sticky desktop float must not leak outside the lg media block.
        ->and($css)->toMatch(
            '/@media \(min-width:\s*1024px\)\s*\{[^}]*\.fi-sidebar[^}]*position:\s*sticky/s'
        )
        ->and($css)->not->toMatch(
            '/^[^@]*\.fi-sidebar[^{]*\{[^}]*position:\s*sticky/s'
        )
        // Closed-drawer overshoot stays mobile-only so desktop sticky float is untouched.
        ->and($css)->toMatch(
            '/@media \(max-width:\s*1023\.98px\)\s*\{[^}]*\.fi-sidebar:not\(\.fi-sidebar-open\)[^}]*--tw-translate-x:\s*calc\(-100% - 0\.75rem - 2rem\)/s'
        )
        ->and($css)->toMatch(
            '/@media \(max-width:\s*1023\.98px\)\s*\{[\s\S]*?--tw-translate-x:\s*calc\(100% \+ 0\.75rem \+ 2rem\)/s'
        )
        // Unguarded float geometry must not force sticky (Filament fixed drawer below lg).
        ->and($css)->toContain('margin-inline: 0.75rem 0')
        ->and($css)->toContain('height: calc(100dvh - 1.5rem)');
});

it('scopes Soft Floating light mock under html:not(.dark) and Soft Floating dark panel under html.dark', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-floating.css');

    expect($css)->toBeString()
        ->and($css)->toContain('body.fi-chrome-theme-soft-floating')
        ->and($css)->toContain("body[data-fi-chrome-theme='soft-floating']")
        ->and($css)->toContain('html:not(.dark) body.fi-chrome-theme-soft-floating')
        ->and($css)->toContain('--fi-chrome-canvas: color-mix(in srgb, var(--primary-500, #5b5bf0) 7%, #f5f5f6)')
        ->and($css)->toMatch('/html:not\(\.dark\)[^{]*\{[^}]*--fi-chrome-surface:\s*#ffffff/s')
        ->and($css)->toMatch('/html:not\(\.dark\)[^{]*\{[^}]*--fi-chrome-text:\s*#1e2340/s')
        // Canvas + active wash/text derive from primary (mock hex only as fallbacks).
        ->and($css)->toContain('var(--primary-500, #5b5bf0)')
        ->and($css)->toContain('--fi-chrome-nav-active-text: var(--primary-600, #4545d8)')
        ->and($css)->toContain('--fi-chrome-soft-shadow: 0 8px 30px rgba(15, 18, 28, 0.1)')
        ->and($css)->toContain('--fi-chrome-card-shadow: 0 6px 20px rgba(15, 18, 28, 0.07)')
        ->and($css)->toContain('--fi-chrome-radius: 16px')
        ->and($css)->toContain('--fi-chrome-nav-radius: 12px')
        ->and($css)->toContain('--fi-chrome-sidebar-radius: 20px')
        ->and($css)->toContain('html.dark body.fi-chrome-theme-soft-floating')
        ->and($css)->toContain('--fi-chrome-canvas: color-mix(in srgb, var(--primary-500, #9b9fff) 10%, #0c0c14)')
        ->and($css)->toMatch('/html\.dark[^{]*\{[^}]*--fi-chrome-surface:\s*#24243a/s')
        ->and($css)->toContain('var(--primary-500, #9b9fff)')
        ->and($css)->toContain('--fi-chrome-nav-active-text: var(--primary-300, #d8daff)')
        ->and($css)->toContain('#9b9fff')
        ->and($css)->not->toMatch('/--fi-chrome-canvas:\s*#eef0f7/i')
        ->and($css)->not->toContain('var(--fi-chrome-accent, var(--primary-500')
        ->and($css)->toContain('background-color: var(--fi-chrome-nav-active-bg)')
        ->and($css)->toContain('color: var(--fi-chrome-nav-active-text)')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-bg:\s*#ececfe/i')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-bg:\s*#353568/i')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-text:\s*#4545d8/i')
        ->and($css)->not->toMatch('/--fi-chrome-nav-active-text:\s*#d8daff/i')
        ->and($css)->toContain('min-height: 4rem')
        ->and($css)->toContain('font-family: Inter')
        // Floating sidebar card must be viewport-capped sticky (not height:100% of a tall parent).
        ->and($css)->toContain('position: sticky')
        ->and($css)->toContain('top: 0.75rem')
        // Flat topbar + float margin before sidebar card (not floating-topbar inset).
        ->and($css)->toContain('top: calc(var(--topbar-height, 4rem) + 0.75rem)')
        ->and($css)->toContain('height: calc(100dvh - 1.5rem)')
        ->and($css)->toContain('max-height: calc(100dvh - 1.5rem)')
        ->and($css)->toContain('height: calc(100dvh - var(--topbar-height, 4rem) - 1.5rem)')
        ->and($css)->toContain('overflow: hidden')
        // Collapsed Soft Floating rail must not clip Filament fixed flyouts.
        ->and($css)->toContain('fi-body-has-sidebar-collapsible-on-desktop.fi-chrome-theme-soft-floating')
        ->and($css)->toContain('.fi-sidebar:not(.fi-sidebar-open)')
        ->and($css)->toContain('overflow: visible')
        ->and($css)->toContain('overflow-y: auto')
        // Flat topbar; float only the chrome top-nav cluster.
        ->and($css)->toContain('.fi-topbar-ctn')
        ->and($css)->not->toContain('padding: 0.75rem 0.75rem 0')
        // Soft Floating topbar inline inset (avatar / brand breathing room).
        ->and($css)->toMatch(
            '/\.fi-topbar,\s*body[^{]*\.fi-topbar\s*\{[^}]*padding-inline:\s*0\.75rem/s'
        )
        ->and($css)->toMatch(
            '/\.fi-topbar,\s*body[^{]*\.fi-topbar-ctn,\s*body[^{]*\.fi-topbar,\s*body[^{]*\.fi-topbar-ctn\s*\{[^}]*background-color:\s*transparent/s'
        )
        ->and($css)->toContain('.fi-topbar .fi-chrome-top-nav:not(:has(.fi-chrome-top-nav__item))')
        ->and($css)->toMatch(
            '/\.fi-topbar\s+\.fi-chrome-top-nav,\s*body[^{]*\.fi-topbar\s+\.fi-chrome-top-nav\s*\{[^}]*background-color:\s*var\(--fi-chrome-surface\)/s'
        )
        ->and($css)->toMatch(
            '/\.fi-topbar\s+\.fi-chrome-top-nav,\s*body[^{]*\.fi-topbar\s+\.fi-chrome-top-nav\s*\{[^}]*border-radius:\s*999px/s'
        )
        // Global search: float the input WRAPPER (surface), keep <input> transparent.
        ->and($css)->toMatch(
            '/\.fi-global-search-field\s+\.fi-input-wrp,\s*body[^{]*\.fi-global-search-field\s+\.fi-input-wrp\s*\{[^}]*background-color:\s*var\(--fi-chrome-surface\)/s'
        )
        ->and($css)->toMatch(
            '/\.fi-global-search-field\s+\.fi-input-wrp,\s*body[^{]*\.fi-global-search-field\s+\.fi-input-wrp\s*\{[^}]*border-radius:\s*999px/s'
        )
        ->and($css)->toMatch(
            '/\.fi-global-search-field\s+input,\s*body[^{]*\.fi-global-search-field\s+\.fi-input,\s*body[^{]*\.fi-global-search-field\s+input,\s*body[^{]*\.fi-global-search-field\s+\.fi-input\s*\{[^}]*background-color:\s*transparent/s'
        )
        ->and($css)->not->toMatch(
            '/\.fi-global-search-field\s+input[^{]*\{[^}]*background-color:\s*var\(--fi-chrome-canvas\)/s'
        )
        ->and($css)->not->toMatch(
            '/\.fi-topbar\s+input[^{]*\{[^}]*background-color:\s*var\(--fi-chrome-canvas\)/s'
        )
        // Mobile closed sidebar: overshoot Filament -100% by float inset + shadow blur.
        ->and($css)->toContain('--tw-translate-x: calc(-100% - 0.75rem - 2rem)')
        ->and($css)->toContain('--tw-translate-x: calc(100% + 0.75rem + 2rem)')
        ->and($css)->toMatch(
            '/\.fi-sidebar:not\(\.fi-sidebar-open\)[^{]*\{[^}]*box-shadow:\s*none/s'
        )
        ->and($css)->toContain('margin-inline: 0.75rem 0')
        ->and($css)->not->toContain('height: calc(100% - 1.5rem)')
        ->and($css)->not->toContain('#ff4d00')
        ->and($css)->not->toContain('#FF4D00')
        ->and($css)->not->toContain('JetBrains Mono')
        ->and($css)->not->toContain('--fi-chrome-hard-shadow')
        ->and($css)->not->toContain('neo-brutalist')
        ->and($css)->not->toMatch('/body[^{]*\{[^}]*--fi-chrome-accent:\s*#5b5bf0/is')
        // Soft Floating nav item spacing (L1 + nested + TOP panels).
        ->and($css)->toContain('gap: 0.3125rem')
        ->and($css)->toContain('row-gap: 0.3125rem')
        ->and($css)->toMatch(
            '/\.fi-chrome-top-nav__dropdown-panel,[^{]*\.fi-chrome-top-nav__more-menu[^{]*\{[^}]*gap:\s*0\.375rem/s'
        )
        ->and($css)->toContain('--fi-chrome-nav-tree-row-gap: 0.25rem')
        ->and($css)->toMatch(
            '/\.fi-chrome-nav-tree\s*\{[^}]*gap:\s*var\(--fi-chrome-nav-tree-row-gap\)/s'
        );
});
