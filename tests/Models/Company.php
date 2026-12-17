<?php

declare(strict_types=1);

namespace Vanadi\Filament\Tests\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'companies';

    protected $fillable = ['name'];
}
