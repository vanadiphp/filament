<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Vanadi\Filament\Enums\ModuleState;
use Vanadi\Filament\Models\CompanyModule;
use Vanadi\Filament\Vanadi\CoreModule;

final class ModuleAccess
{
    public static function companyModel(): ?string
    {
        $model = config('vanadi-filament.company_model');

        return is_string($model) && class_exists($model) ? $model : null;
    }

    public static function isInstalled(?Model $company, string $moduleId): bool
    {
        // ERP shell is always available — Settings/Apps are not tenant-gated apps.
        if ($moduleId === CoreModule::ID) {
            return true;
        }

        if ($company === null) {
            return true;
        }

        $row = CompanyModule::query()
            ->where('company_id', $company->getKey())
            ->where('module_id', $moduleId)
            ->first();

        if ($row === null) {
            return false;
        }

        return $row->state === ModuleState::Installed;
    }

    public static function isInstalledForCurrentTenant(string $moduleId): bool
    {
        $company = self::currentCompany();

        return self::isInstalled($company, $moduleId);
    }

    public static function install(Model $company, string $moduleId): CompanyModule
    {
        return CompanyModule::query()->updateOrCreate(
            [
                'company_id' => $company->getKey(),
                'module_id' => $moduleId,
            ],
            ['state' => ModuleState::Installed],
        );
    }

    public static function uninstall(Model $company, string $moduleId): CompanyModule
    {
        return CompanyModule::query()->updateOrCreate(
            [
                'company_id' => $company->getKey(),
                'module_id' => $moduleId,
            ],
            ['state' => ModuleState::Uninstalled],
        );
    }

    /**
     * @return list<string>
     */
    public static function defaultInstalled(): array
    {
        $defaults = config('vanadi-filament.modules.default_installed', ['account']);

        return is_array($defaults) ? array_values(array_map('strval', $defaults)) : ['account'];
    }

    public static function installDefaults(Model $company): void
    {
        foreach (self::defaultInstalled() as $moduleId) {
            self::install($company, $moduleId);
        }
    }

    public static function currentCompany(): ?Model
    {
        if (! class_exists(Filament::class)) {
            return null;
        }

        $tenant = Filament::getTenant();
        $companyClass = self::companyModel();

        if ($tenant === null || $companyClass === null) {
            return null;
        }

        return $tenant instanceof $companyClass ? $tenant : null;
    }
}
