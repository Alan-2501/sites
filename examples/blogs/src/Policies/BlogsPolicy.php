<?php

namespace Pull\Blogs\Policies;

use App\Models\User;
use Pull\Blogs\Models\Blog;

class BlogsPolicy
{
    public function create(User $user, Blog $blog): bool
    {
        return $user->blogs()->where('id', $blog->id)->exists();
    }

    public function update(User $user, Blog $blog): bool
    {
        return $user->id === $blog->user_id;
    }

    // Admins only — granted via Gate::before in AppServiceProvider.
    public function delete(User $user, Blog $blog): bool
    {
        return false;
    }
}
