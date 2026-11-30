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
        ->and($css)->toContain('width: 100%');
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

it('does not put Default active wash rules into Shamar or Harbor packs', function () {
    $shamar = file_get_contents(__DIR__ . '/../../resources/dist/css/shamar.css');
    $harbor = file_get_contents(__DIR__ . '/../../resources/dist/css/harbor.css');

    expect($shamar)->not->toContain("data-fi-chrome-theme='default'")
        ->and($shamar)->toContain('background-color: var(--primary-500, #f1511b)')
        ->and($harbor)->not->toContain("data-fi-chrome-theme='default'")
        ->and($harbor)->toContain('background-color: var(--primary-500, #0f6e6e)');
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
        ->and($blade)->toContain('--fi-chrome-accent: {{ $accent }}');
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

it('styles TOP dropdown panels for nested accordion subnav', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-chrome-top-nav__dropdown-panel')
        ->and($css)->toContain('max-height: min(24rem, calc(100vh - 5rem))');
});

it('draws horizontal treeline branches for nested accordion group rows', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Leaf ticks remain.
        ->and($css)->toContain('.fi-chrome-nav-tree > .fi-chrome-nav-item::before')
        // L2+ group rows: summary sits inside details, not as a direct tree child.
        ->and($css)->toContain(
            '.fi-chrome-nav-tree > .fi-chrome-nav-group-collapsible > summary.fi-chrome-nav-item::before'
        )
        ->and($css)->toContain(
            '.fi-chrome-nav-tree > .fi-chrome-nav-group-collapsible:last-child > summary.fi-chrome-nav-item::before'
        )
        // Vertical rail still paints on every direct tree child (details + links).
        ->and($css)->toContain('.fi-chrome-nav-tree > *::after')
        ->and($css)->toContain('border-top: 1px solid var(--fi-chrome-nav-tree-line)');
});

it('caps the outer vertical rail at the last L2 summary when nested L3 is open', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Last accordion group must not use details::after (50% of open nested content).
        ->and($css)->toContain('.fi-chrome-nav-tree > .fi-chrome-nav-group-collapsible:last-child::after')
        ->and($css)->toContain('content: none')
        // Stub is painted on the summary row so height tracks the L2 branch only.
        ->and($css)->toContain(
            '.fi-chrome-nav-tree > .fi-chrome-nav-group-collapsible:last-child > summary.fi-chrome-nav-item::after'
        )
        // Sole nested group keeps the first-child top nudge on the summary stub.
        ->and($css)->toContain(
            '.fi-chrome-nav-group-collapsible:first-child:last-child'
        )
        ->and($css)->toContain('height: calc(50% + 0.125rem + 1px)');
});
