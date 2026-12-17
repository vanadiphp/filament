<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $table = config('vanadi-filament.table_prefix', 'vanadi_').'company_module';

        if (Schema::hasTable($table)) {
            return;
        }

        Schema::create($table, function (Blueprint $blueprint): void {
            $blueprint->id();
            $blueprint->unsignedBigInteger('company_id');
            $blueprint->string('module_id');
            $blueprint->string('state')->default('installed');
            $blueprint->timestamps();
            $blueprint->unique(['company_id', 'module_id']);
            $blueprint->index('company_id');
            $blueprint->index('module_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('vanadi-filament.table_prefix', 'vanadi_').'company_module');
    }
};
