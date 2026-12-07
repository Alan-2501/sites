<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use App\Sites\Database\Seeders\DepartmentsSeeder;
use App\Sites\Database\Seeders\DepartmentTypesSeeder;
use App\Sites\Database\Seeders\SitesSeeder;
use App\Sites\Database\Seeders\SiteTypesSeeder;
use App\Sites\Models\Site;
use Illuminate\Console\Command;

/**
 * Test-only helper: creates a demo tenant, seeds the Sites module and prints API tokens.
 */
class SitesDemo extends Command
{
    protected $signature = 'sites:demo {tenant=acme}';

    protected $description = 'Create a demo tenant with seeded sites, two users and API tokens';

    public function handle(): int
    {
        $id = $this->argument('tenant');

        if (Tenant::find($id)) {
            $this->error("Tenant [$id] already exists. Run: php artisan tenants:list");

            return self::FAILURE;
        }

        // Creating the tenant creates its database and runs the tenant migrations (TenancyServiceProvider).
        $tenant = Tenant::create(['id' => $id]);
        $tenant->domains()->create(['domain' => "$id.localhost"]);

        $tokens = $tenant->run(function (): array {
            foreach ([DepartmentTypesSeeder::class, SiteTypesSeeder::class, SitesSeeder::class, DepartmentsSeeder::class] as $seeder) {
                $this->callSilent('db:seed', ['--class' => $seeder, '--force' => true]);
            }

            $ana = User::create(['name' => 'Ana', 'email' => 'ana@example.com', 'password' => 'password']);
            $beto = User::create(['name' => 'Beto', 'email' => 'beto@example.com', 'password' => 'password']);

            // Ana: two cannabis sites. Beto: only the brewery.
            $ana->sites()->attach(Site::whereIn('name', ['Evergreen Works', 'Greenhouse North'])->pluck('id'));
            $beto->sites()->attach(Site::where('name', 'Cordillera Brewing Co.')->pluck('id'));

            return [
                ['Ana', 'evergreen-works, greenhouse-north', $ana->createToken('demo')->plainTextToken],
                ['Beto', 'cordillera-brewing-co', $beto->createToken('demo')->plainTextToken],
            ];
        });

        $this->info("Tenant [$id] ready at http://$id.localhost:8010");
        $this->table(['User', 'Sites', 'Bearer token'], $tokens);

        return self::SUCCESS;
    }
}
