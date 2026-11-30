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

    expect($css)->toContain(':where(.fi-chrome-nav-item):where(.fi-sidebar-item, .fi-sidebar-item-btn, .fi-sidebar-group-btn, .fi-topbar-item, .fi-topbar-item-btn)')
        ->and($css)->toContain(':where(.fi-chrome-nav-group-collapsible, .fi-chrome-nav-group, .fi-chrome-nav-tree):where(.fi-sidebar-group, .fi-sidebar-item, .fi-sidebar-group-items, .fi-sidebar-sub-group-items)')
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

it('hides badges on the collapsed desktop rail', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/css/chrome.css');

    expect($css)->toContain('.fi-chrome-nav-badge:not(.fi-chrome-sidebar-collapsed-panel *)');
});
