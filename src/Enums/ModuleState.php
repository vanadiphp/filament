<?php

declare(strict_types=1);

namespace Vanadi\Filament\Enums;

enum ModuleState: string
{
    case Installed = 'installed';
    case Uninstalled = 'uninstalled';
}
