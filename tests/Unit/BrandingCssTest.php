<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Support\BrandingCss;

it('returns empty css when no dark overrides are set', function () {
    expect(BrandingCss::build())->toBe('')
        ->and(BrandingCss::build(darkPrimary: null, darkAccent: ''))->toBe('')
        ->and(BrandingCss::darkOverrides())->toBe('');
});

it('emits dark primary override only when set', function () {
    $css = BrandingCss::build(darkPrimary: '#C9A57B');

    expect($css)->toContain('.dark')
        ->and($css)->toContain('--primary-500: #c9a57b')
        ->and($css)->toContain('--primary-400:')
        ->and($css)->toContain('--primary-600:')
        ->and($css)->not->toContain('--fi-chrome-accent');
});

it('emits accent and gray dark overrides when set', function () {
    $css = BrandingCss::build(darkAccent: '8FCBD6', darkGray: '#64748B');

    expect($css)->toContain('--fi-chrome-accent: #8fcbd6')
        ->and($css)->toContain('--gray-500: #64748b')
        ->and($css)->toContain('--gray-950:');
});

it('normalizes hex colors', function () {
    expect(BrandingCss::normalizeHex('abc'))->toBe('#aabbcc')
        ->and(BrandingCss::normalizeHex('#DDEEFF'))->toBe('#ddeeff')
        ->and(BrandingCss::normalizeHex('def'))->toBe('#ddeeff');
});
