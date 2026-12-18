<?php

declare(strict_types=1);

namespace Vanadi\Filament;

use Closure;
use Vanadi\Filament\Support\ChromeOptions;
use Vanadi\Filament\Support\ModuleRegistry;

final class Vanadi
{
    public static function register(object $module): void
    {
        app(ModuleRegistry::class)->register($module);
    }

    public static function modules(): ModuleRegistry
    {
        return app(ModuleRegistry::class);
    }

    /**
     * Fluent core configuration (chrome theme, nav, colors, per-panel overrides).
     *
     * Call from a service provider `register()` / early `boot()` so options apply
     * before Vanadi panels are built:
     *
     * ```php
     * Vanadi::configure()
     *     ->shamar()
     *     ->themeSwitcher([ShamarTheme::class, SoftFloatingTheme::class])
     *     ->panel('accounting', fn (ChromeOptions $chrome) => $chrome
     *         ->navigationTypeApp()
     *     );
     * ```
     *
     * @param  (Closure(VanadiManager): mixed)|null  $callback
     */
    public static function configure(?Closure $callback = null): VanadiManager
    {
        $manager = app(VanadiManager::class);

        if ($callback !== null) {
            $callback($manager);
        }

        return $manager;
    }

    public static function manager(): VanadiManager
    {
        return app(VanadiManager::class);
    }

    /** Global chrome options (same as {@see VanadiManager::chrome()}). */
    public static function chrome(): ChromeOptions
    {
        return self::manager()->chrome();
    }
}
