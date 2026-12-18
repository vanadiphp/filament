<?php

declare(strict_types=1);

namespace Vanadi\Filament\Support;

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\Enums\SideNavMode;
use Coolsam\FilamentChrome\Support\ThemeSwitcher;
use Coolsam\FilamentChrome\Themes\ChromeTheme;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Vanadi\Filament\Vanadi;

/**
 * Fluent Filament Chrome options for Vanadi-owned panels.
 *
 * Apply globally via {@see Vanadi::configure()} or per panel
 * with {@see VanadiManager::panel()}.
 */
final class ChromeOptions
{
    /** @var array<string, mixed> */
    private array $overrides = [];

    /**
     * @param  class-string<ChromeTheme>|ChromeTheme  $theme
     */
    public function theme(string|ChromeTheme $theme): static
    {
        $this->overrides['theme'] = $theme instanceof ChromeTheme
            ? $theme::class
            : $theme;

        return $this;
    }

    public function shamar(): static
    {
        return $this->theme(ShamarTheme::class);
    }

    public function navigationType(NavigationType|string $type): static
    {
        $this->overrides['navigation_type'] = $type instanceof NavigationType
            ? $type->value
            : $type;

        return $this;
    }

    public function navigationTypeApp(): static
    {
        return $this->navigationType(NavigationType::App);
    }

    public function navigationTypeAppInverse(): static
    {
        return $this->navigationType(NavigationType::AppInverse);
    }

    public function navigationTypeSide(): static
    {
        return $this->navigationType(NavigationType::Side);
    }

    public function navigationTypeTop(): static
    {
        return $this->navigationType(NavigationType::Top);
    }

    /**
     * Clear an explicit navigation type so the active theme default applies
     * (Shamar → AppInverse).
     */
    public function navigationTypeFromTheme(): static
    {
        $this->overrides['navigation_type'] = null;

        return $this;
    }

    public function sideNavMode(SideNavMode|string $mode): static
    {
        $this->overrides['side_nav_mode'] = $mode instanceof SideNavMode
            ? $mode->value
            : $mode;

        return $this;
    }

    public function sideNavModeAccordion(): static
    {
        return $this->sideNavMode(SideNavMode::Accordion);
    }

    public function sideNavModeStatic(): static
    {
        return $this->sideNavMode(SideNavMode::Static);
    }

    public function treeline(bool $enabled = true): static
    {
        $this->overrides['treeline'] = $enabled;

        return $this;
    }

    public function primary(?string $color): static
    {
        $this->overrides['primary'] = $color;

        return $this;
    }

    public function accent(?string $color): static
    {
        $this->overrides['accent'] = $color;

        return $this;
    }

    /**
     * @param  false|array<int|class-string<ChromeTheme>, mixed>  $themes
     */
    public function themeSwitcher(false|array $themes = ThemeSwitcher::BUNDLED_THEMES): static
    {
        $this->overrides['theme_switcher'] = $themes;

        return $this;
    }

    /** Offer every theme shipped with coolsam/filament-chrome. */
    public function allThemes(): static
    {
        return $this->themeSwitcher(ThemeSwitcher::BUNDLED_THEMES);
    }

    public function themeSwitcherDisabled(): static
    {
        return $this->themeSwitcher(false);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->overrides;
    }

    public function isEmpty(): bool
    {
        return $this->overrides === [];
    }
}
