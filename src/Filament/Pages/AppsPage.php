<?php

declare(strict_types=1);

namespace Vanadi\Filament\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use UnitEnum;
use Vanadi\Filament\Support\ModuleAccess;
use Vanadi\Filament\Support\ModuleCard;
use Vanadi\Filament\Support\ModuleDependencies;
use Vanadi\Filament\Support\ModuleRegistry;

class AppsPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = null;

    /** Settings panel home — mirrors Filament Dashboard's root path. */
    protected static string $routePath = '/';

    protected static ?int $navigationSort = -2;

    protected static ?string $navigationLabel = 'Apps';

    protected static ?string $title = 'Apps';

    protected static ?string $slug = 'apps';

    protected string $view = 'vanadi-filament::apps';

    /** @var 'grid'|'tiles'|'list' */
    public string $appsLayout = 'grid';

    public function mount(): void
    {
        $configured = config('vanadi-filament.apps.layout', 'grid');
        $this->appsLayout = in_array($configured, ['grid', 'tiles', 'list'], true)
            ? $configured
            : 'grid';
    }

    public static function getNavigationLabel(): string
    {
        return 'Apps';
    }

    public static function getRoutePath(Panel $panel): string
    {
        return static::$routePath;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function modules(): array
    {
        $company = ModuleAccess::currentCompany();
        $registry = app(ModuleRegistry::class);
        $rows = [];

        foreach ($registry->all() as $module) {
            if (method_exists($module, 'isSystem') && $module->isSystem()) {
                continue;
            }

            $installed = ModuleAccess::isInstalled($company, $module->id());
            $dependentIds = $installed
                ? ModuleDependencies::installedDependentIds($registry, $company, $module->id())
                : [];

            $rows[] = [
                ...ModuleCard::from($module, $installed),
                'orphaned' => ModuleDependencies::isOrphaned($registry, $company, $module),
                'installed_dependents' => $dependentIds,
                'installed_dependent_labels' => ModuleDependencies::labelsFor($registry, $dependentIds),
            ];
        }

        return $rows;
    }

    public function setAppsLayout(string $layout): void
    {
        if (! in_array($layout, ['grid', 'tiles', 'list'], true)) {
            return;
        }

        $this->appsLayout = $layout;
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('layoutGrid')
                ->label('Grid')
                ->icon(Heroicon::OutlinedSquares2x2)
                ->color(fn (): string => $this->appsLayout === 'grid' ? 'primary' : 'gray')
                ->action(fn () => $this->setAppsLayout('grid')),
            Action::make('layoutTiles')
                ->label('Tiles')
                ->icon(Heroicon::OutlinedRectangleGroup)
                ->color(fn (): string => $this->appsLayout === 'tiles' ? 'primary' : 'gray')
                ->action(fn () => $this->setAppsLayout('tiles')),
            Action::make('layoutList')
                ->label('List')
                ->icon(Heroicon::OutlinedBars3)
                ->color(fn (): string => $this->appsLayout === 'list' ? 'primary' : 'gray')
                ->action(fn () => $this->setAppsLayout('list')),
        ];
    }

    public function installModule(string $moduleId): void
    {
        $company = ModuleAccess::currentCompany();

        if ($company === null) {
            Notification::make()->title('No company tenant')->danger()->send();

            return;
        }

        $module = app(ModuleRegistry::class)->get($moduleId);

        if ($module !== null && method_exists($module, 'isSystem') && $module->isSystem()) {
            Notification::make()->title('System modules cannot be changed')->warning()->send();

            return;
        }

        if ($module !== null) {
            foreach ($module->dependsOn() as $dependencyId) {
                if (! ModuleAccess::isInstalled($company, $dependencyId)) {
                    ModuleAccess::install($company, $dependencyId);
                }
            }
        }

        ModuleAccess::install($company, $moduleId);
        Notification::make()->title("Installed {$moduleId}")->success()->send();

        $this->refreshAfterModuleChange();
    }

    public function uninstallModule(string $moduleId, bool $cascade = false): void
    {
        $company = ModuleAccess::currentCompany();

        if ($company === null) {
            Notification::make()->title('No company tenant')->danger()->send();

            return;
        }

        $registry = app(ModuleRegistry::class);
        $module = $registry->get($moduleId);

        if ($module !== null && method_exists($module, 'isSystem') && $module->isSystem()) {
            Notification::make()->title('System modules cannot be uninstalled')->warning()->send();

            return;
        }

        $dependentIds = ModuleDependencies::installedDependentIds($registry, $company, $moduleId);

        if ($dependentIds !== [] && ! $cascade) {
            $labels = ModuleDependencies::labelsFor($registry, $dependentIds);

            Notification::make()
                ->title('Cannot uninstall yet')
                ->body('These installed apps still depend on it: '.implode(', ', $labels).'. Uninstall them first, or use Uninstall all.')
                ->danger()
                ->send();

            return;
        }

        if ($cascade && $dependentIds !== []) {
            $order = ModuleDependencies::cascadeUninstallOrder($registry, $company, $moduleId);

            foreach ($order as $id) {
                ModuleAccess::uninstall($company, $id);
            }

            Notification::make()
                ->title("Uninstalled {$moduleId}")
                ->body('Also removed: '.implode(', ', array_filter($order, static fn (string $id): bool => $id !== $moduleId)))
                ->success()
                ->send();
        } else {
            ModuleAccess::uninstall($company, $moduleId);
            Notification::make()->title("Uninstalled {$moduleId}")->success()->send();
        }

        $this->refreshAfterModuleChange();
    }

    /**
     * Full reload so Chrome nav / launcher pick up ModuleAccess gates.
     */
    protected function refreshAfterModuleChange(): void
    {
        $url = static::getUrl(tenant: Filament::getTenant());

        $this->redirect($url, navigate: false);
    }
}
