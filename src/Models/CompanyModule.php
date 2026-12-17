<?php

declare(strict_types=1);

namespace Vanadi\Filament\Models;

use Illuminate\Database\Eloquent\Model;
use Vanadi\Filament\Enums\ModuleState;

/**
 * @property int|string|null $company_id
 * @property string $module_id
 * @property ModuleState $state
 */
class CompanyModule extends Model
{
    protected $fillable = [
        'company_id',
        'module_id',
        'state',
    ];

    protected function casts(): array
    {
        return [
            'state' => ModuleState::class,
        ];
    }

    public function getTable(): string
    {
        return config('vanadi-filament.table_prefix', 'vanadi_').'company_module';
    }
}
