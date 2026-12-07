<?php

namespace App\Sites\Database\Seeders;

use App\Sites\Models\DepartmentType;
use App\Sites\Models\SiteType;
use Illuminate\Database\Seeder;

class SiteTypesSeeder extends Seeder
{
    public function run(): void
    {
        // Each site type lists the department types it includes.
        // A facility can be classified as multiple site types simultaneously;
        // its departments are the union of allowed dept_types across them.
        $items = [
            [
                'name'             => 'Cultivation',
                'description'      => 'Cannabis cultivation facility. Includes packaging, vault and warehouse operations on-site.',
                'department_types' => ['Cultivation', 'Packaging', 'Vault', 'Warehouse', 'Administration'],
            ],
            [
                'name'             => 'Dry Process',
                'description'      => 'Standalone drying and curing facility for harvested cannabis.',
                'department_types' => ['Dry Process', 'Administration'],
            ],
            [
                'name'             => 'Lab Process',
                'description'      => 'Cannabis laboratory facility: extraction, distillation and infused product manufacturing.',
                'department_types' => ['Lab Process', 'Packaging', 'Vault', 'Administration'],
            ],
            [
                'name'             => 'Warehouse',
                'description'      => 'Central warehouse facility for bulk storage and distribution.',
                'department_types' => ['Warehouse', 'Administration'],
            ],
            [
                'name'             => 'Brewing',
                'description'      => 'Breweries producing and bottling beer at industrial scale.',
                'department_types' => ['Production', 'Packaging', 'Quality Control', 'Logistics', 'Maintenance', 'Administration'],
            ],
            [
                'name'             => 'Medical Diagnostics',
                'description'      => 'Polyclinics and diagnostic centers offering imaging, clinical labs and specialist consultations.',
                'department_types' => ['Imaging', 'Clinical Laboratory', 'Outpatient Care', 'Customer Service', 'Administration'],
            ],
        ];

        foreach ($items as $data) {
            $allowed = $data['department_types'];
            unset($data['department_types']);

            $siteType = new SiteType($data);
            $siteType->generateSlug();
            $siteType->save();

            $ids = DepartmentType::whereIn('name', $allowed)->pluck('id');
            $siteType->departmentTypes()->attach($ids);
        }
    }
}
