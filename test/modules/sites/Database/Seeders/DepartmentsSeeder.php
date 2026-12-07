<?php

namespace App\Sites\Database\Seeders;

use App\Sites\Models\Department;
use App\Sites\Models\DepartmentType;
use App\Sites\Models\Site;
use Illuminate\Database\Seeder;

class DepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        // Department names mirror their dept_type — rooms/locations belong to a separate system.
        // One department instance per dept_type allowed by the facility's site_types.
        $items = [
            ['site' => 'Evergreen Works',          'type' => 'Cultivation'],
            ['site' => 'Evergreen Works',          'type' => 'Dry Process'],
            ['site' => 'Evergreen Works',          'type' => 'Lab Process'],
            ['site' => 'Evergreen Works',          'type' => 'Packaging'],
            ['site' => 'Evergreen Works',          'type' => 'Vault'],
            ['site' => 'Evergreen Works',          'type' => 'Warehouse'],
            ['site' => 'Evergreen Works',          'type' => 'Administration'],

            ['site' => 'Greenhouse North',         'type' => 'Cultivation'],
            ['site' => 'Greenhouse North',         'type' => 'Packaging'],
            ['site' => 'Greenhouse North',         'type' => 'Vault'],
            ['site' => 'Greenhouse North',         'type' => 'Warehouse'],
            ['site' => 'Greenhouse North',         'type' => 'Administration'],

            ['site' => 'Central Warehouse',        'type' => 'Warehouse'],
            ['site' => 'Central Warehouse',        'type' => 'Administration'],

            ['site' => 'Cordillera Brewing Co.',   'type' => 'Production'],
            ['site' => 'Cordillera Brewing Co.',   'type' => 'Packaging'],
            ['site' => 'Cordillera Brewing Co.',   'type' => 'Quality Control'],
            ['site' => 'Cordillera Brewing Co.',   'type' => 'Logistics'],

            ['site' => 'DiagnoSur Medical Center', 'type' => 'Imaging'],
            ['site' => 'DiagnoSur Medical Center', 'type' => 'Clinical Laboratory'],
            ['site' => 'DiagnoSur Medical Center', 'type' => 'Outpatient Care'],
            ['site' => 'DiagnoSur Medical Center', 'type' => 'Customer Service'],
        ];

        $sites = Site::pluck('id', 'name');
        $types = DepartmentType::pluck('id', 'name');

        foreach ($items as $data) {
            if (! isset($sites[$data['site']], $types[$data['type']])) {
                continue;
            }

            $department = new Department([
                'site_id'            => $sites[$data['site']],
                'department_type_id' => $types[$data['type']],
                'name'               => $data['type'],
            ]);
            $department->generateSlug();
            $department->save();
        }
    }
}
