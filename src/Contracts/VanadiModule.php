<?php

declare(strict_types=1);

namespace Vanadi\Filament\Contracts;

use Filament\Contracts\Plugin;
use Vanadi\Filament\Support\PanelDefinition;

/**
 * Optional contract for modules registered via RegisterVanadiModules.
 * Domain packages may duck-type the same methods without implementing this interface
 * so they stay installable without vanadiphp/filament.
 */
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

    /*
     * Optional Apps-card presentation (duck-typed; not required by this interface):
     * description(): string
     * icon(): Heroicon|BackedEnum|string
     * logo(): ?string   // image URL; wins over icon when set
     * color(): string   // accent hex for the card media chip
     * isSystem(): bool  // hide from Apps; always installed (ERP core)
     */

    /**
     * Panels this module owns (empty if it only contributes plugins).
     * Values may be PanelDefinition instances or array shapes normalized by ModuleRegistry.
     *
     * @return array<string, PanelDefinition|array<string, mixed>>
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
