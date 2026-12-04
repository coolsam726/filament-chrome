<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Artisan;

function publishedLangPath(string $path = ''): string
{
    return lang_path('vendor/filament-chrome' . ($path === '' ? '' : "/{$path}"));
}

function cleanInstallArtifacts(): void
{
    $files = new Filesystem;

    $files->deleteDirectory(publishedLangPath());
    $files->deleteDirectory(public_path('css/coolsam/filament-chrome'));
    $files->deleteDirectory(public_path('js/coolsam/filament-chrome'));
}

beforeEach(fn () => cleanInstallArtifacts());
afterEach(fn () => cleanInstallArtifacts());

it('registers the filament-chrome:install command', function (): void {
    $commands = Artisan::all();

    expect($commands)->toHaveKey('filament-chrome:install')
        ->and($commands['filament-chrome:install']->isHidden())->toBeFalse()
        ->and($commands['filament-chrome:install']->getDefinition()->hasOption('without-translations'))->toBeTrue()
        ->and($commands['filament-chrome:install']->getDefinition()->hasOption('force'))->toBeTrue();
});

it('publishes the translations to the app lang path', function (): void {
    $this->artisan('filament-chrome:install')
        ->expectsOutputToContain('filament-chrome has been installed!')
        ->expectsOutputToContain('FilamentChromePlugin::make()')
        ->assertSuccessful();

    foreach (['ar', 'de', 'en', 'es', 'fr', 'pt_BR', 'sw', 'zh_CN'] as $locale) {
        expect(publishedLangPath("{$locale}/navigation.php"))->toBeFile();
    }

    expect(publishedLangPath('en/theme-switcher.php'))->toBeFile()
        ->and(publishedLangPath('en/themes.php'))->toBeFile();
});

it('installs the compiled assets with filament:assets', function (): void {
    $this->artisan('filament-chrome:install', ['--without-translations' => true])->assertSuccessful();

    expect(public_path('css/coolsam/filament-chrome/filament-chrome-harbor.css'))->toBeFile()
        ->and(public_path('js/coolsam/filament-chrome/filament-chrome-nav.js'))->toBeFile();
});

it('skips the translations with --without-translations', function (): void {
    $this->artisan('filament-chrome:install', ['--without-translations' => true])->assertSuccessful();

    expect(publishedLangPath())->not->toBeDirectory();
});

it('keeps existing lang files unless --force is passed', function (): void {
    $this->artisan('filament-chrome:install')->assertSuccessful();

    $file = publishedLangPath('en/navigation.php');
    file_put_contents($file, "<?php\n\nreturn ['customised' => true];\n");

    $this->artisan('filament-chrome:install')->assertSuccessful();

    expect(file_get_contents($file))->toContain('customised');

    $this->artisan('filament-chrome:install', ['--force' => true])->assertSuccessful();

    expect(file_get_contents($file))->not->toContain('customised')
        ->and(file_get_contents($file))->toBe(file_get_contents(dirname(__DIR__, 2) . '/resources/lang/en/navigation.php'));
});

it('publishes translations under the documented tag', function (): void {
    $this->artisan('vendor:publish', ['--tag' => 'filament-chrome-translations'])->assertSuccessful();

    expect(publishedLangPath('en/navigation.php'))->toBeFile();
});
