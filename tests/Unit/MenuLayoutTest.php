<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Menu\MenuItem;
use Coolsam\FilamentChrome\Menu\MenuLayout;

function sampleRoots(): array
{
    return [
        new MenuItem('Dashboard', '/admin'),
        new MenuItem('Catalog', '/admin/products', children: [
            new MenuItem('Products', '/admin/products', children: [
                new MenuItem('All', '/admin/products'),
                new MenuItem('Drafts', '/admin/products/drafts'),
            ]),
            new MenuItem('Categories', '/admin/categories'),
        ]),
        new MenuItem('Users', '/admin/users'),
    ];
}

it('splits APP into sidebar roots and top secondary', function () {
    $result = MenuLayout::resolve(sampleRoots(), NavigationType::App, activeUrl: '/admin/products');

    expect($result->navigationType)->toBe(NavigationType::App)
        ->and($result->sidebarOffcanvas)->toBeFalse()
        ->and($result->menuRoots)->toHaveCount(3)
        ->and($result->menuActiveRoot?->label)->toBe('Catalog')
        ->and($result->menuSecondary)->not->toBeEmpty()
        ->and($result->menuSecondary[0]->label)->toBe('Products')
        ->and($result->menuRoots[1]->children)->toBeEmpty()
        // Full tree preserved for the mobile drawer.
        ->and($result->menuTree)->toHaveCount(3)
        ->and($result->menuTree[1]->hasChildren())->toBeTrue();
});

it('splits APP_INVERSE and offcanvas when active root has no children', function () {
    $withChildren = MenuLayout::resolve(sampleRoots(), 'inverse', activeUrl: '/admin/products');
    expect($withChildren->sidebarOffcanvas)->toBeFalse()
        ->and($withChildren->menuSecondary)->not->toBeEmpty();

    $leaf = MenuLayout::resolve(sampleRoots(), NavigationType::AppInverse, activeUrl: '/admin/users');
    expect($leaf->menuActiveRoot?->label)->toBe('Users')
        ->and($leaf->menuSecondary)->toBeEmpty()
        ->and($leaf->sidebarOffcanvas)->toBeTrue();

    // Dashboard (no children): offcanvas so content can center at Filament max-width.
    $dashboard = MenuLayout::resolve(sampleRoots(), NavigationType::AppInverse, activeUrl: '/admin');
    expect($dashboard->menuActiveRoot?->label)->toBe('Dashboard')
        ->and($dashboard->menuSecondary)->toBeEmpty()
        ->and($dashboard->sidebarOffcanvas)->toBeTrue();
});

it('keeps full tree on SIDE without secondary or offcanvas', function () {
    $result = MenuLayout::resolve(sampleRoots(), NavigationType::Side, SideNavMode::Accordion, '/admin/categories');

    expect($result->menuRoots)->toHaveCount(3)
        ->and($result->menuSecondary)->toBeEmpty()
        ->and($result->sidebarOffcanvas)->toBeFalse()
        ->and($result->sideNavMode)->toBe(SideNavMode::Accordion)
        ->and($result->menuRoots[1]->hasChildren())->toBeTrue();
});

it('marks TOP as always offcanvas', function () {
    $result = MenuLayout::resolve(sampleRoots(), NavigationType::Top, activeUrl: '/admin');

    expect($result->sidebarOffcanvas)->toBeTrue()
        ->and($result->menuSecondary)->toBeEmpty()
        ->and($result->menuActiveRoot?->label)->toBe('Dashboard')
        ->and($result->menuTree)->toHaveCount(3);
});

it('keeps full menuTree for APP_INVERSE mobile drawer even when secondary is empty', function () {
    $result = MenuLayout::resolve(sampleRoots(), NavigationType::AppInverse, activeUrl: '/admin');

    expect($result->menuSecondary)->toBeEmpty()
        ->and($result->sidebarOffcanvas)->toBeTrue()
        ->and($result->menuTree)->toHaveCount(3)
        ->and($result->menuTree[1]->hasChildren())->toBeTrue();
});

it('preserves static side nav mode on result', function () {
    $result = MenuLayout::resolve(sampleRoots(), 'side', 'static');

    expect($result->sideNavMode)->toBe(SideNavMode::Static);
});

it('keeps APP secondary on nested resource URLs via prefix match', function () {
    $result = MenuLayout::resolve(sampleRoots(), NavigationType::App, activeUrl: '/admin/products/12/edit');

    expect($result->menuActiveRoot?->label)->toBe('Catalog')
        ->and($result->menuSecondary)->not->toBeEmpty()
        ->and($result->menuSecondary[0]->label)->toBe('Products');
});

it('does not fall back to the first root when nothing is active', function () {
    $result = MenuLayout::resolve(sampleRoots(), NavigationType::App, activeUrl: '/admin/unknown');

    expect($result->menuActiveRoot)->toBeNull()
        ->and($result->menuSecondary)->toBeEmpty();
});

it('preserves Filament isActive through URL re-resolution', function () {
    $roots = [
        new MenuItem('Catalog', '/admin/products', isActive: true, children: [
            new MenuItem('Products', '/admin/products', isActive: true),
            new MenuItem('Categories', '/admin/categories'),
        ]),
        new MenuItem('Dashboard', '/admin'),
    ];

    $result = MenuLayout::resolve($roots, NavigationType::AppInverse, activeUrl: '/admin/products/99/edit');

    expect($result->menuActiveRoot?->label)->toBe('Catalog')
        ->and($result->menuSecondary)->toHaveCount(2)
        ->and($result->sidebarOffcanvas)->toBeFalse();
});
