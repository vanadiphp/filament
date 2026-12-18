<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Enums\NavigationType;
use Coolsam\FilamentChrome\FilamentChromePlugin;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Filament\Contracts\Plugin;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Vanadi\Filament\Filament\Pages\AppsPage;
use Vanadi\Filament\Support\ModuleRegistry;
use Vanadi\Filament\Support\PanelBuilder;
use Vanadi\Filament\Support\PanelDefinition;
use Vanadi\Filament\Vanadi;
use Vanadi\Filament\VanadiManager;

function fakeAccountModule(): object
{
    return new class
    {
        public function id(): string
        {
            return 'account';
        }

        public function label(): string
        {
            return 'Accounting';
        }

        public function dependsOn(): array
        {
            return [];
        }

        public function panels(): array
        {
            return [];
        }

        public function pluginsFor(string $panelId): array
        {
            if ($panelId !== 'accounting') {
                return [];
            }

            return [new class implements Plugin
            {
                public function getId(): string
                {
                    return 'fake-account';
                }

                public function register(Panel $panel): void {}

                public function boot(Panel $panel): void {}
            }];
        }

        public function resources(): array
        {
            return [];
        }
    };
}

it('defaults Vanadi panels to Shamar with theme navigation', function (): void {
    $registry = new ModuleRegistry;
    $registry->register(fakeAccountModule());

    $panel = (new PanelBuilder($registry, new VanadiManager))->build(new PanelDefinition(
        id: 'accounting',
        path: 'accounting',
        brandName: 'Accounting',
        owningModuleId: 'account',
        sort: 20,
    ));

    $chrome = collect($panel->getPlugins())->first(
        fn (Plugin $plugin): bool => $plugin instanceof FilamentChromePlugin,
    );

    expect($chrome)->toBeInstanceOf(FilamentChromePlugin::class)
        ->and($chrome->getConfiguredTheme())->toBeInstanceOf(ShamarTheme::class)
        ->and($chrome->getNavigationType())->toBe(NavigationType::AppInverse)
        ->and($chrome->hasThemeSwitcher())->toBeTrue()
        ->and(count($chrome->getThemeSwitcher()?->themes() ?? []))->toBeGreaterThanOrEqual(10);
});

it('puts Apps only on the ERP Settings panel', function (): void {
    $registry = new ModuleRegistry;
    $builder = new PanelBuilder($registry, new VanadiManager);

    $settings = $builder->build(new PanelDefinition(
        id: 'settings',
        path: 'settings',
        brandName: 'Settings',
        owningModuleId: 'core',
        sort: 10,
    ));

    $accounting = $builder->build(new PanelDefinition(
        id: 'accounting',
        path: 'accounting',
        brandName: 'Accounting',
        owningModuleId: 'account',
        sort: 20,
    ));

    expect($settings->getPages())->toBe([AppsPage::class])
        ->and($settings->getPages())->not->toContain(Dashboard::class)
        ->and($accounting->getPages())->toContain(Dashboard::class)
        ->and($accounting->getPages())->not->toContain(AppsPage::class)
        ->and(AppsPage::getRoutePath($settings))->toBe('/');
});

it('applies global and per-panel fluent chrome overrides', function (): void {
    $manager = new VanadiManager;
    $manager
        ->theme(SoftFloatingTheme::class)
        ->navigationTypeApp()
        ->panel('accounting', fn ($chrome) => $chrome->navigationTypeSide());

    $registry = new ModuleRegistry;
    $registry->register(fakeAccountModule());

    $panel = (new PanelBuilder($registry, $manager))->build(new PanelDefinition(
        id: 'accounting',
        path: 'accounting',
        brandName: 'Accounting',
        owningModuleId: 'account',
    ));

    $chrome = collect($panel->getPlugins())->first(
        fn (Plugin $plugin): bool => $plugin instanceof FilamentChromePlugin,
    );

    expect($chrome->getConfiguredTheme())->toBeInstanceOf(SoftFloatingTheme::class)
        ->and($chrome->getNavigationType())->toBe(NavigationType::Side);
});

it('exposes Vanadi::configure for hosts', function (): void {
    Vanadi::configure(function (VanadiManager $vanadi): void {
        $vanadi->shamar()->navigationTypeAppInverse();
    });

    expect(Vanadi::chrome()->toArray())->toMatchArray([
        'theme' => ShamarTheme::class,
        'navigation_type' => NavigationType::AppInverse->value,
    ]);
});
