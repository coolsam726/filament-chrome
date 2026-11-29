<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Support\ColorFactory;

it('anchors the exact input hex at the 500 stop', function (string $input, string $expected500) {
    $palette = ColorFactory::hex($input);

    expect($palette)->not->toBeNull()
        ->and($palette[500])->toBe($expected500);
})->with([
    ['#286291', '#286291'],
    ['#F1511B', '#f1511b'],
    ['286291', '#286291'],
    ['abc', '#aabbcc'],
]);

it('generates a full 50–950 scale with lighter and darker neighbors', function () {
    $palette = ColorFactory::hex('#286291');

    expect($palette)->toHaveKeys([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950])
        ->and($palette[500])->toBe('#286291')
        ->and($palette[400])->not->toBe($palette[500])
        ->and($palette[600])->not->toBe($palette[500]);

    // Lighter stop should be closer to white (higher channel sum).
    $sum = static fn (string $hex): int => array_sum(sscanf($hex, '#%02x%02x%02x'));

    expect($sum($palette[400]))->toBeGreaterThan($sum($palette[500]))
        ->and($sum($palette[600]))->toBeLessThan($sum($palette[500]));
});

it('returns null for invalid hex', function () {
    expect(ColorFactory::hex(null))->toBeNull()
        ->and(ColorFactory::hex(''))->toBeNull()
        ->and(ColorFactory::hex('notahex'))->toBeNull();
});

it('normalizes hex case and shorthand', function () {
    expect(ColorFactory::normalizeHex('#ABC'))->toBe('#aabbcc')
        ->and(ColorFactory::normalizeHex('DDEEFF'))->toBe('#ddeeff');
});
