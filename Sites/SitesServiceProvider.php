<?php

namespace App\Sites;

use App\Sites\Models\Site;
use App\Sites\Policies\SitesPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Pull\Support\Traits\RegistersTenantApiRoutes;

class SitesServiceProvider extends ServiceProvider
{
    use RegistersTenantApiRoutes;

    public function boot(): void
    {
        // Exposes $request->activeSite() to read the Site injected by ValidateActiveSite middleware.
        Request::macro('activeSite', fn () => $this->attributes->get('activeSite'));

        Gate::policy(Site::class, SitesPolicy::class);

        $this->registerTenantMigrationPath(__DIR__ . '/Database/Migrations');

        $this->registerTenantApiRoutes(__DIR__ . '/Routes/tenant-api.php');
    }

    /**
     * Sites tables live only in tenant databases, so the path is appended to
     * the paths read by tenants:migrate instead of using loadMigrationsFrom().
     */
    private function registerTenantMigrationPath(string $path): void
    {
        $existing = config('tenancy.migration_parameters.--path', []);

        config(['tenancy.migration_parameters.--path' => array_merge($existing, [$path])]);
    }
}
