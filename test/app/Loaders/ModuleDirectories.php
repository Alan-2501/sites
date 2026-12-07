<?php

namespace App\Loaders;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

class ModuleDirectories
{
    /** @var list<string>|null found once and shared by the loaders */
    private ?array $directories = null;

    public function __construct(private readonly Application $app) {}

    // Every installed module package and every directory under them and under app/,
    // shallowest first. Only packages installed through Composer are found, so a
    // module is added with "composer require" and taken out with "composer remove".
    public function all(): array
    {
        if ($this->directories !== null) {
            return $this->directories;
        }

        $vendor = $this->app->basePath((require __DIR__.'/config.php')['packages']);

        // Path packages are symlinked into vendor/; the real folder is the module
        $packages = array_map(realpath(...), File::glob($vendor.'/*', GLOB_ONLYDIR));
        $directories = $packages;

        foreach ([$this->app->path(), ...$packages] as $root) {
            array_push($directories, ...collect(Finder::create()->directories()->in($root))
                ->sortBy(fn (SplFileInfo $directory): array => [
                    substr_count($directory->getRelativePathname(), DIRECTORY_SEPARATOR),
                    $directory->getRelativePathname(),
                ])
                ->map(fn (SplFileInfo $directory): string => $directory->getPathname())
                ->values()
                ->all());
        }

        return $this->directories = $directories;
    }
}
