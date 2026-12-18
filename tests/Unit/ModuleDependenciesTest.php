<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Vanadi\Filament\Support\ModuleAccess;
use Vanadi\Filament\Support\ModuleDependencies;
use Vanadi\Filament\Support\ModuleRegistry;
use Vanadi\Filament\Tests\Models\Company;

beforeEach(function (): void {
    Schema::create('companies', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });

    $this->registry = new ModuleRegistry;
    $this->registry->register(fakeModule('account', []));
    $this->registry->register(fakeModule('l10n-ke', ['account']));
    $this->registry->register(fakeModule('etims', ['account', 'l10n-ke']));
});

function fakeModule(string $id, array $dependsOn): object
{
    return new class($id, $dependsOn)
    {
        public function __construct(private string $id, private array $dependsOn) {}

        public function id(): string
        {
            return $this->id;
        }

        public function label(): string
        {
            return $this->id;
        }

        public function dependsOn(): array
        {
            return $this->dependsOn;
        }

        public function panels(): array
        {
            return [];
        }

        public function pluginsFor(string $panelId): array
        {
            return [];
        }

        public function resources(): array
        {
            return [];
        }
    };
}

it('detects installed dependents of a parent module', function (): void {
    $company = Company::query()->create(['name' => 'Deps Co']);
    ModuleAccess::install($company, 'l10n-ke');
    ModuleAccess::install($company, 'etims');

    $dependents = ModuleDependencies::installedDependentIds($this->registry, $company, 'account');

    expect($dependents)->toContain('l10n-ke')
        ->and($dependents)->toContain('etims');
});

it('blocks orphan detection when dependencies are missing', function (): void {
    $company = Company::query()->create(['name' => 'Orphan Co']);
    ModuleAccess::install($company, 'etims');
    ModuleAccess::uninstall($company, 'account');

    $etims = $this->registry->get('etims');

    expect(ModuleDependencies::isOrphaned($this->registry, $company, $etims))->toBeTrue();
});

it('orders cascade uninstall dependents before the parent', function (): void {
    $company = Company::query()->create(['name' => 'Cascade Co']);
    ModuleAccess::install($company, 'account');
    ModuleAccess::install($company, 'l10n-ke');
    ModuleAccess::install($company, 'etims');

    $order = ModuleDependencies::cascadeUninstallOrder($this->registry, $company, 'account');

    expect($order)->toBe(['etims', 'l10n-ke', 'account']);
});

it('treats l10n-ke as blocking when etims is installed', function (): void {
    $company = Company::query()->create(['name' => 'Mid Co']);
    ModuleAccess::install($company, 'account');
    ModuleAccess::install($company, 'l10n-ke');
    ModuleAccess::install($company, 'etims');

    $dependents = ModuleDependencies::installedDependentIds($this->registry, $company, 'l10n-ke');

    expect($dependents)->toBe(['etims']);
});
