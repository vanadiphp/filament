# vanadiphp/filament

Vanadi Filament composition root: **module panels**, **Panel Launcher**, **Filament Chrome** (App/Side/Top nav), and **per-company Apps** (Odoo-style install/uninstall).

## Install (modular ERP)

```bash
composer require vanadiphp/filament vanadiphp/account vanadiphp/l10n-ke vanadiphp/etims
php artisan migrate
```

Domain packages self-register when this package is present. You get an **Accounting** panel at `/accounting` with Chrome App navigation and the waffle launcher.

## À la carte plugins (no this package)

```bash
composer require vanadiphp/account
```

```php
$panel->plugin(\Vanadi\Account\AccountPlugin::make());
```

Plugins stay independently mountable; they do not require `vanadiphp/filament`.

## Per-company modules

Table `vanadi_company_module` tracks install state. Missing row = not installed. New companies get `modules.default_installed` (default: `account`). Use **Apps** on the Accounting panel to install/uninstall `l10n-ke`, `etims`, etc.

## Config

Publish `config/vanadi-filament.php` for chrome navigation type, panel path/brand, and default modules.
