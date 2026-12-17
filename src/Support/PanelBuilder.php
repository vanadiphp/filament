<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\PanelLauncher\PanelLauncherOptions;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Vanadi\Filament\Filament\Pages\AppsPage;
use Vanadi\Filament\Http\Middleware\EnsureOwningModuleInstalled;

final class PanelBuilder
{
    public function __construct(
        private readonly ModuleRegistry $registry,
    ) {}

    public function build(PanelDefinition $definition): Panel
    {
        $chromeConfig = array_merge(
            config('vanadi-filament.chrome', []),
            $definition->chrome ?? [],
        );

        $panel = Panel::make()
            ->id($definition->id)
            ->path($definition->path)
            ->login()
            ->brandName($definition->brandName)
            ->colors([
                'primary' => $definition->resolvedAccent(),
            ])
            ->launcher(fn (PanelLauncherOptions $launcher) => $launcher
                ->icon($definition->resolvedIcon())
                ->accent($definition->resolvedAccent())
                ->sort($definition->sort)
                ->hidden(fn (): bool => ! ModuleAccess::isInstalledForCurrentTenant($definition->owningModuleId))
            )
            ->plugin($this->makeChromePlugin($chromeConfig))
            ->plugins($this->registry->pluginsFor($definition->id))
            ->pages([
                Dashboard::class,
                AppsPage::class,
            ])
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                EnsureOwningModuleInstalled::class.':'.$definition->owningModuleId,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);

        if ($definition->configure !== null) {
            ($definition->configure)($panel);
        }

        return $panel;
    }

    /**
     * @param  array<string, mixed>  $chromeConfig
     */
    private function makeChromePlugin(array $chromeConfig): FilamentChromePlugin
    {
        $plugin = FilamentChromePlugin::make()
            ->navigationType(NavigationType::normalize($chromeConfig['navigation_type'] ?? 'app'))
            ->treeline((bool) ($chromeConfig['treeline'] ?? true));

        if (! empty($chromeConfig['primary'])) {
            $plugin->primary((string) $chromeConfig['primary']);
        }

        if (! empty($chromeConfig['accent'])) {
            $plugin->accent((string) $chromeConfig['accent']);
        }

        $theme = $chromeConfig['theme'] ?? null;
        if (is_string($theme) && class_exists($theme)) {
            $plugin->theme($theme::make());
        }

        $switcher = $chromeConfig['theme_switcher'] ?? [];
        if (is_array($switcher) && $switcher !== []) {
            $plugin->themeSwitcher($switcher);
        }

        return $plugin;
    }
}
