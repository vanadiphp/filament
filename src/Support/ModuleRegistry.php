<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use Filament\Contracts\Plugin;
use Vanadi\Filament\Contracts\VanadiModule;

final class ModuleRegistry
{
    /** @var array<string, VanadiModule> */
    private array $modules = [];

    /** @var array<string, true> */
    private array $registeredPanelIds = [];

    public function register(VanadiModule $module): void
    {
        $this->modules[$module->id()] = $module;
    }

    public function has(string $moduleId): bool
    {
        return isset($this->modules[$moduleId]);
    }

    public function get(string $moduleId): ?VanadiModule
    {
        return $this->modules[$moduleId] ?? null;
    }

    /**
     * @return array<string, VanadiModule>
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
                $overrides = config('vanadi-filament.panels.'.$id, []);
                $panels[$id] = $definition->withConfigOverrides(is_array($overrides) ? $overrides : []);
            }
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
}
