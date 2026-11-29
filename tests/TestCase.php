<?php

declare(strict_types=1);

namespace Coolsam\FilamentChrome\Tests;

use Coolsam\FilamentChrome\FilamentChromeServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            FilamentChromeServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app): void
    {
        config()->set('database.default', 'testing');
    }
}
