<?php

namespace Pull\Blogs;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Pull\Blogs\Models\Blog;
use Pull\Blogs\Models\Post;
use Pull\Blogs\Policies\BlogsPolicy;
use Pull\Blogs\Policies\PostsPolicy;
use Pull\Support\Traits\RegistersTenantApiRoutes;

class BlogsServiceProvider extends ServiceProvider
{
    use RegistersTenantApiRoutes;

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/blogs.php', 'blogs');
    }

    public function boot(): void
    {
        if (! config('blogs.enabled')) {
            return;
        }

        Gate::policy(Blog::class, BlogsPolicy::class);
        Gate::policy(Post::class, PostsPolicy::class);

        Relationships::register();

        $this->loadJsonTranslationsFrom(__DIR__ . '/../lang');

        $this->registerTenantApiRoutes(__DIR__ . '/../routes/api.php');
    }
}
