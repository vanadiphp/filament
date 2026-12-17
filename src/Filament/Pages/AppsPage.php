<?php

declare(strict_types=1);

namespace Vanadi\Filament\Filament\Pages;

use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;
use Vanadi\Filament\Support\ModuleAccess;
use Vanadi\Filament\Support\ModuleRegistry;

class AppsPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 100;

    protected static ?string $navigationLabel = 'Apps';

    protected static ?string $title = 'Apps';

    protected static ?string $slug = 'apps';

    protected string $view = 'vanadi-filament::apps';

    public static function getNavigationLabel(): string
    {
        return 'Apps';
    }

    /**
     * @return list<array{id: string, label: string, installed: bool, depends_on: list<string>}>
     */
    public function modules(): array
    {
        $company = ModuleAccess::currentCompany();
        $registry = app(ModuleRegistry::class);
        $rows = [];

        foreach ($registry->all() as $module) {
            $rows[] = [
                'id' => $module->id(),
                'label' => $module->label(),
                'installed' => ModuleAccess::isInstalled($company, $module->id()),
                'depends_on' => $module->dependsOn(),
            ];
        }

        return $rows;
    }

    public function installModule(string $moduleId): void
    {
        $company = ModuleAccess::currentCompany();

        if ($company === null) {
            Notification::make()->title('No company tenant')->danger()->send();

            return;
        }

        ModuleAccess::install($company, $moduleId);
        Notification::make()->title("Installed {$moduleId}")->success()->send();
    }

    public function uninstallModule(string $moduleId): void
    {
        $company = ModuleAccess::currentCompany();

        if ($company === null) {
            Notification::make()->title('No company tenant')->danger()->send();

            return;
        }

        ModuleAccess::uninstall($company, $moduleId);
        Notification::make()->title("Uninstalled {$moduleId}")->success()->send();
    }
}
