<?php

namespace Pull\Comments;

use App\Models\User;
use Pull\Comments\Models\Comment;

class Relationships
{
    public static function register(): void
    {
        User::resolveRelationUsing('comments', function (User $user) {
            return $user->hasMany(Comment::class);
        });
    }
}
