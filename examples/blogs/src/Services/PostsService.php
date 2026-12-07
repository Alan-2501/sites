<?php

namespace Pull\Blogs\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Pull\Blogs\Models\Post;

class PostsService
{
    public function allForBlog(int $blogId): LengthAwarePaginator
    {
        return Post::where('blog_id', $blogId)
            ->where('is_active', true)
            ->orderBy('title')
            ->paginate(config('blogs.per_page'));
    }

    public function create(int $blogId, ?int $userId, array $data): Post
    {
        $post = new Post(array_merge($data, [
            'blog_id' => $blogId,
            'user_id' => $userId,
        ]));
        $post->generateSlug();
        $post->save();

        return $post;
    }

    public function update(Post $post, array $data): Post
    {
        $post->update($data);

        return $post;
    }

    public function delete(Post $post): void
    {
        $post->delete();
    }
}
