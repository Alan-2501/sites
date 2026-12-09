<?php

namespace App\Sites\Database\Seeders;

use App\Sites\Models\DepartmentType;
use Illuminate\Database\Seeder;

class DepartmentTypesSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Cannabis-specific
            ['name' => 'Cultivation',          'description' => 'Growing operations: nursery, vegetative and flowering activities.'],
            ['name' => 'Dry Process',      'description' => 'Controlled drying and curing of harvested product.'],
            ['name' => 'Lab Process',          'description' => 'Laboratory operations: extraction, distillation and infused product formulation.'],
            ['name' => 'Packaging',            'description' => 'Packaging, labeling and pre-shipment finishing.'],
            ['name' => 'Vault',                'description' => 'Secure storage for high-value finished goods, subject to compliance and regulated access.'],

            // Storage & industrial operations
            ['name' => 'Warehouse',            'description' => 'Bulk inventory storage for raw materials, in-process and bulk product.'],
            ['name' => 'Production',           'description' => 'Manufacturing lines and production floor operations.'],
            ['name' => 'Maintenance',          'description' => 'Equipment maintenance and facility upkeep.'],
            ['name' => 'Logistics',            'description' => 'Inbound and outbound distribution operations.'],

            // Healthcare
            ['name' => 'Imaging',              'description' => 'Radiology, ultrasound and other diagnostic imaging services.'],
            ['name' => 'Clinical Laboratory',  'description' => 'Clinical analysis: blood, urine and other lab diagnostics.'],
            ['name' => 'Outpatient Care',      'description' => 'Specialist consultations and ambulatory care.'],

            // Cross-industry support
            ['name' => 'Quality Control',      'description' => 'Lab testing, sampling and compliance checks.'],
            ['name' => 'Customer Service',     'description' => 'Customer-facing reception and support interactions.'],
            ['name' => 'Administration',       'description' => 'Administrative offices and back-office support staff.'],
        ];

        foreach ($items as $data) {
            $departmentType = new DepartmentType($data);
            $departmentType->generateSlug();
            $departmentType->save();
        }
    }
}
