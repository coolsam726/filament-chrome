<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Menu\MenuItem;
use Coolsam\FilamentChrome\Menu\MenuLayout;

function navSampleRoots(): array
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

it('keeps real URLs on APP sidebar roots and top secondary (not #)', function () {
    $layout = MenuLayout::resolve(navSampleRoots(), NavigationType::App, activeUrl: '/admin/products');

    foreach ($layout->menuRoots as $root) {
        expect($root->url)->toBeString()->not->toBe('#')->not->toBe('');
    }

    expect($layout->menuSecondary)->not->toBeEmpty();

    foreach ($layout->menuSecondary as $item) {
        expect($item->url)->toBeString()->not->toBe('#')->not->toBe('')
            ->and($item->url)->toStartWith('/admin/');
    }
});

it('keeps real URLs on APP_INVERSE secondary L2 items (not #)', function () {
    $layout = MenuLayout::resolve(navSampleRoots(), NavigationType::AppInverse, activeUrl: '/admin/categories');

    expect($layout->menuSecondary)->not->toBeEmpty()
        ->and($layout->sidebarOffcanvas)->toBeFalse();

    foreach ($layout->menuSecondary as $item) {
        expect($item->url)->toBeString()->not->toBe('#')->not->toBe('')
            ->and($item->url)->toStartWith('/admin/');
    }
});

it('binds sidebar-nav and top-nav hrefs from MenuItem urls', function () {
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/components/sidebar-nav.blade.php');
    $tree = file_get_contents(__DIR__ . '/../../resources/views/components/nav-tree-items.blade.php');
    $top = file_get_contents(__DIR__ . '/../../resources/views/components/top-nav.blade.php');

    // MenuItem::hrefHtml() wraps Filament generate_href_html() (SPA / new tab) with a `#` fallback.
    expect($sidebar)->toBeString()
        ->and($sidebar)->toContain('{{ $root->hrefHtml() }}')
        ->and($tree)->toContain('{{ $item->hrefHtml() }}')
        ->and($tree)->toContain('{{ $child->hrefHtml() }}')
        ->and($top)->toContain('{{ $item->hrefHtml() }}')
        ->and($sidebar . $tree . $top)->not->toContain('href="{{');
});

it('does not pass chromeShowsTopNav as Alpine hasTopNavigation for APP sidebars', function () {
    $blade = file_get_contents(__DIR__ . '/../../resources/views/livewire/sidebar.blade.php');

    expect($blade)->toBeString()
        ->and($blade)->toContain('hasTopNavigation: @js(filament()->hasTopNavigation() || ($sidebarOffcanvas ?? false))')
        ->and($blade)->not->toContain('chromeShowsTopNav ?? false');
});
