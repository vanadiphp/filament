<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Vanadi\Account\Models\Company;

return [

    'enabled' => env('VANADI_FILAMENT_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Company / tenant model
    |--------------------------------------------------------------------------
    */
    'company_model' => env('VANADI_FILAMENT_COMPANY_MODEL')
        ?: (class_exists(Company::class)
            ? Company::class
            : null),

    'table_prefix' => env('VANADI_FILAMENT_TABLE_PREFIX', 'vanadi_'),

    /*
    |--------------------------------------------------------------------------
    | Modules
    |--------------------------------------------------------------------------
    | Missing company_module rows mean "not installed".
    | On Company create, these module ids are installed automatically.
    */
    'modules' => [
        'default_installed' => ['account'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Panel overrides (id => settings)
    |--------------------------------------------------------------------------
    */
    'panels' => [
        'accounting' => [
            'path' => 'accounting',
            'brand' => 'Accounting',
            'sort' => 20,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Filament Chrome defaults for Vanadi-owned panels
    |--------------------------------------------------------------------------
    */
    'chrome' => [
        'navigation_type' => 'app',
        'theme' => SoftFloatingTheme::class,
        'theme_switcher' => [
            SoftFloatingTheme::class,
        ],
        'treeline' => true,
        'primary' => '#2563EB',
        'accent' => '#1D4ED8',
    ],

];
