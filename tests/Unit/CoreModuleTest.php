<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Vanadi\Filament\Support\ModuleAccess;
use Vanadi\Filament\Support\ModuleRegistry;
use Vanadi\Filament\Tests\Models\Company;
use Vanadi\Filament\Vanadi\CoreModule;

beforeEach(function (): void {
    Schema::create('companies', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });
});

it('describes the ERP core module and owns the settings panel', function (): void {
    $module = new CoreModule;
    $registry = new ModuleRegistry;
    $registry->register($module);

    expect($module->id())->toBe('core')
        ->and($module->label())->toBe('ERP')
        ->and($module->isSystem())->toBeTrue()
        ->and($module->panels())->toHaveKey('settings')
        ->and($registry->owningModuleIdForPanel('settings'))->toBe('core')
        ->and($registry->panelDefinitions()['settings']->brandName)->toBe('Settings');
});

it('treats the core module as always installed', function (): void {
    $company = Company::query()->create(['name' => 'Core Co']);

    expect(ModuleAccess::isInstalled($company, CoreModule::ID))->toBeTrue()
        ->and(ModuleAccess::isInstalled(null, CoreModule::ID))->toBeTrue()
        ->and(ModuleAccess::isInstalledForCurrentTenant(CoreModule::ID))->toBeTrue();
});
