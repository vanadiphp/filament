<?php

declare(strict_types=1);

namespace Vanadi\Filament\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Vanadi\Filament\Support\ModuleAccess;

final class EnsureOwningModuleInstalled
{
    public function handle(Request $request, Closure $next, string $moduleId): Response
    {
        $company = ModuleAccess::currentCompany();

        if ($company !== null && ! ModuleAccess::isInstalled($company, $moduleId)) {
            abort(403, "Vanadi module [{$moduleId}] is not installed for this company.");
        }

        return $next($request);
    }
}
