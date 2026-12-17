<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use Filament\Contracts\Plugin;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use InvalidArgumentException;

final class ModuleRegistry
{
    /** @var array<string, object> */
    private array $modules = [];

    /** @var array<string, true> */
    private array $registeredPanelIds = [];

    public function register(object $module): void
    {
        foreach (['id', 'label', 'dependsOn', 'panels', 'pluginsFor', 'resources'] as $method) {
            if (! method_exists($module, $method)) {
                throw new InvalidArgumentException('Vanadi module must implement '.$method.'().');
            }
        }

        $this->modules[$module->id()] = $module;
    }

    public function has(string $moduleId): bool
    {
        return isset($this->modules[$moduleId]);
    }

    public function get(string $moduleId): ?object
    {
        return $this->modules[$moduleId] ?? null;
    }

    /**
     * @return array<string, object>
     */
    public function all(): array
    {
        return $this->modules;
    }

    /**
     * @return array<string, PanelDefinition>
     */
    public function panelDefinitions(): array
    {
        $panels = [];

        foreach ($this->modules as $module) {
            foreach ($module->panels() as $id => $definition) {
                $panels[$id] = $this->normalizePanelDefinition((string) $id, $definition, $module->id());
            }
        }

        foreach ($panels as $id => $definition) {
            $overrides = config('vanadi-filament.panels.'.$id, []);
            $panels[$id] = $definition->withConfigOverrides(is_array($overrides) ? $overrides : []);
        }

        return $panels;
    }

    /**
     * @return list<Plugin>
     */
    public function pluginsFor(string $panelId): array
    {
        $plugins = [];

        foreach ($this->modules as $module) {
            foreach ($module->pluginsFor($panelId) as $plugin) {
                $plugins[] = $plugin;
            }
        }

        return $plugins;
    }

    public function owningModuleIdForPanel(string $panelId): ?string
    {
        foreach ($this->panelDefinitions() as $id => $definition) {
            if ($id === $panelId) {
                return $definition->owningModuleId;
            }
        }

        return null;
    }

    /**
     * @return array<class-string, string> resource class => module id
     */
    public function resourceModuleMap(): array
    {
        $map = [];

        foreach ($this->modules as $module) {
            foreach ($module->resources() as $resource) {
                $map[$resource] = $module->id();
            }
        }

        return $map;
    }

    public function markPanelRegistered(string $panelId): void
    {
        $this->registeredPanelIds[$panelId] = true;
    }

    public function wasPanelRegistered(string $panelId): bool
    {
        return isset($this->registeredPanelIds[$panelId]);
    }

    private function normalizePanelDefinition(string $id, mixed $definition, string $moduleId): PanelDefinition
    {
        if ($definition instanceof PanelDefinition) {
            return $definition;
        }

        if (! is_array($definition)) {
            throw new InvalidArgumentException("Panel [{$id}] must be a PanelDefinition or array.");
        }

        $icon = $definition['icon'] ?? Heroicon::OutlinedBanknotes;
        if (is_string($icon) && $icon === 'banknotes') {
            $icon = Heroicon::OutlinedBanknotes;
        }

        $accent = $definition['accent'] ?? Color::Blue;
        if (is_string($accent) && $accent === 'blue') {
            $accent = Color::Blue;
        }

        return new PanelDefinition(
            id: $id,
            path: (string) ($definition['path'] ?? $id),
            brandName: (string) ($definition['brandName'] ?? $definition['brand'] ?? $id),
            owningModuleId: (string) ($definition['owningModuleId'] ?? $moduleId),
            sort: (int) ($definition['sort'] ?? 100),
            icon: $icon,
            accent: $accent,
            chrome: is_array($definition['chrome'] ?? null) ? $definition['chrome'] : null,
        );
    }
}
