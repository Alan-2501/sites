<?php

use App\Loaders\LoadersServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\TenancyServiceProvider;

// Module providers are not listed here: modules are Composer packages
// (modules/*), and Laravel discovers their providers when they are installed.
return [
    AppServiceProvider::class,
    TenancyServiceProvider::class,
    LoadersServiceProvider::class,
];
