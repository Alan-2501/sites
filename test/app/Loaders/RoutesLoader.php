<?php

namespace App\Loaders;

use Illuminate\Contracts\Foundation\CachesRoutes;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Finder\SplFileInfo;

class RoutesLoader
{
    public function __construct(
        private readonly Application $app,
        private readonly ModuleDirectories $directories,
    ) {}

    public function load(): void
    {
        if ($this->app instanceof CachesRoutes && $this->app->routesAreCached()) {
            return;
        }

        $conventions = (require __DIR__.'/config.php')['routes'];
        $registered = [];

        foreach ($this->directories->all() as $directory) {
            foreach ($conventions as $convention) {
                foreach ($this->routeFiles($directory.DIRECTORY_SEPARATOR.$convention) as $file) {
                    // A file belongs to the first module that reaches it (the shallowest one),
                    // so overlapping locations do not register it twice.
                    if (isset($registered[$file])) {
                        continue;
                    }

                    $registered[$file] = true;

                    // No module prefix: tenant route files declare their own ("api") and their middleware.
                    Route::group([], $file);
                }
            }
        }
    }

    private function routeFiles(string $location): array
    {
        $path = rtrim($location, '/');

        if (is_file($path)) {
            return [$path];
        }

        if (is_dir($path)) {
            return collect(File::allFiles($path))
                ->filter(fn (SplFileInfo $file): bool => $file->getExtension() === 'php')
                ->map(fn (SplFileInfo $file): string => $file->getPathname())
                ->values()
                ->all();
        }

        return [];
    }
}
