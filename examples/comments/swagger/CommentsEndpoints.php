<?php

namespace Pull\Comments\Swagger;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Comment',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'parent_id', type: 'integer', nullable: true, example: null),
        new OA\Property(property: 'commentable_type', type: 'string', example: 'Pull\\Blogs\\Models\\Post'),
        new OA\Property(property: 'commentable_id', type: 'integer', example: 1),
        new OA\Property(property: 'user_id', type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'content', type: 'string', example: 'Great article!'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class CommentsEndpoints
{
    #[OA\Get(
        path: '/api/comments',
        operationId: 'comments.index',
        summary: 'List top-level comments for a commentable resource',
        tags: ['Comments'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'commentable_type', in: 'query', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'commentable_id', in: 'query', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function index(): void {}

    #[OA\Get(
        path: '/api/comments/{comment}',
        operationId: 'comments.show',
        summary: 'Show a comment with its replies',
        tags: ['Comments'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'comment', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function show(): void {}

    #[OA\Post(
        path: '/api/comments',
        operationId: 'comments.store',
        summary: 'Create a comment',
        tags: ['Comments'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['commentable_type', 'commentable_id', 'content'],
                properties: [
                    new OA\Property(property: 'commentable_type', type: 'string', example: 'Pull\\Blogs\\Models\\Post'),
                    new OA\Property(property: 'commentable_id', type: 'integer', example: 1),
                    new OA\Property(property: 'parent_id', type: 'integer', nullable: true, example: null),
                    new OA\Property(property: 'content', type: 'string', example: 'Great article!'),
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
        path: '/api/comments/{comment}',
        operationId: 'comments.update',
        summary: 'Update a comment',
        tags: ['Comments'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'comment', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'content', type: 'string', example: 'Edited comment'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function update(): void {}

    #[OA\Delete(
        path: '/api/comments/{comment}',
        operationId: 'comments.destroy',
        summary: 'Soft-delete a comment',
        tags: ['Comments'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'comment', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'No Content'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
        ],
    )]
    public function destroy(): void {}
}
