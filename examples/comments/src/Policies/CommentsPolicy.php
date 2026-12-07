<?php

namespace Pull\Comments\Policies;

use App\Models\User;
use Pull\Comments\Models\Comment;

class CommentsPolicy
{
    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }
}
