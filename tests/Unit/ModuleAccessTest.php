<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Vanadi\Filament\Enums\ModuleState;
use Vanadi\Filament\Support\ModuleAccess;
use Vanadi\Filament\Tests\Models\Company;

beforeEach(function (): void {
    Schema::create('companies', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });
});

it('treats missing company_module rows as not installed', function (): void {
    $company = Company::query()->create(['name' => 'Acme']);

    expect(ModuleAccess::isInstalled($company, 'etims'))->toBeFalse()
        ->and(ModuleAccess::isInstalled(null, 'etims'))->toBeTrue();
});

it('installs and uninstalls modules per company', function (): void {
    $company = Company::query()->create(['name' => 'Acme']);

    ModuleAccess::install($company, 'account');
    expect(ModuleAccess::isInstalled($company, 'account'))->toBeTrue();

    ModuleAccess::uninstall($company, 'account');
    expect(ModuleAccess::isInstalled($company, 'account'))->toBeFalse();
});

it('installs default modules for a company', function (): void {
    $company = Company::query()->create(['name' => 'Defaults Co']);
    ModuleAccess::installDefaults($company);

    expect(ModuleAccess::isInstalled($company, 'account'))->toBeTrue()
        ->and(ModuleAccess::isInstalled($company, 'etims'))->toBeFalse();
});

it('stores installed state enum', function (): void {
    $company = Company::query()->create(['name' => 'Enum Co']);
    $row = ModuleAccess::install($company, 'l10n-ke');

    expect($row->state)->toBe(ModuleState::Installed);
});
