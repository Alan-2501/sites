<?php

namespace App\Sites\Database\Seeders;

use App\Sites\Models\Site;
use App\Sites\Models\SiteType;
use Illuminate\Database\Seeder;

class SitesSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Evergreen Works',          'site_types' => ['Cultivation', 'Dry Process', 'Lab Process', 'Warehouse']],
            ['name' => 'Greenhouse North',         'site_types' => ['Cultivation']],
            ['name' => 'Central Warehouse',        'site_types' => ['Warehouse']],
            ['name' => 'Cordillera Brewing Co.',   'site_types' => ['Brewing']],
            ['name' => 'DiagnoSur Medical Center', 'site_types' => ['Medical Diagnostics']],
        ];

        foreach ($items as $data) {
            $types = $data['site_types'];
            unset($data['site_types']);

            $site = new Site($data);
            $site->generateSlug();
            $site->save();

            $ids = SiteType::whereIn('name', $types)->pluck('id');
            $site->siteTypes()->attach($ids);
        }
    }
}
