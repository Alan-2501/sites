<?php

use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Pull\Comments\Http\Controllers\CommentsController;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::prefix('api')
    ->middleware([
        InitializeTenancyByDomain::class,
        PreventAccessFromCentralDomains::class,
        SubstituteBindings::class,
        'auth:api',
    ])
    ->group(function (): void {
        Route::apiResource('comments', CommentsController::class);
    });
