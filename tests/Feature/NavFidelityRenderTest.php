<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Menu\MenuItem;
use Coolsam\FilamentChrome\Menu\MenuLayout;
use Coolsam\FilamentChrome\Menu\NavigationBridge;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

function renderTreeItems(array $items, array $props = []): string
{
    return Blade::render(
        '<ul class="fi-chrome-nav-list"><x-filament-chrome::nav-tree-items :items="$items" :use-accordion="$useAccordion" /></ul>',
        ['items' => $items, 'useAccordion' => $props['useAccordion'] ?? false],
    );
}

function renderFullTree(array $items, bool $useAccordion): string
{
    return Blade::render(
        '<x-filament-chrome::nav-full-tree :items="$items" :use-accordion="$useAccordion" />',
        ['items' => $items, 'useAccordion' => $useAccordion],
    );
}

function fidelityGroups(): array
{
    return [
        NavigationGroup::make('Catalog')
            ->extraSidebarAttributes(['data-sidebar-group' => 'catalog'])
            ->extraTopbarAttributes(['data-topbar-group' => 'catalog'])
            ->collapsed()
            ->items([
                NavigationItem::make('Products')
                    ->url('/admin/products')
                    ->badge('3', 'danger')
                    ->badgeTooltip('Low stock')
                    ->extraAttributes(['data-plugin' => 'products', 'class' => 'plugin-products']),
                NavigationItem::make('Docs')
                    ->url('https://filamentphp.com/docs', shouldOpenInNewTab: true),
            ]),
    ];
}

it('carries Filament item and group fidelity through NavigationBridge', function () {
    $roots = NavigationBridge::toMenuRoots(fidelityGroups());
    $group = $roots[0];
    [$products, $docs] = $group->children;

    expect($group->isGroup())->toBeTrue()
        ->and($group->groupKey)->toBe('Catalog')
        ->and($group->isCollapsed)->toBeTrue()
        ->and($group->isCollapsible)->toBeTrue()
        ->and($group->extraAttributes)->toBe(['data-sidebar-group' => 'catalog'])
        ->and($group->extraTopbarAttributes)->toBe(['data-topbar-group' => 'catalog'])
        ->and($products->badge)->toBe('3')
        ->and($products->badgeColor)->toBe('danger')
        ->and($products->badgeTooltip)->toBe('Low stock')
        ->and($products->extraAttributes)->toMatchArray(['data-plugin' => 'products'])
        ->and($products->isGroup())->toBeFalse()
        ->and($docs->shouldOpenUrlInNewTab)->toBeTrue();
});

it('keeps fidelity through MenuLayout active resolution and L1 splitting', function () {
    $layout = MenuLayout::resolve(
        NavigationBridge::toMenuRoots(fidelityGroups()),
        NavigationType::App,
        activeUrl: '/admin/products',
    );

    $products = $layout->menuSecondary[0];

    expect($products->isActive)->toBeTrue()
        ->and($products->badge)->toBe('3')
        ->and($products->extraAttributes)->toMatchArray(['data-plugin' => 'products'])
        ->and($layout->menuRoots[0]->groupKey)->toBe('Catalog')
        ->and($layout->menuRoots[0]->extraAttributes)->toBe(['data-sidebar-group' => 'catalog']);
});

it('copies the link contract onto the synthetic parent leaf', function () {
    $roots = NavigationBridge::toMenuRoots([
        NavigationGroup::make()->items([
            NavigationItem::make('Products')
                ->url('/admin/products')
                ->icon('heroicon-o-cube')
                ->badge('7')
                ->openUrlInNewTab()
                ->extraAttributes(['data-plugin' => 'products'])
                ->childItems([
                    NavigationItem::make('Variants')->url('/admin/variants'),
                ]),
        ]),
    ]);

    $leaf = $roots[0]->children[0];

    expect($leaf->label)->toBe('Products')
        ->and($leaf->badge)->toBe('7')
        ->and($leaf->shouldOpenUrlInNewTab)->toBeTrue()
        ->and($leaf->extraAttributes)->toBe(['data-plugin' => 'products']);
});

