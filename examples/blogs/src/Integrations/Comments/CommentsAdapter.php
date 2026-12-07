<?php

namespace Pull\Blogs\Integrations\Comments;

use Pull\Blogs\Models\Blog;
use Pull\Blogs\Models\Post;
use Pull\Support\Integrations\IntegrationAdapter;

class CommentsAdapter extends IntegrationAdapter
{
    protected const SERVICE = \Pull\Comments\Services\CommentsService::class;

    protected const CONFIG_KEY = 'comments.enabled';

    public function statsFor(Blog $blog): ?array
    {
        return $this->service()?->statsFor(Post::class, $blog->posts()->pluck('id'));
    }
}
