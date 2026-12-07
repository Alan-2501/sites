<?php

namespace Pull\Blogs;

use App\Models\User;
use Pull\Blogs\Models\Blog;
use Pull\Blogs\Models\Post;

class Relationships
{
    public static function register(): void
    {
        User::resolveRelationUsing('blogs', function (User $user) {
            return $user->belongsToMany(Blog::class, '__blog_user')->withTimestamps();
        });

        if (config('comments.enabled') && class_exists('Pull\\Comments\\Models\\Comment')) {
            Post::resolveRelationUsing('comments', function (Post $post) {
                return $post->morphMany('Pull\\Comments\\Models\\Comment', 'commentable')
                    ->whereNull('parent_id')
                    ->with('replies')
                    ->latest();
            });
        }
    }
}
