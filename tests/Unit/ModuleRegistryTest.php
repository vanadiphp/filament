<?php

declare(strict_types=1);

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Vanadi\Filament\Contracts\VanadiModule;
use Vanadi\Filament\Support\ModuleRegistry;
use Vanadi\Filament\Support\PanelDefinition;

it('merges plugins for a shared panel and collects owned panels once', function (): void {
    $registry = new ModuleRegistry;

    $account = new class implements VanadiModule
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
            return [
                'accounting' => new PanelDefinition(
                    id: 'accounting',
                    path: 'accounting',
                    brandName: 'Accounting',
                    owningModuleId: 'account',
                    sort: 20,
                    icon: Heroicon::OutlinedBanknotes,
                    accent: Color::Blue,
                ),
            ];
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

    $etims = new class implements VanadiModule
    {
        public function id(): string
        {
            return 'etims';
        }

        public function label(): string
        {
            return 'eTIMS';
        }

        public function dependsOn(): array
        {
            return ['account'];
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
                    return 'fake-etims';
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

    $registry->register($account);
    $registry->register($etims);

    expect($registry->panelDefinitions())->toHaveKey('accounting')
        ->and($registry->pluginsFor('accounting'))->toHaveCount(2)
        ->and($registry->owningModuleIdForPanel('accounting'))->toBe('account');

    $registry->markPanelRegistered('accounting');
    expect($registry->wasPanelRegistered('accounting'))->toBeTrue()
        ->and($registry->wasPanelRegistered('crm'))->toBeFalse();
});
