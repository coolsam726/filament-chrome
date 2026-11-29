<?php

declare(strict_types=1);

it('renders nested details/summary for L2 groups when accordion is on', function () {
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/components/sidebar-nav.blade.php');
    $tree = file_get_contents(__DIR__ . '/../../resources/views/components/nav-tree-items.blade.php');

    expect($sidebar)->toBeString()
        ->and($sidebar)->toContain('nav-tree-items')
        ->and($sidebar)->toContain('usesSideNavModeOnDesktop()')
        ->and($sidebar)->toContain('data-fi-chrome-nav-accordion')
        ->and($tree)->toContain('fi-chrome-nav-group-collapsible')
        ->and($tree)->toContain('isActiveBranch()')
        // Nested accordion recursion — L2/L3 groups also get details when accordion.
        ->and($tree)->toContain(':use-accordion="$useAccordion"')
        ->and($tree)->toContain('<details')
        ->and($tree)->toContain('<summary');
});

it('enables accordion for APP_INVERSE secondary when SideNavMode is Accordion', function () {
    $sidebar = file_get_contents(__DIR__ . '/../../resources/views/components/sidebar-nav.blade.php');

    expect($sidebar)->toBeString()
        ->and($sidebar)->toContain('NavigationType::AppInverse')
        ->and($sidebar)->toContain('fi-chrome-sidebar-nav--inverse')
        // Inverse no longer forced to a flat non-accordion list.
        ->and($sidebar)->not->toContain('never accordion')
        ->and($sidebar)->toContain('@if ($useAccordion) data-fi-chrome-nav-accordion @endif');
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
