<?php

declare(strict_types=1);

namespace Vanadi\Filament\Tests;

use Coolsam\FilamentChrome\FilamentChromeServiceProvider;
use Coolsam\PanelLauncher\PanelLauncherServiceProvider;
use Filament\FilamentServiceProvider;
use Livewire\LivewireServiceProvider;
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
            LivewireServiceProvider::class,
            FilamentServiceProvider::class,
            PanelLauncherServiceProvider::class,
            FilamentChromeServiceProvider::class,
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
