<?php

namespace Pull\Blogs\Swagger;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Blog',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'user_id', type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Stack & Deploy'),
        new OA\Property(property: 'slug', type: 'string', example: 'stack-deploy'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Practical guides on backend architecture.'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class BlogsEndpoints
{
    #[OA\Get(
        path: '/api/blogs',
        operationId: 'blogs.index',
        summary: 'List blogs',
        tags: ['Blogs'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
        ],
    )]
    public function index(): void {}

    #[OA\Get(
        path: '/api/blogs/{id}',
        operationId: 'blogs.show',
        summary: 'Show a blog',
        tags: ['Blogs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function show(): void {}

    #[OA\Post(
        path: '/api/blogs',
        operationId: 'blogs.store',
        summary: 'Create a blog',
        tags: ['Blogs'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Stack & Deploy'),
                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Practical guides on backend architecture.'),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created'),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function store(): void {}

    #[OA\Put(
        path: '/api/blogs/{id}',
        operationId: 'blogs.update',
        summary: 'Update a blog',
        tags: ['Blogs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Stack & Deploy'),
                    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Practical guides on backend architecture.'),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function update(): void {}

    #[OA\Delete(
        path: '/api/blogs/{id}',
        operationId: 'blogs.destroy',
        summary: 'Delete a blog',
        tags: ['Blogs'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'No content'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function destroy(): void {}
}
