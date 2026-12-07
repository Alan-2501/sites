<?php

namespace App\Loaders;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\File;

class MigrationsLoader
{
    use FindsModuleDirectories;

    public function __construct(
        private readonly Application $app,
        private readonly ModelsLoader $models,
    ) {}

    // Module tables live only in tenant databases, so the files are appended to the
    // paths read by tenants:migrate. A removed module simply stops being listed: its
    // tables and data are left untouched, and nothing is run again when it comes back.
    public function load(): void
    {
        $conventions = (require __DIR__.'/config.php')['migrations'];
        $files = [];

        foreach ($this->directories() as $directory) {
            foreach ($conventions as $convention) {
                array_push($files, ...File::glob($directory.DIRECTORY_SEPARATOR.$convention.'/*_*.php'));
            }
        }

        $existing = config('tenancy.migration_parameters.--path', []);

        config(['tenancy.migration_parameters.--path' => array_merge($existing, $this->withoutSkippedTables($files))]);
    }

    // Drops the "create_{table}_table" migrations of skipped models: their foreign keys
    // reference tables that will not exist. One table per migration file is what makes
    // this possible. Table names are compared without the "_" module prefix.
    private function withoutSkippedTables(array $files): array
    {
        $tables = array_map(
            fn (string $model): string => ltrim((new $model)->getTable(), '_'),
            $this->models->skipped(),
        );

        return array_values(array_filter($files, function (string $file) use ($tables): bool {
            return ! preg_match('/_create_(\w+)_table\.php$/', $file, $match)
                || ! in_array($match[1], $tables, true);
        }));
    }
}
