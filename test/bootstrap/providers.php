<?php

use App\Loaders\LoadersServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\TenancyServiceProvider;
use App\Sites\SitesServiceProvider;

// Providers whose module folder has been removed are skipped, so this list
// does not need to be edited when a module is taken out or put back.
// (@ silences the autoloader warning for a stale optimized classmap entry.)
return array_values(array_filter([
    AppServiceProvider::class,
    TenancyServiceProvider::class,
    SitesServiceProvider::class,
    LoadersServiceProvider::class,
], fn (string $provider): bool => @class_exists($provider)));
