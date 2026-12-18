<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Vanadi\Filament\Support\ModuleAccess;
use Vanadi\Filament\Support\NavigationGate;
use Vanadi\Filament\Tests\Models\Company;

beforeEach(function (): void {
    Schema::create('companies', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });
});

it('delegates allows() to ModuleAccess for the current tenant', function (): void {
    // No Filament tenant → ModuleAccess treats modules as installed (dev-friendly).
    expect(NavigationGate::allows('etims'))->toBeTrue();

    $company = Company::query()->create(['name' => 'Gate Co']);
    ModuleAccess::install($company, 'account');

    expect(ModuleAccess::isInstalled($company, 'etims'))->toBeFalse()
        ->and(ModuleAccess::isInstalled($company, 'account'))->toBeTrue()
        ->and(NavigationGate::allows('account'))->toBeTrue();
});
