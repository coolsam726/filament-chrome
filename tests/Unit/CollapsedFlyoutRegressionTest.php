<?php

declare(strict_types=1);

/**
 * Regression railguards for the collapsed desktop rail / group flyouts.
 *
 * PR #13 Alpine `x-teleport="body"` broke `@awcodes/alpine-floating-ui`
 * (panel must stay under the Filament dropdown `[x-data]`). Init crashed,
 * most flyout triggers stayed `x-cloak`'d, and only leaf icons remained.
 * PR #15 restored `<x-filament::dropdown teleport>`. Keep these assertions
 * green so that failure mode cannot recur unnoticed.
 */
it('exposes every L1 group as a collapsed flyout trigger (accordion + static)', function () {
    $full = file_get_contents(__DIR__ . '/../../resources/views/components/nav-full-tree.blade.php');
    $tree = file_get_contents(__DIR__ . '/../../resources/views/components/nav-tree-items.blade.php');

    expect($full)->toBeString()
        // Accordion L1 groups: details (expanded) + flyout (collapsed).
        ->and($full)->toContain('<details')
        ->and($full)->toContain('nav-sidebar-collapsed-flyout')
        // Both accordion and static roots emit a flyout when collapsible.
        ->and(substr_count($full, 'nav-sidebar-collapsed-flyout'))->toBeGreaterThanOrEqual(2)
        // L1 leaves keep a real <a> with Filament sidebar tooltip (not a flyout).
        ->and($full)->toContain('filamentSidebarTooltip')
        ->and($full)->toContain('x-bind:aria-label="$store.sidebar.isOpen ? null : @js($root->label)"');

    expect($tree)->toBeString()
        // Nested accordion + static group paths also emit flyouts on the rail.
        ->and(substr_count($tree, 'nav-sidebar-collapsed-flyout'))->toBeGreaterThanOrEqual(2)
        ->and($tree)->toContain('filamentSidebarTooltip');
});

it('keeps collapsed group flyouts on Filament dropdown teleport (never Alpine body teleport)', function () {
    $flyout = file_get_contents(__DIR__ . '/../../resources/views/components/nav-sidebar-collapsed-flyout.blade.php');

    expect($flyout)->toBeString()
        ->and($flyout)->toContain('x-filament::dropdown')
        // Prop form used by Filament's dropdown (Floating UI strategy: fixed).
        ->and($flyout)->toMatch('/<x-filament::dropdown\b[^>]*\bteleport\b/s')
        ->and($flyout)->toContain('fi-chrome-nav-collapsed-flyout')
        ->and($flyout)->toContain('fi-chrome-nav-collapsed-trigger')
        ->and($flyout)->toContain('x-show="! $store.sidebar.isOpen"')
        // Collapsed group triggers keep a badge / presence indicator on the icon.
        ->and($flyout)->toContain('nav-badge')
        ->and($flyout)->toContain('hasDescendantBadge')
        // The regression: raw Alpine body teleport outside Filament's [x-data].
        ->and($flyout)->not->toContain('x-teleport="body"')
        ->and($flyout)->not->toContain("x-teleport='body'")
        ->and($flyout)->not->toMatch('/x-teleport\s*=\s*["\']body["\']/')
        // Warning comment must stay near the dropdown so future edits see it.
        ->and($flyout)->toContain('Do NOT Alpine-x-teleport the panel to <body>')
        ->and($flyout)->toContain('@awcodes/alpine-floating-ui');
});

it('preserves Filament dropdown floating-ui markup contract the flyout depends on', function () {
    // Vendor canary: alpine-floating-ui resolves panel via parentElement.closest('[x-data]').
    // Filament's dropdown keeps trigger + x-ref="panel" under the same x-data root and
    // uses x-float.*.teleport (strategy fixed) — not a separate Alpine body teleport.
    $dropdown = file_get_contents(
        __DIR__ . '/../../vendor/filament/support/resources/views/components/dropdown/index.blade.php'
    );

    expect($dropdown)->toBeString()
        ->and($dropdown)->toContain('x-data="filamentDropdown({ isMenu: @js($menu) })"')
        ->and($dropdown)->toContain('x-ref="panel"')
        ->and($dropdown)->toContain('fi-dropdown-panel')
        ->and($dropdown)->toContain("\$teleport ? '.teleport' : ''")
        // Panel must remain a child of the dropdown root (same [x-data]), not teleported
        // away via Alpine x-teleport before floating-ui init.
        ->and($dropdown)->not->toContain('x-teleport="body"')
        ->and($dropdown)->not->toContain("x-teleport='body'");

    // Structural order: x-data root opens before x-ref="panel".
    $dataPos = strpos($dropdown, 'x-data="filamentDropdown');
    $panelPos = strpos($dropdown, 'x-ref="panel"');

    expect($dataPos)->toBeInt()
        ->and($panelPos)->toBeInt()
        ->and($dataPos)->toBeLessThan($panelPos);
});

it('keeps Soft Floating / Soft Neumorphic / shared chrome overflow visible so fixed flyouts are not clipped', function () {
    $chrome = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');
    $soft = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-floating.css');
    $neumorphic = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-neumorphic.css');

    expect($chrome)->toBeString()
        ->and($chrome)->toContain('.fi-sidebar:not(.fi-sidebar-open) {')
        ->and($chrome)->toContain('overflow: visible')
        ->and($chrome)->toContain('.fi-chrome-nav-collapsed-flyout .fi-dropdown-panel')
        // Expanded sidebar must hide flyout triggers so L1 is not duplicated.
        ->and($chrome)->toContain('.fi-sidebar.fi-sidebar-open .fi-chrome-nav-collapsed-flyout');

    expect($soft)->toBeString()
        ->and($soft)->toContain('fi-body-has-sidebar-collapsible-on-desktop.fi-chrome-theme-soft-floating')
        ->and($soft)->toContain('.fi-sidebar:not(.fi-sidebar-open)')
        ->and($soft)->toContain('overflow: visible');

    expect($neumorphic)->toBeString()
        ->and($neumorphic)->toContain('fi-body-has-sidebar-collapsible-on-desktop.fi-chrome-theme-soft-neumorphic')
        ->and($neumorphic)->toContain('.fi-sidebar:not(.fi-sidebar-open)')
        ->and($neumorphic)->toContain('overflow: visible');
});
