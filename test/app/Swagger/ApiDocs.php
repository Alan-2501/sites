<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

/**
 * TEST-ONLY docs, written from the real routes in app/Sites/Routes/tenant-api.php.
 * The module's own app/Sites/Swagger/SitesEndpoints.php is not scanned because it is
 * out of date (documents /api/departments, omits POST /api/sites and X-Active-Site).
 */
#[OA\Info(
    version: 'test',
    title: 'Sites — entorno de prueba',
    description: "1. Elegí el tenant en **Servers** (por defecto `acme`).\n"
        . "2. Ejecutá **POST /api/login** (ana@example.com o beto@example.com, clave `password`) y copiá el `token`.\n"
        . "3. Botón **Authorize**: pegá el token en `bearerAuth` y el slug o id de tu sede en `activeSite`.\n\n"
        . "Ana tiene `evergreen-works` y `greenhouse-north`. Beto tiene `cordillera-brewing-co`.",
)]
#[OA\Server(
    url: 'http://{tenant}.localhost:8010',
    description: 'Dominio del tenant',
    variables: [new OA\ServerVariable(serverVariable: 'tenant', default: 'acme', description: 'Id del tenant (php artisan tenants:list)')],
)]
#[OA\SecurityScheme(securityScheme: 'bearerAuth', type: 'http', scheme: 'bearer')]
#[OA\SecurityScheme(
    securityScheme: 'activeSite',
    type: 'apiKey',
    in: 'header',
    name: 'X-Active-Site',
    description: 'Slug o id de la sede activa. Debe pertenecer al usuario.',
)]
class ApiDocs
{
    #[OA\Post(
        path: '/api/login',
        operationId: 'test.login',
        summary: 'Obtener un token (solo existe en este proyecto de prueba)',
        tags: ['Auth (prueba)'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', example: 'ana@example.com'),
                new OA\Property(property: 'password', type: 'string', example: 'password'),
            ],
        )),
        responses: [
            new OA\Response(response: 200, description: 'Token, usuario y sus sedes'),
            new OA\Response(response: 422, description: 'Credenciales inválidas'),
        ],
    )]
    public function login(): void {}

    #[OA\Post(
        path: '/api/sites',
        operationId: 'sites.store',
        summary: 'Crear una sede (onboarding: no requiere sede activa)',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['name', 'slug'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Planta Norte'),
                new OA\Property(property: 'slug', type: 'string', example: 'planta-norte'),
                new OA\Property(property: 'is_active', type: 'boolean', example: true),
            ],
        )),
        responses: [
            new OA\Response(response: 201, description: 'Sede creada y asignada al usuario'),
            new OA\Response(response: 401, description: 'Sin token'),
            new OA\Response(response: 422, description: 'Validación (por ejemplo, slug repetido)'),
        ],
    )]
    public function storeSite(): void {}

    #[OA\Get(
        path: '/api/sites',
        operationId: 'sites.index',
        summary: 'Listar las sedes activas del usuario',
        tags: ['Sites'],
        security: [['bearerAuth' => [], 'activeSite' => []]],
        parameters: [new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'OK (paginado de a 15)'),
            new OA\Response(response: 401, description: 'Sin token'),
            new OA\Response(response: 403, description: 'La sede activa no pertenece al usuario'),
            new OA\Response(response: 422, description: 'Falta X-Active-Site, o la sede no existe o está inactiva'),
        ],
    )]
    public function indexSites(): void {}

    #[OA\Get(
        path: '/api/sites/{site}',
        operationId: 'sites.show',
        summary: 'Ver una sede (debe ser la sede activa)',
        tags: ['Sites'],
        security: [['bearerAuth' => [], 'activeSite' => []]],
        parameters: [new OA\Parameter(name: 'site', in: 'path', required: true, description: 'Slug o id', schema: new OA\Schema(type: 'string'), example: 'evergreen-works')],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 403, description: 'La sede activa no pertenece al usuario'),
            new OA\Response(response: 404, description: 'La sede de la URL no es la sede activa'),
            new OA\Response(response: 422, description: 'Falta X-Active-Site, o la sede no existe o está inactiva'),
        ],
    )]
    public function showSite(): void {}

    #[OA\Get(
        path: '/api/sites/{site}/departments',
        operationId: 'sites.departments.index',
        summary: 'Listar los departamentos activos de la sede activa',
        tags: ['Sites'],
        security: [['bearerAuth' => [], 'activeSite' => []]],
        parameters: [
            new OA\Parameter(name: 'site', in: 'path', required: true, description: 'Slug o id', schema: new OA\Schema(type: 'string'), example: 'evergreen-works'),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK (paginado de a 15)'),
            new OA\Response(response: 403, description: 'La sede activa no pertenece al usuario'),
            new OA\Response(response: 404, description: 'La sede de la URL no es la sede activa'),
            new OA\Response(response: 422, description: 'Falta X-Active-Site, o la sede no existe o está inactiva'),
        ],
    )]
    public function indexDepartments(): void {}
}
