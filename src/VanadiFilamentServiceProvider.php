<?php

declare(strict_types=1);

namespace Vanadi\Filament;

use Filament\PanelRegistry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Vanadi\Filament\Events\RegisterVanadiModules;
use Vanadi\Filament\Support\ModuleAccess;
use Vanadi\Filament\Support\ModuleRegistry;
use Vanadi\Filament\Support\PanelBuilder;

class VanadiFilamentServiceProvider extends PackageServiceProvider
{
    protected bool $panelsRegistered = false;

    public function configurePackage(Package $package): void
    {
        $package
            ->name('vanadi-filament')
            ->hasConfigFile('vanadi-filament')
            ->hasViews()
            ->discoversMigrations()
            ->runsMigrations();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(ModuleRegistry::class);

        // Run when PanelRegistry is first resolved (Filament packageBooted), before routes load.
        $this->app->resolving(PanelRegistry::class, function (PanelRegistry $panelRegistry): void {
            $this->registerVanadiPanels($panelRegistry);
        });
    }

    public function packageBooted(): void
    {
        if (! config('vanadi-filament.enabled', true)) {
            return;
        }

        $this->registerCompanyCreatedHook();
    }

    protected function registerVanadiPanels(PanelRegistry $panelRegistry): void
    {
        if ($this->panelsRegistered || ! config('vanadi-filament.enabled', true)) {
            return;
        }

        $this->panelsRegistered = true;

        /** @var ModuleRegistry $moduleRegistry */
        $moduleRegistry = $this->app->make(ModuleRegistry::class);
        Event::dispatch(new RegisterVanadiModules($moduleRegistry));

        $builder = new PanelBuilder($moduleRegistry);

        foreach ($moduleRegistry->panelDefinitions() as $panelId => $definition) {
            if ($panelRegistry->get($panelId) !== null) {
                $moduleRegistry->markPanelRegistered($panelId);

                continue;
            }

            $panelRegistry->register($builder->build($definition));
            $moduleRegistry->markPanelRegistered($panelId);
        }
    }

    protected function registerCompanyCreatedHook(): void
    {
        $companyClass = config('vanadi-filament.company_model');

        if (! is_string($companyClass) || ! class_exists($companyClass)) {
            return;
        }

        if (! is_subclass_of($companyClass, Model::class)) {
            return;
        }

        $companyClass::created(function (Model $company): void {
            ModuleAccess::installDefaults($company);
        });
    }
}
