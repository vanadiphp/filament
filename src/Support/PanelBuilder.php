<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Support\ThemeSwitcher;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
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
use Vanadi\Filament\VanadiManager;

final class PanelBuilder
{
    public function __construct(
        private readonly ModuleRegistry $registry,
        private readonly ?VanadiManager $vanadi = null,
    ) {}

    public function build(PanelDefinition $definition): Panel
    {
        $chromeConfig = ($this->vanadi ?? app(VanadiManager::class))
            ->resolveChromeConfig($definition->id, $definition->chrome);

        $isSettingsPanel = $definition->id === 'settings';

        $panel = Panel::make()
            ->id($definition->id)
            ->path($definition->path)
            ->login()
            ->brandName($definition->brandName)
            ->colors([
                'primary' => $definition->resolvedAccent(),
            ])
            // Domain plugins register their own groups (Accounting, eTIMS, Kenya).
            // Apps lives only on the ERP Settings panel — not under Accounting.
            ->launcher(fn (PanelLauncherOptions $launcher) => $launcher
                ->icon($definition->resolvedIcon())
                ->accent($definition->resolvedAccent())
                ->sort($definition->sort)
                ->hidden(fn (): bool => ! ModuleAccess::isInstalledForCurrentTenant($definition->owningModuleId))
            )
            ->plugin($this->makeChromePlugin($chromeConfig))
            ->plugins($this->registry->pluginsFor($definition->id))
            ->pages($isSettingsPanel
                ? [AppsPage::class]
                : [Dashboard::class])
            ->widgets($isSettingsPanel
                ? []
                : [AccountWidget::class])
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
            ->theme((isset($chromeConfig['theme']) && is_string($chromeConfig['theme']) && class_exists($chromeConfig['theme']))
                ? $chromeConfig['theme']::make()
                : ShamarTheme::make());
        if (array_key_exists('navigation_type', $chromeConfig) && $chromeConfig['navigation_type'] !== null) {
            $plugin->navigationType(NavigationType::normalize($chromeConfig['navigation_type']));
        }

        if (array_key_exists('side_nav_mode', $chromeConfig) && $chromeConfig['side_nav_mode'] !== null) {
            $plugin->sideNavMode(SideNavMode::normalize($chromeConfig['side_nav_mode']));
        }

        if (array_key_exists('treeline', $chromeConfig) && $chromeConfig['treeline'] !== null) {
            $plugin->treeline((bool) $chromeConfig['treeline']);
        }

        if (! empty($chromeConfig['primary'])) {
            $plugin->primary((string) $chromeConfig['primary']);
        }

        if (! empty($chromeConfig['accent'])) {
            $plugin->accent((string) $chromeConfig['accent']);
        }

        if (array_key_exists('theme_switcher', $chromeConfig)) {
            $switcher = $chromeConfig['theme_switcher'];
            if ($switcher === false) {
                $plugin->themeSwitcher(false);
            } elseif (is_array($switcher) && $switcher !== []) {
                $plugin->themeSwitcher($switcher);
            }
        } else {
            $plugin->themeSwitcher(ThemeSwitcher::BUNDLED_THEMES);
        }

        return $plugin;
    }
}
