<?php

namespace App\Loaders;

use Illuminate\Foundation\Application;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

class ModuleDirectories
{
    /** @var list<string>|null found once and shared by the loaders */
    private ?array $directories = null;

    public function __construct(private readonly Application $app) {}

    // Every directory under app/, shallowest first
    public function all(): array
    {
        if ($this->directories !== null) {
            return $this->directories;
        }

        return $this->directories = collect(Finder::create()->directories()->in($this->app->path()))
            ->sortBy(fn (SplFileInfo $directory): array => [
                substr_count($directory->getRelativePathname(), DIRECTORY_SEPARATOR),
                $directory->getRelativePathname(),
            ])
            ->map(fn (SplFileInfo $directory): string => $directory->getPathname())
            ->values()
            ->all();
    }
}
