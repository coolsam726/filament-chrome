<?php

declare(strict_types=1);

function stockTopNavigationBlock(string $blade): string
{
    $start = strpos($blade, '                @php' . "\n" . '                    $navigation = filament()->getNavigation();');
    $end = strpos($blade, '                </ul>' . "\n", (int) $start);

    expect($start)->toBeInt()->and($end)->toBeInt();

    return substr($blade, $start, $end - $start);
}

it('keeps the topbar fallback branch in sync with Filament stock top navigation', function () {
    $stock = file_get_contents(__DIR__ . '/../../vendor/filament/filament/resources/views/livewire/topbar.blade.php');
    $chrome = file_get_contents(__DIR__ . '/../../resources/views/livewire/topbar.blade.php');

    expect(stockTopNavigationBlock($chrome))->toBe(stockTopNavigationBlock($stock))
        ->and($chrome)->toContain('getBadgeTooltip')
        ->and($chrome)->toContain('shouldOpenUrlInNewTab()')
        ->and($chrome)->toContain('getExtraAttributeBag()')
        ->and($chrome)->toContain('getChildItems()');
});

it('restores Filament collapsed-groups seeding for chrome static groups', function () {
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/livewire/sidebar.blade.php');

    expect($sidebar)->toContain("localStorage.getItem('filament:sidebar:collapsed_groups')")
        ->and($sidebar)->toContain('$group->isCollapsed()')
        ->and($sidebar)->toContain('[data-fi-chrome-collapsible-group]')
        ->and($sidebar)->toContain('[data-fi-chrome-group-items]')
        // Stock selector would hide chrome trees that carry fi-sidebar-group for plugin parity.
        ->and($sidebar)->not->toContain(".querySelectorAll('.fi-sidebar-group')");
});

it('neutralizes stock Filament paint on parity classes with zero-specificity resets', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/css/chrome.css');

    expect($css)->toContain(':where(.fi-chrome-nav-item):where(.fi-sidebar-item-btn, .fi-sidebar-group-btn, .fi-topbar-item-btn)')
        ->and($css)->toContain('li.fi-sidebar-item')
        ->and($css)->toContain('li.fi-topbar-item')
        ->and($css)->toContain(':where(.fi-sidebar-item-label, .fi-sidebar-group-label, .fi-topbar-item-label)');
});

it('scopes chrome rules that target stock Filament classes to chrome bodies', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/css/chrome.css');
    $withoutComments = preg_replace('#/\*.*?\*/#s', '', $css);

    expect($css)->toContain(":where(body.fi-chrome)[data-fi-chrome-sidebar-offcanvas='true'] .fi-sidebar")
        ->and($css)->toContain(':where(body.fi-chrome) .fi-sidebar .fi-sidebar-nav')
        ->and($css)->toContain('body.fi-body-has-sidebar-collapsible-on-desktop:where(.fi-chrome)')
        ->and($withoutComments)->not->toMatch('/(^|[\s,}])\[data-fi-chrome-sidebar-offcanvas=\'true\'\] \.fi-/m')
        ->and($withoutComments)->not->toMatch('/(^|\n)\s*\.fi-sidebar \.fi-sidebar-nav/')
        ->and($withoutComments)->not->toMatch('/body\.fi-body-has-sidebar-collapsible-on-desktop(?!:where\(\.fi-chrome\))/');
});

it('keeps badges visible as compact indicators on the collapsed desktop rail', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/css/chrome.css');
    $badge = file_get_contents(__DIR__ . '/../../resources/views/components/nav-badge.blade.php');
    $flyout = file_get_contents(__DIR__ . '/../../resources/views/components/nav-sidebar-collapsed-flyout.blade.php');

    // Icon-only hide list jumps chevron → tree (badge must not sit in that comma list).
    expect($css)->toContain(
        ".fi-chrome-nav-chevron:not(.fi-chrome-sidebar-collapsed-panel *),\n  body.fi-body-has-sidebar-collapsible-on-desktop:where(.fi-chrome)\n    .fi-sidebar:not(.fi-sidebar-open)\n    .fi-chrome-nav-tree:not(.fi-chrome-sidebar-collapsed-panel *)"
    )
        // Compact absolute indicator on the rail icon tile.
        ->and($css)->toContain('.fi-chrome-nav-badge:not(.fi-chrome-sidebar-collapsed-panel *)')
        ->and($css)->toContain('inset-block-start: 0.125rem')
        ->and($css)->toContain('inset-inline-end: 0.125rem')
        ->and($css)->toContain('.fi-chrome-nav-badge--presence')
        // Flyout panel restores normal badge rows (not rail absolute).
        ->and($css)->toContain('.fi-chrome-sidebar-collapsed-panel .fi-chrome-nav-badge')
        ->and($css)->toContain('position: static')
        // Do not Alpine-hide badges when the rail collapses (stock Filament does).
        // Strip Blade comments so the guard comment mentioning x-show is ignored.
        ->and(preg_replace('/\{\{--.*?--\}\}/s', '', $badge))->not->toMatch('/\bx-show\b/')
        // Group flyout triggers expose own badge or descendant presence.
        ->and($flyout)->toContain('nav-badge')
        ->and($flyout)->toContain('hasDescendantBadge')
        ->and($flyout)->toContain('fi-chrome-nav-badge--presence');
});