it('renders badges with color and tooltip in sidebar trees', function () {
    $html = renderTreeItems([
        new MenuItem('Orders', '/admin/orders', badge: '12', badgeColor: 'warning', badgeTooltip: 'Pending'),
    ]);

    expect($html)->toContain('fi-sidebar-item-badge-ctn')
        ->and($html)->toContain('fi-chrome-nav-badge')
        ->and($html)->toContain('fi-badge')
        ->and($html)->toContain('fi-color-warning')
        ->and($html)->toContain('12')
        ->and($html)->toContain('Pending');
});

it('renders badges on top-nav leaves', function () {
    $html = Blade::render('<x-filament-chrome::top-nav :items="$items" />', [
        'items' => [new MenuItem('Orders', '/admin/orders', badge: '5')],
    ]);

    expect($html)->toContain('fi-chrome-nav-badge')
        ->and($html)->toContain('fi-badge')
        ->and($html)->not->toContain('fi-sidebar-item-badge-ctn');
});

it('opens new-tab items with target _blank and no SPA navigate', function () {
    FilamentView::spa();

    $html = renderTreeItems([
        new MenuItem('Docs', 'https://filamentphp.com/docs', shouldOpenUrlInNewTab: true),
    ]);

    expect($html)->toContain('href="https://filamentphp.com/docs" target="_blank"')
        ->and($html)->not->toContain('wire:navigate');
});

it('emits wire:navigate on chrome links when the panel uses SPA mode', function () {
    FilamentView::spa();

    $sidebar = renderTreeItems([new MenuItem('Orders', 'http://localhost/admin/orders')]);
    $top = Blade::render('<x-filament-chrome::top-nav :items="$items" />', [
        'items' => [new MenuItem('Orders', 'http://localhost/admin/orders')],
    ]);

    expect($sidebar)->toContain('href="http://localhost/admin/orders" wire:navigate')
        ->and($top)->toContain('href="http://localhost/admin/orders" wire:navigate');
});

it('honors SPA prefetching and SPA URL exceptions', function () {
    FilamentView::spa(hasPrefetching: true);
    FilamentView::spaUrlExceptions(['http://localhost/admin/legacy']);

    $html = renderTreeItems([
        new MenuItem('Orders', 'http://localhost/admin/orders'),
        new MenuItem('Legacy', 'http://localhost/admin/legacy'),
    ]);

    expect($html)->toContain('href="http://localhost/admin/orders" wire:navigate.hover')
        ->and($html)->toContain('href="http://localhost/admin/legacy"')
        ->and($html)->not->toContain('href="http://localhost/admin/legacy" wire:navigate');
});

it('does not emit wire:navigate without SPA mode', function () {
    $html = renderTreeItems([new MenuItem('Orders', 'http://localhost/admin/orders')]);

    expect($html)->toContain('href="http://localhost/admin/orders"')
        ->and($html)->not->toContain('wire:navigate');
});

it('falls back to href="#" for URL-less leaves', function () {
    expect(renderTreeItems([new MenuItem('Placeholder')]))->toContain('href="#"');
});

it('merges item extraAttributes onto chrome list items', function () {
    $html = renderTreeItems([
        new MenuItem('Orders', '/admin/orders', extraAttributes: ['data-plugin' => 'orders', 'class' => 'plugin-orders']),
    ]);

    expect($html)->toContain('data-plugin="orders"')
        ->and($html)->toMatch('/<li[^>]*class="[^"]*fi-sidebar-item[^"]*plugin-orders[^"]*"/');
});

it('applies group sidebar and topbar extra attributes to their own wrappers', function () {
    $roots = NavigationBridge::toMenuRoots(fidelityGroups());

    $sidebar = renderFullTree($roots, useAccordion: true);
    $top = Blade::render('<x-filament-chrome::top-nav :items="$items" />', ['items' => $roots]);

    expect($sidebar)->toContain('data-sidebar-group="catalog"')
        ->and($sidebar)->not->toContain('data-topbar-group')
        ->and($top)->toContain('data-topbar-group="catalog"')
        ->and($top)->not->toContain('data-sidebar-group');
});

