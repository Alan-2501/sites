<?php

use App\Sites\Http\Controllers\DepartmentsController;
use App\Sites\Http\Controllers\SitesController;
use App\Sites\Http\Middleware\ValidateActiveSite;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::prefix('api')
    ->middleware([
        InitializeTenancyByDomain::class,
        PreventAccessFromCentralDomains::class,
        // Enables route model binding (these routes are registered outside Laravel's api kernel).
        SubstituteBindings::class,
        'auth:api',
    ])
    ->group(function (): void {
        // Onboarding: no active site required yet.
        Route::post('sites', [SitesController::class, 'store']);

        Route::middleware(ValidateActiveSite::class)->group(function (): void {
            Route::get('sites', [SitesController::class, 'index']);
            Route::get('sites/{site}', [SitesController::class, 'show']);
            Route::apiResource('sites.departments', DepartmentsController::class)->only(['index']);
        });
    });
