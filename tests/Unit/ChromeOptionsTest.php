<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Themes\ShamarTheme;
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Vanadi\Filament\Support\ChromeOptions;
use Vanadi\Filament\VanadiManager;

it('merges config, global fluent, definition, then panel fluent', function (): void {
    config([
        'vanadi-filament.chrome' => [
            'theme' => ShamarTheme::class,
            'treeline' => true,
            'primary' => '#F1511B',
        ],
    ]);

    $manager = new VanadiManager;
    $manager
        ->primary('#111111')
        ->panel('accounting', fn (ChromeOptions $chrome) => $chrome
            ->theme(SoftFloatingTheme::class)
            ->primary('#222222'));

    $resolved = $manager->resolveChromeConfig('accounting', [
        'accent' => '#333333',
    ]);

    expect($resolved['theme'])->toBe(SoftFloatingTheme::class)
        ->and($resolved['primary'])->toBe('#222222')
        ->and($resolved['accent'])->toBe('#333333')
        ->and($resolved['treeline'])->toBeTrue();
});
