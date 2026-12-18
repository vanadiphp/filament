<?php

declare(strict_types=1);

use Filament\Support\Icons\Heroicon;
use Vanadi\Filament\Support\ModuleCard;

it('builds apps card data with defaults and optional presentation hooks', function (): void {
    $module = new class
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

        public function description(): string
        {
            return 'Books and invoices.';
        }

        public function icon(): string
        {
            return 'heroicon-o-banknotes';
        }

        public function color(): string
        {
            return '#2563EB';
        }
    };

    $card = ModuleCard::from($module, installed: true);

    expect($card['id'])->toBe('account')
        ->and($card['label'])->toBe('Accounting')
        ->and($card['installed'])->toBeTrue()
        ->and($card['description'])->toBe('Books and invoices.')
        ->and($card['icon'])->toBe('heroicon-o-banknotes')
        ->and($card['logo'])->toBeNull()
        ->and($card['color'])->toBe('#2563EB')
        ->and($card['initials'])->toBe('AC');
});

it('falls back to a default accented cube icon for unknown modules', function (): void {
    $module = new class
    {
        public function id(): string
        {
            return 'crm';
        }

        public function label(): string
        {
            return 'CRM';
        }

        public function dependsOn(): array
        {
            return ['account'];
        }
    };

    $card = ModuleCard::from($module, installed: false);

    expect($card['icon'])->toBe(Heroicon::OutlinedCube)
        ->and($card['color'])->toBe('#F1511B')
        ->and($card['depends_on'])->toBe(['account']);
});
