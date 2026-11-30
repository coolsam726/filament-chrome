<?php

declare(strict_types=1);

it('renders nested details/summary for L2 groups when accordion is on', function () {
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/components/sidebar-nav.blade.php');
    $tree = file_get_contents(__DIR__ . '/../../resources/views/components/nav-tree-items.blade.php');
    $full = file_get_contents(__DIR__ . '/../../resources/views/components/nav-full-tree.blade.php');

    expect($sidebar)->toBeString()
        ->and($sidebar)->toContain('nav-tree-items')
        ->and($sidebar)->toContain('usesSideNavModeOnDesktop()')
        ->and($sidebar)->toContain('data-fi-chrome-nav-accordion')
        ->and($sidebar)->toContain('nav-full-tree')
        ->and($tree)->toContain('fi-chrome-nav-group-collapsible')
        ->and($tree)->toContain('isActiveBranch()')
        // Nested accordion recursion — L2/L3 groups also get details when accordion.
        ->and($tree)->toContain(':use-accordion="$useAccordion"')
        ->and($tree)->toContain('<details')
        ->and($tree)->toContain('<summary')
        ->and($full)->toContain('fi-chrome-nav-group-collapsible')
        ->and($full)->toContain('<details');
});

it('enables accordion for APP_INVERSE secondary when SideNavMode is Accordion', function () {
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/components/sidebar-nav.blade.php');

    expect($sidebar)->toBeString()
        ->and($sidebar)->toContain('NavigationType::AppInverse')
        ->and($sidebar)->toContain('fi-chrome-sidebar-nav--inverse')
        // Inverse no longer forced to a flat non-accordion list.
        ->and($sidebar)->not->toContain('never accordion')
        ->and($sidebar)->toContain('@if ($useInverseAccordion) data-fi-chrome-nav-accordion @endif');
});

it('renders a mobile full-tree drawer for APP and APP_INVERSE honoring SideNavMode', function () {
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/components/sidebar-nav.blade.php');
    $tree = file_get_contents(__DIR__ . '/../../resources/views/components/nav-full-tree.blade.php');

    expect($sidebar)->toBeString()
        ->and($sidebar)->toContain('needsMobileFullTree')
        ->and($sidebar)->toContain('menuTree')
        ->and($sidebar)->toContain('fi-chrome-sidebar-nav--mobile-only')
        ->and($sidebar)->toContain('variant="mobile"')
        ->and($sidebar)->toContain('NavigationType::Top')
        ->and($sidebar)->toContain('$sideNavMode === SideNavMode::Accordion')
        ->and($sidebar)->toContain('NavigationType::Side || $type === NavigationType::Top')
        ->and($tree)->toContain('fi-chrome-sidebar-nav--mobile')
        ->and($tree)->toContain('fi-chrome-nav-group-collapsible');
});

it('forces TOP subnav accordion regardless of SideNavMode', function () {
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/components/sidebar-nav.blade.php');
    $top = file_get_contents(__DIR__ . '/../../resources/views/components/top-nav.blade.php');

    expect($sidebar)->toBeString()
        ->and($sidebar)->toContain('$type === NavigationType::Top')
        ->and($sidebar)->toContain('$useTreeAccordion = $type === NavigationType::Top');

    expect($top)->toBeString()
        ->and($top)->toContain('data-fi-chrome-top-subnav="accordion"')
        ->and($top)->toContain('data-fi-chrome-nav-accordion')
        ->and($top)->toContain(':use-accordion="true"')
        ->and($top)->toContain('nav-tree-items')
        // Static disabled subgroup labels must not remain in TOP dropdowns or More.
        ->and($top)->not->toContain('dropdown.list.item disabled')
        ->and($top)->not->toContain('uppercase tracking-wide opacity-60')
        ->and($top)->not->toContain('fi-chrome-top-nav__more-group-label')
        // More overflow uses the same forced accordion path.
        ->and($top)->toMatch('/data-fi-chrome-more-menu[^>]*data-fi-chrome-nav-accordion/s');
});

it('collapses only sibling details so nested accordion can stay open', function () {
    $js = file_get_contents(__DIR__ . '/../../resources/dist/js/chrome-nav.js');

    expect($js)->toBeString()
        ->and($js)->toContain('function collapseSiblings')
        ->and($js)->toContain('parent.children')
        ->and($js)->toContain('details.fi-chrome-nav-group-collapsible')
        // Must not close every open details in the root (would collapse parents).
        ->and($js)->not->toMatch('/root\.querySelectorAll\(\'details\.fi-chrome-nav-group-collapsible\'\)\.forEach\(function \(other\) \{\s*if \(other !== openDetails && other\.open\) other\.open = false;/s');
});

it('renders collapsed-rail flyouts for SIDE static and accordion groups', function () {
    $full = file_get_contents(__DIR__ . '/../../resources/views/components/nav-full-tree.blade.php');
    $flyout = file_get_contents(__DIR__ . '/../../resources/views/components/nav-sidebar-collapsed-flyout.blade.php');
    $tree = file_get_contents(__DIR__ . '/../../resources/views/components/nav-tree-items.blade.php');
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/components/sidebar-nav.blade.php');

    expect($full)->toBeString()
        ->and($full)->toContain('isSidebarCollapsibleOnDesktop()')
        ->and($full)->toContain("! in_array(\$variant, ['mobile', 'top-mobile'], true)")
        ->and($full)->toContain('nav-sidebar-collapsed-flyout')
        ->and($full)->toContain('filamentSidebarTooltip')
        ->and($full)->toContain('x-show="$store.sidebar.isOpen"');

    expect($flyout)->toBeString()
        ->and($flyout)->toContain('fi-chrome-nav-collapsed-flyout')
        ->and($flyout)->toContain('fi-chrome-nav-collapsed-trigger')
        // Filament dropdown teleport (strategy:fixed) — not Alpine body teleport
        // (that breaks alpine-floating-ui parent [x-data] lookup / cloaks triggers).
        ->and($flyout)->toContain('x-filament::dropdown')
        ->and($flyout)->toContain('teleport')
        ->and($flyout)->not->toContain('x-teleport="body"')
        ->and($flyout)->toContain('x-show="! $store.sidebar.isOpen"')
        ->and($flyout)->toContain('fi-chrome-sidebar-collapsed-panel')
        // Nested groups inside the flyout always use accordion (icon + label + chevron).
        ->and($flyout)->toContain(':use-accordion="true"')
        ->and($flyout)->toContain('data-fi-chrome-nav-accordion');

    expect($tree)->toBeString()
        ->and($tree)->toContain('collapsedRail')
        ->and($tree)->toContain('nav-sidebar-collapsed-flyout');

    expect($sidebar)->toBeString()
        ->and($sidebar)->toContain(':collapsed-rail="$sidebarCollapsible"')
        ->and($sidebar)->toContain('filamentSidebarTooltip');
});
