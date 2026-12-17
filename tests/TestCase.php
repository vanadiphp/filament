<?php

declare(strict_types=1);

namespace Vanadi\Filament\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Vanadi\Filament\Tests\Models\Company;
use Vanadi\Filament\VanadiFilamentServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    protected function getPackageProviders($app): array
    {
        return [
            VanadiFilamentServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $app['config']->set('vanadi-filament.company_model', Company::class);
    }
}
