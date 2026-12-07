<?php

use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Pull\Blogs\Http\Controllers\BlogsController;
use Pull\Blogs\Http\Controllers\PostsController;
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
        Route::apiResource('blogs', BlogsController::class);
        Route::apiResource('blogs.posts', PostsController::class);
    });
