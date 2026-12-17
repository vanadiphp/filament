<?php

declare(strict_types=1);

namespace Vanadi\Filament\Listeners;

use Illuminate\Database\Eloquent\Model;
use Vanadi\Filament\Support\ModuleAccess;

final class InstallDefaultModulesOnCompanyCreated
{
    public function handle(Model $company): void
    {
        ModuleAccess::installDefaults($company);
    }
}
