<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;

it('normalizes navigation type aliases', function (mixed $input, NavigationType $expected) {
    expect(NavigationType::normalize($input))->toBe($expected);
})->with([
    ['app', NavigationType::App],
    ['APP', NavigationType::App],
    ['side', NavigationType::Side],
    ['sidebar', NavigationType::Side],
    ['top', NavigationType::Top],
    ['inverse', NavigationType::AppInverse],
    ['app_inverse', NavigationType::AppInverse],
    ['APP_INVERSE', NavigationType::AppInverse],
    [NavigationType::Top, NavigationType::Top],
    [null, NavigationType::App],
    ['', NavigationType::App],
    ['unknown', NavigationType::App],
]);

it('knows which modes use sideNavMode on desktop', function () {
    expect(NavigationType::Side->usesSideNavModeOnDesktop())->toBeTrue()
        ->and(NavigationType::AppInverse->usesSideNavModeOnDesktop())->toBeTrue()
        ->and(NavigationType::App->usesSideNavModeOnDesktop())->toBeFalse()
        ->and(NavigationType::Top->usesSideNavModeOnDesktop())->toBeFalse();
});

it('normalizes side nav mode', function (mixed $input, SideNavMode $expected) {
    expect(SideNavMode::normalize($input))->toBe($expected);
})->with([
    ['accordion', SideNavMode::Accordion],
    ['static', SideNavMode::Static],
    ['STATIC', SideNavMode::Static],
    [null, SideNavMode::Accordion],
    ['nope', SideNavMode::Accordion],
]);

it('maps SideNavMode to default treeline visibility', function () {
    expect(SideNavMode::Accordion->defaultTreeline())->toBeTrue()
        ->and(SideNavMode::Static->defaultTreeline())->toBeFalse();
});
