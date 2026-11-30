<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Menu\MenuItem;
use Coolsam\FilamentChrome\Menu\MenuLayout;
use Coolsam\FilamentChrome\Menu\NavigationBridge;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;

it('bridges filament groups into menu roots with children', function () {
    $groups = [
        NavigationGroup::make('Catalog')
            ->icon('heroicon-o-cube')
            ->items([
                NavigationItem::make('Products')->url('/admin/products'),
                NavigationItem::make('Categories')->url('/admin/categories'),
            ]),
        NavigationGroup::make()
            ->items([
                NavigationItem::make('Dashboard')->url('/admin'),
            ]),
    ];

    $roots = NavigationBridge::toMenuRoots($groups);

    expect($roots)->toHaveCount(2)
        ->and($roots[0]->label)->toBe('Catalog')
        ->and($roots[0]->hasChildren())->toBeTrue()
        ->and($roots[0]->children)->toHaveCount(2)
        ->and($roots[0]->url)->toBe('/admin/products')
        ->and($roots[0]->icon)->toBe('heroicon-o-cube')
        ->and($roots[1]->label)->toBe('Dashboard')
        ->and($roots[1]->url)->toBe('/admin');
});

it('falls back group icon to the first child Heroicon when group has none', function () {
    $groups = [
        NavigationGroup::make('Catalog')
            ->items([
                NavigationItem::make('Products')
                    ->url('/admin/products')
                    ->icon('heroicon-o-cube'),
                NavigationItem::make('Categories')
                    ->url('/admin/categories')
                    ->icon('heroicon-o-tag'),
            ]),
    ];

    $roots = NavigationBridge::toMenuRoots($groups);

    expect($roots[0]->icon)->toBe('heroicon-o-cube');
});

it('bridges groups whose items are Collections (Filament live navigation)', function () {
    $groups = [
        NavigationGroup::make('Catalog')
            ->items(collect([
                NavigationItem::make('Products')->url('/admin/products'),
                NavigationItem::make('Categories')->url('/admin/categories'),
            ])),
        NavigationGroup::make()
            ->items(collect([
                NavigationItem::make('Dashboard')->url('/admin'),
            ])),
    ];

    $roots = NavigationBridge::toMenuRoots($groups);

    expect($roots)->toHaveCount(2)
        ->and($roots[0]->label)->toBe('Catalog')
        ->and($roots[0]->hasChildren())->toBeTrue()
        ->and($roots[0]->children)->toHaveCount(2)
        ->and($roots[0]->url)->toBe('/admin/products')
        ->and($roots[0]->children[0]->url)->toBe('/admin/products')
        ->and($roots[1]->label)->toBe('Dashboard')
        ->and($roots[1]->url)->toBe('/admin');
});

it('layouts bridged roots for APP mode', function () {
    $roots = [
        new MenuItem('Catalog', '/admin/products', children: [
            new MenuItem('Products', '/admin/products'),
            new MenuItem('Categories', '/admin/categories'),
        ]),
    ];

    $layout = MenuLayout::resolve($roots, NavigationType::App, activeUrl: '/admin/categories');

    expect($layout->menuSecondary)->toHaveCount(2)
        ->and($layout->menuRoots[0]->children)->toBeEmpty()
        ->and($layout->menuActiveRoot?->label)->toBe('Catalog');
});

it('prepends a navigable leaf when a parent item has both URL and children', function () {
    $groups = [
        NavigationGroup::make('Catalog')
            ->icon('heroicon-o-cube')
            ->items([
                NavigationItem::make('Products')
                    ->url('/admin/products')
                    ->icon('heroicon-o-cube')
                    ->childItems([
                        NavigationItem::make('Variants')->url('/admin/product-variants'),
                        NavigationItem::make('Archived')->url('/admin/archived-products'),
                    ]),
                NavigationItem::make('Categories')->url('/admin/categories'),
            ]),
    ];

    $roots = NavigationBridge::toMenuRoots($groups);
    $products = $roots[0]->children[0];

    expect($products->label)->toBe('Products')
        ->and($products->url)->toBe('/admin/products')
        ->and($products->hasChildren())->toBeTrue()
        ->and($products->children)->toHaveCount(3)
        ->and($products->children[0]->label)->toBe('Products')
        ->and($products->children[0]->url)->toBe('/admin/products')
        ->and($products->children[0]->hasChildren())->toBeFalse()
        ->and($products->children[1]->label)->toBe('Variants')
        ->and($products->children[2]->label)->toBe('Archived')
        // Catalog group keeps borrowed firstUrl but must NOT get a synthetic Catalog leaf.
        ->and($roots[0]->label)->toBe('Catalog')
        ->and($roots[0]->children[0]->label)->toBe('Products');
});

it('does not invent a leaf when the parent has children but no URL', function () {
    $items = [
        new MenuItem('Products', null, children: [
            new MenuItem('Variants', '/admin/product-variants'),
            new MenuItem('Archived', '/admin/archived-products'),
        ]),
    ];

    $normalized = NavigationBridge::ensureNavigableParentLeaves($items);

    expect($normalized[0]->children)->toHaveCount(2)
        ->and($normalized[0]->children[0]->label)->toBe('Variants');
});

it('is idempotent when a matching self-leaf already leads the children', function () {
    $items = [
        new MenuItem('Products', '/admin/products', children: [
            new MenuItem('Products', '/admin/products'),
            new MenuItem('Variants', '/admin/product-variants'),
        ]),
    ];

    $once = NavigationBridge::ensureNavigableParentLeaves($items);
    $twice = NavigationBridge::ensureNavigableParentLeaves($once);

    expect($once[0]->children)->toHaveCount(2)
        ->and($twice[0]->children)->toHaveCount(2);
});