it('emits stock Filament sidebar classes and aria-current on active leaves', function () {
    $html = renderTreeItems([
        new MenuItem('Orders', '/admin/orders', isActive: true),
        new MenuItem('Customers', '/admin/customers'),
    ]);

    expect($html)->toContain('fi-sidebar-item')
        ->and($html)->toContain('fi-sidebar-item-btn')
        ->and($html)->toContain('fi-sidebar-item-has-url')
        ->and($html)->toContain('fi-sidebar-item-label')
        ->and($html)->toContain('aria-current="page"')
        ->and(substr_count($html, 'aria-current="page"'))->toBe(1)
        ->and($html)->toMatch('/<li[^>]*class="[^"]*\bfi-sidebar-item\b[^"]*\bfi-active\b/s')
        ->and($html)->toMatch('/<a[^>]*aria-current="page"[^>]*class="[^"]*\bfi-sidebar-item-btn\b/s');
});

it('wraps sidebar leaves so .fi-sidebar-item > .fi-sidebar-item-btn matches', function () {
    $html = renderTreeItems([
        new MenuItem('Orders', '/admin/orders', isActive: true),
    ]);

    expect($html)->toMatch(
        '/<li[^>]*class="[^"]*\bfi-sidebar-item\b[^"]*"[^>]*>\s*<a[^>]*class="[^"]*\bfi-sidebar-item-btn\b/s'
    )
        ->and($html)->not->toMatch('/class="[^"]*\bfi-sidebar-item\b[^"]*\bfi-sidebar-item-btn\b/');
});

it('wraps topbar leaves so .fi-topbar-item > .fi-topbar-item-btn matches', function () {
    $html = Blade::render('<x-filament-chrome::top-nav :items="$items" />', [
        'items' => [new MenuItem('Orders', '/admin/orders', isActive: true)],
    ]);

    expect($html)->toMatch(
        '/<li[^>]*class="[^"]*\bfi-topbar-item\b[^"]*"[^>]*>\s*<a[^>]*class="[^"]*\bfi-topbar-item-btn\b/s'
    )
        ->and($html)->not->toMatch('/class="[^"]*\bfi-topbar-item\b[^"]*\bfi-topbar-item-btn\b/');
});

it('emits stock Filament group classes and data-group-label in accordion and static trees', function (bool $useAccordion) {
    $html = renderFullTree(NavigationBridge::toMenuRoots(fidelityGroups()), $useAccordion);

    expect($html)->toContain('fi-sidebar-group')
        ->and($html)->toContain('data-group-label="Catalog"')
        ->and($html)->toContain('fi-sidebar-group-label')
        ->and($html)->toContain('fi-sidebar-group-items')
        ->and($html)->toContain('fi-sidebar-group-btn');
})->with([
    'accordion' => [true],
    'static' => [false],
]);

it('emits stock Filament topbar classes on top-nav items', function () {
    $html = Blade::render('<x-filament-chrome::top-nav :items="$items" />', [
        'items' => [
            new MenuItem('Orders', '/admin/orders', isActive: true),
            new MenuItem('Catalog', '/admin/products', children: [new MenuItem('Products', '/admin/products')], groupKey: 'Catalog'),
        ],
    ]);

    expect($html)->toContain('fi-topbar-item')
        ->and($html)->toContain('fi-topbar-item-btn')
        ->and($html)->toContain('fi-topbar-item-label')
        ->and($html)->toContain('aria-current="page"')
        ->and($html)->toContain('data-group-label="Catalog"');
});

it('makes static groups collapsible through the Filament sidebar store', function () {
    $html = renderFullTree(NavigationBridge::toMenuRoots(fidelityGroups()), useAccordion: false);

    expect($html)->toContain('data-fi-chrome-collapsible-group')
        ->and($html)->toContain('x-on:click="$store.sidebar.toggleCollapsedGroup(label)"')
        ->and($html)->toContain('x-show="! $store.sidebar.groupIsCollapsed(label)"')
        ->and($html)->toContain('fi-sidebar-group-collapse-btn')
        ->and($html)->toContain('data-fi-chrome-group-items');
});

