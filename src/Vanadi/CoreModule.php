<?php

declare(strict_types=1);

namespace Vanadi\Filament\Vanadi;

use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Vanadi\Filament\Support\PanelDefinition;

/**
 * ERP shell module owned by vanadiphp/filament.
 * Registers the Settings panel (Apps installer) — not part of Accounting.
 */
final class CoreModule
{
    public const ID = 'core';

    public function id(): string
    {
        return self::ID;
    }

    public function label(): string
    {
        return 'ERP';
    }

    public function description(): string
    {
        return 'Core ERP shell: Settings panel and company Apps installer.';
    }

    public function icon(): string
    {
        return 'heroicon-o-cog-6-tooth';
    }

    public function color(): string
    {
        return '#475569';
    }

    /**
     * System modules are always installed and are hidden from the Apps grid.
     */
    public function isSystem(): bool
    {
        return true;
    }

    /**
     * @return list<string>
     */
    public function dependsOn(): array
    {
        return [];
    }

    /**
     * @return array<string, PanelDefinition>
     */
    public function panels(): array
    {
        return [
            'settings' => new PanelDefinition(
                id: 'settings',
                path: 'settings',
                brandName: 'Settings',
                owningModuleId: self::ID,
                sort: 10,
                icon: Heroicon::OutlinedCog6Tooth,
                accent: Color::Slate,
            ),
        ];
    }

    /**
     * @return list<object>
     */
    public function pluginsFor(string $panelId): array
    {
        return [];
    }

    /**
     * @return list<class-string>
     */
    public function resources(): array
    {
        return [];
    }
}
