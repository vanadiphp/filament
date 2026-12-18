<?php

declare(strict_types=1);

namespace Vanadi\Filament;

use Closure;
use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Support\ThemeSwitcher;
use Coolsam\FilamentChrome\Themes\ChromeTheme;
use Vanadi\Filament\Support\ChromeOptions;

/**
 * Fluent configuration root for vanadiphp/filament.
 *
 * Global chrome options apply to every Vanadi-built panel. Use {@see panel()}
 * to override a single panel (e.g. Accounting).
 */
final class VanadiManager
{
    private ChromeOptions $chrome;

    /** @var array<string, ChromeOptions> */
    private array $panels = [];

    public function __construct()
    {
        $this->chrome = new ChromeOptions;
    }

    public function chrome(): ChromeOptions
    {
        return $this->chrome;
    }

    /**
     * @param  class-string<ChromeTheme>|ChromeTheme  $theme
     */
    public function theme(string|ChromeTheme $theme): static
    {
        $this->chrome->theme($theme);

        return $this;
    }

    public function shamar(): static
    {
        $this->chrome->shamar();

        return $this;
    }

    public function navigationType(NavigationType|string $type): static
    {
        $this->chrome->navigationType($type);

        return $this;
    }

    public function navigationTypeApp(): static
    {
        $this->chrome->navigationTypeApp();

        return $this;
    }

    public function navigationTypeAppInverse(): static
    {
        $this->chrome->navigationTypeAppInverse();

        return $this;
    }

    public function navigationTypeSide(): static
    {
        $this->chrome->navigationTypeSide();

        return $this;
    }

    public function navigationTypeTop(): static
    {
        $this->chrome->navigationTypeTop();

        return $this;
    }

    public function navigationTypeFromTheme(): static
    {
        $this->chrome->navigationTypeFromTheme();

        return $this;
    }

    public function sideNavMode(SideNavMode|string $mode): static
    {
        $this->chrome->sideNavMode($mode);

        return $this;
    }

    public function sideNavModeAccordion(): static
    {
        $this->chrome->sideNavModeAccordion();

        return $this;
    }

    public function sideNavModeStatic(): static
    {
        $this->chrome->sideNavModeStatic();

        return $this;
    }

    public function treeline(bool $enabled = true): static
    {
        $this->chrome->treeline($enabled);

        return $this;
    }

    public function primary(?string $color): static
    {
        $this->chrome->primary($color);

        return $this;
    }

    public function accent(?string $color): static
    {
        $this->chrome->accent($color);

        return $this;
    }

    /**
     * @param  false|array<int|class-string<ChromeTheme>, mixed>  $themes
     */
    public function themeSwitcher(false|array $themes = ThemeSwitcher::BUNDLED_THEMES): static
    {
        $this->chrome->themeSwitcher($themes);

        return $this;
    }

    public function allThemes(): static
    {
        $this->chrome->allThemes();

        return $this;
    }

    public function themeSwitcherDisabled(): static
    {
        $this->chrome->themeSwitcherDisabled();

        return $this;
    }

    /**
     * Configure chrome for one panel id. With a closure, returns the manager for chaining.
     *
     * @param  (Closure(ChromeOptions): mixed)|null  $configure
     */
    public function panel(string $panelId, ?Closure $configure = null): static|ChromeOptions
    {
        $options = $this->panels[$panelId] ??= new ChromeOptions;

        if ($configure === null) {
            return $options;
        }

        $configure($options);

        return $this;
    }

    /**
     * Merge package config → global fluent → module panel chrome → per-panel fluent.
     *
     * @param  array<string, mixed>|null  $definitionChrome
     * @return array<string, mixed>
     */
    public function resolveChromeConfig(string $panelId, ?array $definitionChrome = null): array
    {
        $merged = array_replace(
            config('vanadi-filament.chrome', []) ?: [],
            $this->chrome->toArray(),
            $definitionChrome ?? [],
            ($this->panels[$panelId] ?? null)?->toArray() ?? [],
        );

        return $merged;
    }
}
