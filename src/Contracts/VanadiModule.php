<?php

declare(strict_types=1);

namespace Vanadi\Filament\Contracts;

use Filament\Contracts\Plugin;
use Vanadi\Filament\Support\PanelDefinition;

interface VanadiModule
{
    public function id(): string;

    public function label(): string;

    /**
     * Module ids that should be installed before this one (documented; cascade later).
     *
     * @return list<string>
     */
    public function dependsOn(): array;

    /**
     * Panels this module owns (empty if it only contributes plugins).
     *
     * @return array<string, PanelDefinition>
     */
    public function panels(): array;

    /**
     * @return list<Plugin>
     */
    public function pluginsFor(string $panelId): array;

    /**
     * Resource classes gated by this module's install state (optional).
     *
     * @return list<class-string>
     */
    public function resources(): array;
}
