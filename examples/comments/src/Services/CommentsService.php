<?php

namespace Pull\Comments\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Pull\Comments\Models\Comment;

class CommentsService
{
    public function allFor(string $commentableType, int $commentableId): LengthAwarePaginator
    {
        return Comment::where('commentable_type', $commentableType)
            ->where('commentable_id', $commentableId)
            ->whereNull('parent_id')
            ->with('replies')
            ->latest()
            ->paginate(config('comments.per_page'))
            ->withQueryString();
    }

    public function show(Comment $comment): Comment
    {
        return $comment->load('replies');
    }

    public function create(string $commentableType, int $commentableId, ?int $userId, array $data): Comment
    {
        return Comment::create(array_merge($data, [
            'commentable_type' => $commentableType,
            'commentable_id'   => $commentableId,
            'user_id'          => $userId,
        ]))->load('user');
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment->update($data);

        return $comment;
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }

    // Aggregate stats over many commentables of the same type. Used by other modules
    // to surface comment-level metrics without joining tables themselves.
    public function statsFor(string $commentableType, iterable $commentableIds): array
    {
        $query = Comment::where('commentable_type', $commentableType)
            ->whereIn('commentable_id', $commentableIds);

        return [
            'count'   => (clone $query)->count(),
            'last_at' => (clone $query)->max('created_at'),
        ];
    }
}
