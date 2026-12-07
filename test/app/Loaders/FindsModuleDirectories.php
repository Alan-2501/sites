<?php

namespace App\Loaders;

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

trait FindsModuleDirectories
{
    // Every directory under app/, shallowest first
    private function directories(): array
    {
        return collect(Finder::create()->directories()->in($this->app->path()))
            ->sortBy(fn (SplFileInfo $directory): array => [
                substr_count($directory->getRelativePathname(), DIRECTORY_SEPARATOR),
                $directory->getRelativePathname(),
            ])
            ->map(fn (SplFileInfo $directory): string => $directory->getPathname())
            ->values()
            ->all();
    }
}
