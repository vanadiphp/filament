<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Presentation data for the Apps installer cards.
 *
 * Modules may optionally define icon(), logo(), description(), color() — all duck-typed.
 */
final class ModuleCard
{
    /** @var array<string, Heroicon> */
    private const DEFAULT_ICONS = [
        'account' => Heroicon::OutlinedBanknotes,
        'l10n-ke' => Heroicon::OutlinedMapPin,
        'etims' => Heroicon::OutlinedQrCode,
    ];

    /** @var array<string, string> CSS accent tokens (hex) */
    private const DEFAULT_COLORS = [
        'account' => '#2563EB',
        'l10n-ke' => '#0D9488',
        'etims' => '#F1511B',
    ];

    /**
     * @return array{
     *     id: string,
     *     label: string,
     *     installed: bool,
     *     depends_on: list<string>,
     *     description: string,
     *     icon: Heroicon|BackedEnum|string|null,
     *     logo: string|null,
     *     color: string,
     *     initials: string
     * }
     */
    public static function from(object $module, bool $installed): array
    {
        $id = $module->id();
        $label = $module->label();

        $logo = null;
        if (method_exists($module, 'logo')) {
            $value = $module->logo();
            $logo = is_string($value) && $value !== '' ? $value : null;
        }

        $icon = null;
        if (method_exists($module, 'icon')) {
            $value = $module->icon();
            if ($value instanceof Heroicon || $value instanceof BackedEnum || is_string($value)) {
                $icon = $value;
            }
        }
        $icon ??= self::DEFAULT_ICONS[$id] ?? Heroicon::OutlinedCube;

        $color = self::DEFAULT_COLORS[$id] ?? '#F1511B';
        if (method_exists($module, 'color')) {
            $value = $module->color();
            if (is_string($value) && $value !== '') {
                $color = $value;
            }
        }

        $description = 'Enable or disable this app for the current company.';
        if (method_exists($module, 'description')) {
            $value = $module->description();
            if (is_string($value) && $value !== '') {
                $description = $value;
            } elseif ($value instanceof Htmlable) {
                $description = $value->toHtml();
            }
        }

        $initials = mb_strtoupper(mb_substr(preg_replace('/[^A-Za-z0-9]+/', '', $label) ?: $id, 0, 2));

        return [
            'id' => $id,
            'label' => $label,
            'installed' => $installed,
            'depends_on' => $module->dependsOn(),
            'description' => $description,
            'icon' => $icon,
            'logo' => $logo,
            'color' => $color,
            'initials' => $initials,
        ];
    }
}
