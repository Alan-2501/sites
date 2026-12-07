<?php

namespace App\Sites;

use App\Sites\Models\Site;
use App\Sites\Policies\SitesPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class SitesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Exposes $request->activeSite() to read the Site injected by ValidateActiveSite middleware.
        Request::macro('activeSite', fn () => $this->attributes->get('activeSite'));

        Gate::policy(Site::class, SitesPolicy::class);

        // Routes and tenant migrations are registered by App\Loaders (by convention).
    }
}
