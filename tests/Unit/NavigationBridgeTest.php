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
