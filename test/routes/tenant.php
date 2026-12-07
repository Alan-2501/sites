<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get('/', function () {
        return 'This is your multi-tenant application. The id of the current tenant is ' . tenant('id');
    });
});

// TEST-ONLY: issues a Sanctum token so the Sites API can be tried from Swagger UI.
Route::post('api/login', function (\Illuminate\Http\Request $request) {
    $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

    $user = \App\Models\User::where('email', $data['email'])->first();

    if (! $user || ! \Illuminate\Support\Facades\Hash::check($data['password'], $user->password)) {
        return response()->json(['message' => 'Credenciales inválidas.'], 422);
    }

    return response()->json([
        'token' => $user->createToken('swagger')->plainTextToken,
        'user'  => $user->only(['id', 'name', 'email']),
        // Empty when the Sites module has been removed (@: stale optimized classmap entry)
        'sites' => @class_exists(\App\Sites\Models\Site::class)
            ? $user->sites()->get(['_sites.id', 'name', 'slug', 'is_active'])->makeHidden('pivot')
            : [],
    ]);
})->middleware([InitializeTenancyByDomain::class, PreventAccessFromCentralDomains::class]);
