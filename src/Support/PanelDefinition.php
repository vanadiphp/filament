<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use BackedEnum;
use Closure;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;

final class PanelDefinition
{
    /**
     * @param  array<string, mixed>|string|null  $accent
     * @param  array<string, mixed>|null  $chrome  Overrides for vanadi-filament.chrome
     */
    public function __construct(
        public string $id,
        public string $path,
        public string $brandName,
        public string $owningModuleId,
        public int $sort = 100,
        public Heroicon|BackedEnum|string|null $icon = null,
        public array|string|null $accent = null,
        public ?array $chrome = null,
        public ?Closure $configure = null,
    ) {}

    /**
     * @param  array<string, mixed>  $overrides
     */
    public function withConfigOverrides(array $overrides): self
    {
        return new self(
            id: $this->id,
            path: (string) ($overrides['path'] ?? $this->path),
            brandName: (string) ($overrides['brand'] ?? $this->brandName),
            owningModuleId: $this->owningModuleId,
            sort: (int) ($overrides['sort'] ?? $this->sort),
            icon: $this->icon,
            accent: $overrides['accent'] ?? $this->accent,
            chrome: $this->chrome,
            configure: $this->configure,
        );
    }

    public function resolvedAccent(): array|string
    {
        return $this->accent ?? Color::Blue;
    }

    public function resolvedIcon(): Heroicon|BackedEnum|string
    {
        return $this->icon ?? Heroicon::OutlinedBanknotes;
    }
}
