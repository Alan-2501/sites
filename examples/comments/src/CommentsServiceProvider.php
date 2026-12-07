<?php

namespace Pull\Comments;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Pull\Comments\Models\Comment;
use Pull\Comments\Policies\CommentsPolicy;
use Pull\Support\Traits\RegistersTenantApiRoutes;

class CommentsServiceProvider extends ServiceProvider
{
    use RegistersTenantApiRoutes;

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/comments.php', 'comments');
    }

    public function boot(): void
    {
        if (! config('comments.enabled')) {
            return;
        }

        Gate::policy(Comment::class, CommentsPolicy::class);

        Relationships::register();

        $this->loadJsonTranslationsFrom(__DIR__ . '/../lang');

        $this->registerTenantApiRoutes(__DIR__ . '/../routes/api.php');
    }
}
