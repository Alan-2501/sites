<?php

namespace Pull\Blogs\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Pull\Blogs\Integrations\Comments\CommentsAdapter;
use Pull\Blogs\Models\Blog;

class BlogsService
{
    public function __construct(private readonly CommentsAdapter $comments) {}

    public function all(): LengthAwarePaginator
    {
        return Blog::where('is_active', true)->orderBy('name')->paginate(config('blogs.per_page'));
    }

    public function create(array $data, ?int $userId = null): Blog
    {
        $blog = new Blog(array_merge($data, ['user_id' => $userId]));
        $blog->generateSlug();
        $blog->save();

        if ($userId !== null) {
            $blog->users()->attach($userId);
        }

        return $blog;
    }

    public function update(Blog $blog, array $data): Blog
    {
        $blog->update($data);

        return $blog;
    }

    public function delete(Blog $blog): void
    {
        $blog->delete();
    }

    // Composite payload for the show endpoint: the blog plus optional cross-module enrichments
    // pulled through adapters in src/Integrations/.
    public function summary(Blog $blog): array
    {
        return [
            'blog'           => $blog,
            'comments_stats' => $this->comments->statsFor($blog),
        ];
    }
}
