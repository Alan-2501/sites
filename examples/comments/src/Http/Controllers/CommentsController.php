<?php

namespace Pull\Comments\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Pull\Comments\Http\Requests\IndexCommentsRequest;
use Pull\Comments\Http\Requests\StoreCommentsRequest;
use Pull\Comments\Models\Comment;
use Pull\Comments\Services\CommentsService;
use Pull\Support\Http\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class CommentsController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly CommentsService $comments)
    {
        $this->middleware('can:update,comment')->only('update');
        $this->middleware('can:delete,comment')->only('destroy');
    }

    public function index(IndexCommentsRequest $request): JsonResponse
    {
        $validated = $request->validated();

        return $this->success($this->comments->allFor(
            $validated['commentable_type'],
            (int) $validated['commentable_id'],
        ));
    }

    public function show(Comment $comment): JsonResponse
    {
        return $this->success($this->comments->show($comment));
    }

    public function store(StoreCommentsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $type = $data['commentable_type'];
        $id = (int) $data['commentable_id'];
        unset($data['commentable_type'], $data['commentable_id']);

        return $this->success(
            $this->comments->create($type, $id, auth('api')->id(), $data),
            Response::HTTP_CREATED,
        );
    }

    public function update(StoreCommentsRequest $request, Comment $comment): JsonResponse
    {
        return $this->success($this->comments->update($comment, $request->validated()));
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $this->comments->delete($comment);

        return $this->noContent();
    }
}
