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
        ->and($css)->toContain('.fi-chrome-top-nav__item.is-overflow-hidden')
        // Portaled menu escapes Filament overflow-x-clip.
        ->and($css)->toContain('body > .fi-chrome-top-nav__more-menu')
        ->and($css)->toContain('position: fixed');
});

it('keeps More flush with L1 chips without a growing items-track gap', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        // Items track shrinks for overflow but does not grow (no dead space before More).
        ->and($css)->toMatch('/\.fi-chrome-top-nav__items\s*\{[^}]*flex:\s*0 1 auto;/s')
        ->and($css)->toContain('.fi-chrome-top-nav__more')
        ->and($css)->toMatch('/\.fi-chrome-top-nav__more\s*\{[^}]*margin-inline-start:\s*0;/s')
        ->and($css)->toMatch('/\.fi-chrome-top-nav__more\s*\{[^}]*border-inline-start:\s*0;/s')
        // Parent row still uses the shared chip gap.
        ->and($css)->toMatch('/\.fi-chrome-top-nav\s*\{[^}]*gap:\s*0\.25rem;/s');
});

it('spaces More menu L1 items so hover pills do not abut', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toMatch(
            '/\.fi-chrome-top-nav__dropdown-panel,\s*\.fi-chrome-top-nav__more-menu\s*\{[^}]*display:\s*flex;/s'
        )
        ->and($css)->toMatch(
            '/\.fi-chrome-top-nav__dropdown-panel,\s*\.fi-chrome-top-nav__more-menu\s*\{[^}]*flex-direction:\s*column;/s'
        )
        ->and($css)->toMatch(
            '/\.fi-chrome-top-nav__dropdown-panel,\s*\.fi-chrome-top-nav__more-menu\s*\{[^}]*gap:\s*0\.25rem;/s'
        );
});

it('packs overflowing L1 into More and hides them in the track', function () {
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($js)->toBeString()
        ->and($js)->toContain('function layoutTopMore')
        ->and($js)->toContain('more.hidden = true')
        ->and($js)->toContain('track.scrollWidth <= track.clientWidth + 1')
        ->and($js)->toContain('more.hidden = false')
        ->and($js)->toContain('is-overflow-hidden')
        ->and($js)->toContain('appendOverflowItem')
        ->and($js)->toContain('data-fi-chrome-more-source')
        ->and($js)->toContain('overflowed.unshift')
        ->and($js)->toContain('layoutingTopMore')
        ->and($js)->toContain('if (!overflowed.length)')
        // Must not reserve More width before confirming overflow (false L1 hide).
        ->and($js)->not->toContain('available - 48');
});

it('opens More on trigger click without immediate dismiss and portals the panel', function () {
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($js)->toBeString()
        ->and($js)->toContain('data-fi-chrome-more-trigger')
        ->and($js)->toContain('stopPropagation')
        ->and($js)->toContain('stopImmediatePropagation')
        ->and($js)->toContain('fi-chrome-top-nav__more-menu')
        ->and($js)->toContain('function positionMoreMenu')
        ->and($js)->toContain('document.body.appendChild(menu)')
        ->and($js)->toContain('function setMoreOpen')
        ->and($js)->toContain("target.closest('.fi-chrome-top-nav__more-menu')")
        // Capture-phase click so Alpine/Filament outside handlers cannot win.
        ->and($js)->toMatch('/addEventListener\(\s*[\'"]click[\'"]\s*,[\s\S]*?true\s*\)/');
});

it('keeps More menu links stable so overflow items remain navigable', function () {
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($js)->toBeString()
        // Portal/rebuild must not re-enter layout via MutationObserver.
        ->and($js)->toContain('function beginQuietMoreMutations')
        ->and($js)->toContain('function quietMoreActive')
        ->and($js)->toContain('function mutationIsMoreMenuOnly')
        ->and($js)->toContain('function measureOverflow')
        // Reuse menu DOM when overflow membership is unchanged.
        ->and($js)->toContain('canReuse')
        // stopImmediatePropagation only on the More trigger path.
        ->and($js)->toContain('stopImmediatePropagation is scoped')
        // Menu item <a> clicks must not preventDefault.
        ->and($js)->toContain('Real overflow links must navigate');
});

it('marks More active when a stashed overflow item is the current page', function () {
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');
    $blade = file_get_contents(__DIR__ . '/../../resources/views/components/top-nav.blade.php');

    expect($js)->toBeString()
        ->and($js)->toContain('function syncMoreActive')
        ->and($js)->toContain('function itemIsActiveBranch')
        ->and($js)->toContain('data-fi-chrome-more-active-class')
        ->and($js)->toContain('fi-chrome-nav-active')
        ->and($js)->toContain('shamar-nav-active');

    expect($blade)->toBeString()
        ->and($blade)->toContain('data-fi-chrome-more-active-class="{{ $itemActiveClass }}"')
        ->and($blade)->toContain('aria-current="false"');
});

