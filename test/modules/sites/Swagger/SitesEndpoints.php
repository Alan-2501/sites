<?php

namespace App\Sites\Swagger;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Site',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Main Hospital'),
        new OA\Property(property: 'slug', type: 'string', example: 'main-hospital'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'Department',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'site_id', type: 'integer', example: 1),
        new OA\Property(property: 'department_type_id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Emergency Room'),
        new OA\Property(property: 'slug', type: 'string', example: 'emergency-room'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class SitesEndpoints
{
    #[OA\Get(
        path: '/api/sites',
        operationId: 'sites.index',
        summary: 'List sites',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
        ],
    )]
    public function indexSites(): void {}

    #[OA\Get(
        path: '/api/sites/{id}',
        operationId: 'sites.show',
        summary: 'Show a site',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function showSite(): void {}

    #[OA\Get(
        path: '/api/departments',
        operationId: 'departments.index',
        summary: 'List departments',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
        ],
    )]
    public function indexDepartments(): void {}

    #[OA\Get(
        path: '/api/departments/{id}',
        operationId: 'departments.show',
        summary: 'Show a department',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function showDepartment(): void {}
}
