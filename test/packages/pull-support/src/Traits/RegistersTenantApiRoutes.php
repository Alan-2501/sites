<?php

namespace Pull\Support\Traits;

/**
 * STUB of the real pull/support trait: just loads the routes file.
 * The file itself declares the tenancy middleware.
 */
trait RegistersTenantApiRoutes
{
    protected function registerTenantApiRoutes(string $path): void
    {
        $this->loadRoutesFrom($path);
    }
}
