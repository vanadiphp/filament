<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

/**
 * Domain resources call this with class_exists so they stay optional vs vanadiphp/filament.
 */
final class NavigationGate
{
    public static function allows(string $moduleId): bool
    {
        return ModuleAccess::isInstalledForCurrentTenant($moduleId);
    }
}
