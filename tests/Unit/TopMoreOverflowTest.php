<?php

declare(strict_types=1);

it('constrains top-nav so More overflow can measure remaining topbar space', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('.fi-chrome-top-nav')
        ->and($css)->toContain('flex: 1 1 auto')
        ->and($css)->toContain('flex-wrap: nowrap')
        ->and($css)->toContain('.fi-topbar .fi-chrome-top-nav.fi-topbar-nav-groups')
        ->and($css)->toContain('.fi-chrome-top-nav__item')
        ->and($css)->toContain('flex: 0 0 auto')
        ->and($css)->toContain('.fi-chrome-top-nav__more[hidden]')
        ->and($css)->toContain('display: none !important')
        ->and($css)->toContain('.fi-chrome-top-nav__item.is-overflow-hidden');
});

it('packs overflowing L1 into More and hides them in the track', function () {
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($js)->toBeString()
        ->and($js)->toContain('function layoutTopMore')
        ->and($js)->toContain('more.hidden = true')
        ->and($js)->toContain('track.scrollWidth <= track.clientWidth + 1')
        ->and($js)->toContain('more.hidden = false')
        ->and($js)->toContain('is-overflow-hidden')
        ->and($js)->toContain('fi-chrome-top-nav__more-item')
        ->and($js)->toContain('overflowed.unshift')
        ->and($js)->toContain('layoutingTopMore')
        ->and($js)->toContain('if (!overflowed.length)')
        // Must not reserve More width before confirming overflow (false L1 hide).
        ->and($js)->not->toContain('available - 48');
});

it('opens More on trigger click without immediate dismiss', function () {
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($js)->toBeString()
        ->and($js)->toContain('data-fi-chrome-more-trigger')
        ->and($js)->toContain('stopPropagation')
        ->and($js)->toContain('fi-chrome-top-nav__more-menu')
        ->and($js)->toContain('menu.hidden = !menu.hidden')
        ->and($js)->toContain("target.closest('.fi-chrome-top-nav__more-menu')");
});

it('renders More control hidden by default in top-nav markup', function () {
    $blade = file_get_contents(__DIR__ . '/../../resources/views/components/top-nav.blade.php');

    expect($blade)->toBeString()
        ->and($blade)->toContain('fi-chrome-top-nav__more')
        ->and($blade)->toMatch('/fi-chrome-top-nav__more"\s+hidden/')
        ->and($blade)->toContain('data-fi-chrome-more-trigger')
        ->and($blade)->toContain("{{ __('More') }}")
        // Dropdown wrapper must not carry active/theme paint classes.
        ->and($blade)->toContain('fi-chrome-top-nav__item fi-chrome-top-nav__dropdown')
        ->and($blade)->not->toMatch('/fi-chrome-top-nav__dropdown[^\n]*fi-chrome-nav-active/');
});

it('keeps source and dist chrome-nav.js in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/js/chrome-nav.js');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($dist)->toBe($source);
});
