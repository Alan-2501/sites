<?php

namespace Pull\Blogs\Policies;

use App\Models\User;
use Pull\Blogs\Models\Post;

class PostsPolicy
{
    public function update(User $user, Post $post): bool
    {
        return $this->isActiveOwner($user, $post);
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->isActiveOwner($user, $post);
    }

    private function isActiveOwner(User $user, Post $post): bool
    {
        return $user->blogs()->where('id', $post->blog_id)->exists()
            && $user->id === $post->user_id;
    }
}