it('keeps non-collapsible groups expanded even in accordion mode', function () {
    $roots = NavigationBridge::toMenuRoots([
        NavigationGroup::make('Settings')
            ->collapsible(false)
            ->items([NavigationItem::make('Profile')->url('/admin/profile')]),
    ]);

    $html = renderFullTree($roots, useAccordion: true);

    expect($html)->not->toContain('<details')
        ->and($html)->not->toContain('toggleCollapsedGroup')
        ->and($html)->toContain('data-group-label="Settings"')
        ->and($html)->toContain('Profile');
});

it('renders Htmlable labels as HTML and escapes plain strings', function () {
    $roots = NavigationBridge::toMenuRoots([
        NavigationGroup::make()->items([
            NavigationItem::make(new HtmlString('<strong>Bold</strong> orders'))->url('/admin/orders'),
            NavigationItem::make('<b>Plain</b>')->url('/admin/plain'),
        ]),
    ]);

    $html = renderTreeItems($roots);

    expect($roots[0]->label)->toBe('Bold orders')
        ->and($html)->toContain('<strong>Bold</strong> orders')
        ->and($html)->toContain('&lt;b&gt;Plain&lt;/b&gt;')
        ->and($html)->not->toContain('<b>Plain</b>');
});

it('registers chrome assets on request so only chrome panels link them', function () {
    $styles = collect(FilamentAsset::getStyles([FilamentChromePlugin::ASSET_PACKAGE]));
    $scripts = collect(FilamentAsset::getScripts([FilamentChromePlugin::ASSET_PACKAGE]));

    expect($styles)->not->toBeEmpty()
        ->and($styles->every->isLoadedOnRequest())->toBeTrue()
        ->and($scripts->every->isLoadedOnRequest())->toBeTrue()
        ->and(FilamentAsset::renderStyles())->not->toContain('filament-chrome')
        ->and(FilamentAsset::renderScripts())->not->toContain('chrome-nav');
});

it('links chrome assets through panel-scoped render hooks', function () {
    $panel = Panel::make()->id('chrome-assets')->path('chrome-assets');
    $plugin = FilamentChromePlugin::make();
    $plugin->register($panel);

    $hooks = (fn (): array => $this->renderHooks)->call($panel);

    expect($hooks)->toHaveKey(PanelsRenderHook::STYLES_BEFORE)
        ->and($hooks)->toHaveKey(PanelsRenderHook::SCRIPTS_BEFORE);

    $stylesHtml = ($hooks[PanelsRenderHook::STYLES_BEFORE][0]['hook'])();
    $scriptsHtml = ($hooks[PanelsRenderHook::SCRIPTS_BEFORE][0]['hook'])();

    expect($stylesHtml)->toContain('filament-chrome.css')
        ->and($stylesHtml)->toContain('rel="stylesheet"')
        ->and($scriptsHtml)->toContain('filament-chrome-nav.js');
});

it('keeps the APP_INVERSE sidebar docked when it carries other content', function () {
    $plugin = FilamentChromePlugin::make()->navigationType(NavigationType::AppInverse);
    $layout = MenuLayout::resolve([new MenuItem('Dashboard', '/admin')], NavigationType::AppInverse, activeUrl: '/admin');

    expect($layout->sidebarOffcanvas)->toBeTrue()
        ->and($plugin->resolveSidebarOffcanvas($layout))->toBeTrue();

    FilamentView::registerRenderHook(PanelsRenderHook::SIDEBAR_FOOTER, fn (): string => '<div>Plugin footer</div>');

    expect($plugin->resolveSidebarOffcanvas($layout))->toBeFalse()
        ->and($plugin->shouldSidebarOffcanvas(secondaryEmpty: true))->toBeFalse();
});

it('keeps TOP offcanvas regardless of sidebar content (Filament topNavigation parity)', function () {
    FilamentView::registerRenderHook(PanelsRenderHook::SIDEBAR_FOOTER, fn (): string => '<div>Plugin footer</div>');

    $plugin = FilamentChromePlugin::make()->navigationType(NavigationType::Top);
    $layout = MenuLayout::resolve([new MenuItem('Dashboard', '/admin')], NavigationType::Top);

    expect($plugin->resolveSidebarOffcanvas($layout))->toBeTrue();
});
