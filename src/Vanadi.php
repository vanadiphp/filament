<?php

declare(strict_types=1);

namespace Vanadi\Filament;

use Vanadi\Filament\Contracts\VanadiModule;
use Vanadi\Filament\Support\ModuleRegistry;

final class Vanadi
{
    public static function register(VanadiModule $module): void
    {
        app(ModuleRegistry::class)->register($module);
    }

    public static function modules(): ModuleRegistry
    {
        return app(ModuleRegistry::class);
    }
}
