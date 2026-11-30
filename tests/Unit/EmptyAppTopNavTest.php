<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Menu\MenuItem;
use Coolsam\FilamentChrome\Menu\MenuLayout;

function emptyAppTopNavRoots(): array
{
    return [
        new MenuItem('Dashboard', '/admin'),
        new MenuItem('Catalog', '/admin/products', children: [
            new MenuItem('Products', '/admin/products'),
            new MenuItem('Categories', '/admin/categories'),
        ]),
        new MenuItem('Users', '/admin/users'),
    ];
}

it('leaves APP secondary empty for a leaf L1 so top-nav has nothing to show', function () {
    $leaf = MenuLayout::resolve(emptyAppTopNavRoots(), NavigationType::App, activeUrl: '/admin');

    expect($leaf->menuActiveRoot?->label)->toBe('Dashboard')
        ->and($leaf->menuSecondary)->toBeEmpty();
});

it('keeps APP secondary for an L1 group with children', function () {
    $group = MenuLayout::resolve(emptyAppTopNavRoots(), NavigationType::App, activeUrl: '/admin/products');

    expect($group->menuActiveRoot?->label)->toBe('Catalog')
        ->and($group->menuSecondary)->not->toBeEmpty()
        ->and($group->menuSecondary)->toHaveCount(2);
});

it('does not render top-nav markup when items are empty', function () {
    $blade = file_get_contents(__DIR__ . '/../../resources/views/components/top-nav.blade.php');

    expect($blade)->toBeString()
        ->and($blade)->toContain('if ($items === [])')
        ->and($blade)->toContain('return;');
});

it('gates Livewire topbar chrome top-nav on non-empty items', function () {
    $topbar = file_get_contents(__DIR__ . '/../../resources/views/livewire/topbar.blade.php');
    $livewire = file_get_contents(__DIR__ . '/../../src/Livewire/ChromeTopbar.php');

    expect($topbar)->toBeString()
        ->and($topbar)->toContain('($chromeTopItems ?? []) !== []')
        ->and($topbar)->toContain('<x-filament-chrome::top-nav');

    expect($livewire)->toBeString()
        ->and($livewire)->toContain('NavigationType::App => $layout->menuSecondary')
        ->and($livewire)->toContain('&& $chromeTopItems !== []');
});

it('hides empty Soft Floating floated top-nav pill via :has()', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/soft-floating.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-topbar .fi-chrome-top-nav:not(:has(.fi-chrome-top-nav__item))')
        ->and($css)->toMatch(
            '/\.fi-chrome-top-nav:not\(:has\(\.fi-chrome-top-nav__item\)\)[^{]*\{[^}]*display:\s*none/s'
        );
});

it('hides empty chrome top-nav shells in package CSS', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-chrome-top-nav:not(:has(.fi-chrome-top-nav__item))')
        ->and($css)->toMatch(
            '/\.fi-chrome-top-nav:not\(:has\(\.fi-chrome-top-nav__item\)\)\s*\{[^}]*display:\s*none/s'
        );
});

it('keeps APP_INVERSE L1 roots in top even when secondary is empty', function () {
    $layout = MenuLayout::resolve(emptyAppTopNavRoots(), NavigationType::AppInverse, activeUrl: '/admin');

    expect($layout->menuSecondary)->toBeEmpty()
        ->and($layout->menuRoots)->not->toBeEmpty()
        ->and($layout->sidebarOffcanvas)->toBeTrue();

    // ChromeTopbar maps APP_INVERSE → menuRoots, so top nav still has items.
    $livewire = file_get_contents(__DIR__ . '/../../src/Livewire/ChromeTopbar.php');

    expect($livewire)->toContain('NavigationType::AppInverse, NavigationType::Top => $layout->menuRoots');
});

it('skips topbar collapse chevrons when chrome sidebar is offcanvas', function () {
    $topbar = file_get_contents(__DIR__ . '/../../resources/views/livewire/topbar.blade.php');
    $livewire = file_get_contents(__DIR__ . '/../../src/Livewire/ChromeTopbar.php');

    expect($livewire)->toContain("'chromeSidebarOffcanvas'")
        ->and($livewire)->toContain('resolveSidebarOffcanvas($layout)');

    expect($topbar)->toContain('chromeSidebarOffcanvas')
        ->and($topbar)->toContain('fi-topbar-collapse-sidebar-btn-ctn')
        // Collapse block is gated off when offcanvas (empty APP_INVERSE secondary / TOP).
        ->and($topbar)->toMatch(
            '/@if\s*\(\s*\(\!\s*\(\s*\$chromeSidebarOffcanvas\s*\?\?\s*false\s*\)\s*\)\s*&&/'
        );
});
