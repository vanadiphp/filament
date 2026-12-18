<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * Install/uninstall dependency rules for the Apps page.
 */
final class ModuleDependencies
{
    /**
     * Installed modules that declare a direct dependency on {@see $moduleId}.
     *
     * @return list<string>
     */
    public static function installedDependentIds(
        ModuleRegistry $registry,
        ?Model $company,
        string $moduleId,
    ): array {
        $dependents = [];

        foreach ($registry->all() as $module) {
            $id = $module->id();

            if ($id === $moduleId) {
                continue;
            }

            if (! ModuleAccess::isInstalled($company, $id)) {
                continue;
            }

            if (in_array($moduleId, $module->dependsOn(), true)) {
                $dependents[] = $id;
            }
        }

        return $dependents;
    }

    /**
     * Module is marked installed but a declared dependency is not.
     */
    public static function isOrphaned(ModuleRegistry $registry, ?Model $company, object $module): bool
    {
        if (! ModuleAccess::isInstalled($company, $module->id())) {
            return false;
        }

        foreach ($module->dependsOn() as $dependencyId) {
            if (! ModuleAccess::isInstalled($company, $dependencyId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Uninstall order for a cascade: dependents first (deepest first), then {@see $moduleId}.
     *
     * @return list<string>
     */
    public static function cascadeUninstallOrder(
        ModuleRegistry $registry,
        ?Model $company,
        string $moduleId,
    ): array {
        $targets = self::installedDependentIds($registry, $company, $moduleId);
        $targets[] = $moduleId;

        $order = [];
        $remaining = $targets;

        while ($remaining !== []) {
            $picked = self::pickDependentLeaf($registry, $remaining, $moduleId);

            if ($picked === null) {
                $picked = array_shift($remaining);
            } else {
                $remaining = array_values(array_filter(
                    $remaining,
                    static fn (string $id): bool => $id !== $picked,
                ));
            }

            if ($picked !== null) {
                $order[] = $picked;
            }
        }

        return $order;
    }

    /**
     * @param  list<string>  $remaining
     */
    private static function pickDependentLeaf(
        ModuleRegistry $registry,
        array $remaining,
        string $rootModuleId,
    ): ?string {
        foreach ($remaining as $id) {
            if (! self::hasInstalledDependentInSet($registry, $id, $remaining, $rootModuleId)) {
                return $id;
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $candidateSet
     */
    private static function hasInstalledDependentInSet(
        ModuleRegistry $registry,
        string $moduleId,
        array $candidateSet,
        string $rootModuleId,
    ): bool {
        foreach ($registry->all() as $other) {
            $otherId = $other->id();

            if ($otherId === $moduleId || ! in_array($otherId, $candidateSet, true)) {
                continue;
            }

            if (in_array($moduleId, $other->dependsOn(), true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>  $moduleIds
     * @return list<string>
     */
    public static function labelsFor(ModuleRegistry $registry, array $moduleIds): array
    {
        return array_map(
            static fn (string $id): string => $registry->get($id)?->label() ?? $id,
            $moduleIds,
        );
    }
}
