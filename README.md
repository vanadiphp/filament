# vanadiphp/filament

Vanadi Filament composition root: **module panels**, **Panel Launcher**, **Filament Chrome** (default **Shamar**), and **per-company Apps** (Odoo-style install/uninstall).

## Install (modular ERP)

```bash
composer require vanadiphp/filament vanadiphp/account vanadiphp/l10n-ke vanadiphp/etims
php artisan migrate
```

Domain packages self-register when this package is present. You get an ERP **Settings** panel at `/settings` (Apps is the home — no Dashboard) and an **Accounting** panel at `/accounting`, both with Chrome (Shamar) and the waffle launcher.

## À la carte plugins (no this package)

```bash
composer require vanadiphp/account
```

```php
$panel->plugin(\Vanadi\Account\AccountPlugin::make());
```

Plugins stay independently mountable; they do not require `vanadiphp/filament`.

## Chrome configuration (fluent)

Defaults live in `config/vanadi-filament.php`: **Shamar** theme, all Chrome `BUNDLED_THEMES` in the switcher. Override **globally** or **per panel** from a service provider `register()` / early `boot()`:

```php
use Coolsam\FilamentChrome\Themes\SoftFloatingTheme;
use Vanadi\Filament\Support\ChromeOptions;
use Vanadi\Filament\Vanadi;

// All Vanadi-built panels
Vanadi::configure()
    ->shamar() // default; or ->theme(SoftFloatingTheme::class)
    ->allThemes() // every coolsam/filament-chrome theme
    ->primary('#F1511B')
    ->accent('#286291')
    // Optional: force App nav instead of Shamar's AppInverse
    // ->navigationTypeApp()
    ->panel('accounting', function (ChromeOptions $chrome): void {
        // Local override for the Accounting panel only
        $chrome->navigationTypeApp();
    });
```

Precedence (later wins): package config → global fluent → module `panels()['…']['chrome']` → `->panel($id, …)`.

Useful chrome helpers: `theme`, `shamar`, `allThemes`, `navigationType` / `navigationTypeApp` / `AppInverse` / `Side` / `Top` / `navigationTypeFromTheme`, `sideNavMode*`, `treeline`, `primary`, `accent`, `themeSwitcher`, `themeSwitcherDisabled`.

Apps page layouts: `grid` (default), `tiles`, `list` — toggle in the header, or set `vanadi-filament.apps.layout`.


## Per-company modules

Table `vanadi_company_module` tracks install state. Missing row = not installed. New companies get `modules.default_installed` (default: `account`). Use **Apps** on the ERP **Settings** panel (`/settings/{company}` — Apps is the default home) to install/uninstall `account`, `l10n-ke`, `etims`, etc. Apps does **not** live under Accounting.

Uninstalling a parent app is blocked while installed apps still list it in `dependsOn()`; use **Uninstall all** to cascade. Missing dependencies surface an **Orphaned** badge until you reinstall parents or remove the app.

## Config file

```bash
php artisan vendor:publish --tag=vanadi-filament-config
```

Edit `chrome.theme`, `chrome.theme_switcher`, colors, and `panels.*` path/brand there when you prefer config over fluent code.
