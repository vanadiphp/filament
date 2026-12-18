<?php

declare(strict_types=1);

use Coolsam\FilamentChrome\Support\ThemeSwitcher;
use Coolsam\FilamentChrome\Themes\ShamarTheme;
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
    | Apps page
    |--------------------------------------------------------------------------
    | Layout for the Odoo-style Apps installer: grid | tiles | list
    */
    'apps' => [
        'layout' => env('VANADI_FILAMENT_APPS_LAYOUT', 'grid'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Panel overrides (id => settings)
    |--------------------------------------------------------------------------
    | `settings` is the ERP panel that hosts Apps (owned by CoreModule).
    | `accounting` is owned by vanadiphp/account.
    */
    'panels' => [
        'settings' => [
            'path' => 'settings',
            'brand' => 'Settings',
            'sort' => 10,
        ],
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
    | Default theme is Shamar. theme_switcher lists every bundled Chrome theme.
    | Omit `navigation_type` to use the theme default (Shamar → AppInverse).
    |
    |   Vanadi::configure()->theme(...)->panel('accounting', fn ($c) => ...);
    |
    */
    'chrome' => [
        'theme' => ShamarTheme::class,
        // null = defer to active theme (Shamar → AppInverse)
        'navigation_type' => null,
        'theme_switcher' => ThemeSwitcher::BUNDLED_THEMES,
        'treeline' => true,
        'primary' => '#F1511B',
        'accent' => '#286291',
    ],

];
