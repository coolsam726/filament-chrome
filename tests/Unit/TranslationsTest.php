<?php

declare(strict_types=1);

use Illuminate\Support\Arr;

function langPath(string $path = ''): string
{
    return dirname(__DIR__, 2) . '/resources/lang' . ($path === '' ? '' : "/{$path}");
}

/**
 * @return array<string, array{string, string}>
 */
function translationFiles(): array
{
    $cases = [];

    foreach (glob(langPath('*'), GLOB_ONLYDIR) as $localeDir) {
        $locale = basename($localeDir);

        if ($locale === 'en') {
            continue;
        }

        foreach (glob(langPath('en/*.php')) as $file) {
            $group = basename($file, '.php');
            $cases["{$locale}/{$group}"] = [$locale, $group];
        }
    }

    return $cases;
}

it('only uses keys that exist in English and keeps placeholders', function (string $locale, string $group) {
    $english = Arr::dot(require langPath("en/{$group}.php"));
    $translated = Arr::dot(require langPath("{$locale}/{$group}.php"));

    expect(array_diff_key($translated, $english))->toBe([]);

    if ($group !== 'themes') {
        expect(array_keys($translated))->toEqualCanonicalizing(array_keys($english));
    }

    foreach ($translated as $key => $line) {
        preg_match_all('/:[a-z_]+/', $english[$key], $placeholders);

        foreach ($placeholders[0] as $placeholder) {
            expect($line)->toContain($placeholder);
        }
    }
})->with(translationFiles());

it('loads the package translations for another locale', function () {
    app()->setLocale('fr');

    expect(__('filament-chrome::navigation.more'))->toBe('Plus')
        ->and(__('filament-chrome::themes.default'))->toBe('Par défaut')
        ->and(__('filament-chrome::themes.soft-floating'))->toBe('Soft Floating');
});
