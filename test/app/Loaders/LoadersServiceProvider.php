<?php

namespace App\Loaders;

use Illuminate\Support\ServiceProvider;

class LoadersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Shared, so the discovered models and relations can be inspected later
        $this->app->singleton(ModelsLoader::class);

        // Shared, so app/ and the module packages are scanned once per request
        $this->app->singleton(ModuleDirectories::class);
    }

    public function boot(ModelsLoader $models, MigrationsLoader $migrations, RoutesLoader $routes): void
    {
        // Models first: the migrations loader needs to know which models were skipped
        $models->load();
        $migrations->load();
        $routes->load();
    }
}