it('renders More control and overflow source templates in top-nav markup', function () {
    $blade = file_get_contents(__DIR__ . '/../../resources/views/components/top-nav.blade.php');

    expect($blade)->toBeString()
        ->and($blade)->toContain('fi-chrome-top-nav__more')
        ->and($blade)->toMatch('/fi-chrome-top-nav__more"\s+hidden/')
        ->and($blade)->toContain('data-fi-chrome-more-trigger')
        ->and($blade)->toContain('aria-expanded="false"')
        ->and($blade)->toContain('data-fi-chrome-more-menu')
        ->and($blade)->toContain('data-fi-chrome-more-source')
        ->and($blade)->toContain("{{ __('filament-chrome::navigation.more') }}")
        // Dropdown wrapper must not carry active/theme paint classes.
        ->and($blade)->toContain('fi-chrome-top-nav__item fi-chrome-top-nav__dropdown')
        ->and($blade)->not->toMatch('/fi-chrome-top-nav__dropdown[^\n]*fi-chrome-nav-active/');
});

it('builds More overflow groups as nested accordion not static subgroup labels', function () {
    $blade = file_get_contents(__DIR__ . '/../../resources/views/components/top-nav.blade.php');
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($blade)->toBeString()
        // More menu hosts the same accordion root as TOP dropdown panels.
        ->and($blade)->toMatch('/data-fi-chrome-more-menu[^>]*data-fi-chrome-nav-accordion/s')
        ->and($blade)->toContain('data-fi-chrome-top-subnav="accordion"')
        // Overflow group source uses details/summary + recursive nav-tree-items.
        ->and($blade)->toContain('data-fi-chrome-more-source')
        ->and($blade)->toContain('fi-chrome-nav-group-collapsible')
        ->and($blade)->toContain('<details')
        ->and($blade)->toContain('<summary')
        ->and($blade)->toContain(':use-accordion="true"')
        ->and($blade)->toContain('nav-tree-items')
        // Static More subgroup headings must not remain.
        ->and($blade)->not->toContain('fi-chrome-top-nav__more-group-label')
        ->and($blade)->not->toContain('fi-chrome-nav-subgroup-label');

    expect($js)->toBeString()
        // Fresh clones need armAccordion while MutationObserver is quieted.
        ->and($js)->toContain('Fresh clones need exclusive-accordion listeners')
        ->and($js)->toMatch('/lastOverflowSig\.set\(nav, sig\);[\s\S]*?armAccordion\(\);/');

    expect($css)->toBeString()
        ->and($css)->not->toContain('.fi-chrome-top-nav__more-group-label')
        ->and($css)->toContain('.fi-chrome-top-nav__more-menu .fi-chrome-nav-group-collapsible');
});

it('scrolls the active sidebar nav item into view on load and Livewire navigate', function () {
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($js)->toBeString()
        ->and($js)->toContain('function scrollActiveNavIntoView')
        ->and($js)->toContain('function requestScrollActiveIntoView')
        ->and($js)->toContain('function expandAncestorDetails')
        ->and($js)->toContain('function findActiveSidebarNavItem')
        ->and($js)->toContain('function ensureActiveScrollClearance')
        ->and($js)->toContain('ACTIVE_SCROLL_CLEARANCE_PX')
        ->and($js)->toContain('.fi-sidebar .fi-sidebar-nav, .fi-sidebar .fi-chrome-sidebar-nav-host')
        ->and($js)->toContain("block: 'nearest'")
        ->and($js)->toContain("block: 'center'")
        ->and($js)->toContain('scrollBy')
        ->and($js)->toContain('userTouchedSidebarScroll')
        ->and($js)->toContain('livewire:navigated')
        ->and($js)->toContain('fi-sidebar-open')
        ->and($js)->toContain('scrollActiveNavIntoView: scrollActiveNavIntoView');
});

it('leaves scroll-margin clearance below active sidebar nav items', function () {
    $css = file_get_contents(__DIR__ . '/../../resources/dist/css/chrome.css');

    expect($css)->toBeString()
        ->and($css)->toContain('scroll-margin-bottom: 2.5rem')
        ->and($css)->toContain('scroll-margin-top: 0.5rem')
        ->and($css)->toMatch(
            '/\.fi-sidebar\s+\.fi-chrome-nav-item:is\(\.fi-chrome-nav-active/s'
        );
});

it('keeps source and dist chrome-nav.js in sync', function () {
    $source = file_get_contents(__DIR__ . '/../../resources/js/chrome-nav.js');
    $dist = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($dist)->toBe($source);
});
