<?php

namespace Pull\Blogs\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Pull\Blogs\Http\Requests\StorePostsRequest;
use Pull\Blogs\Models\Blog;
use Pull\Blogs\Models\Post;
use Pull\Blogs\Services\PostsService;
use Pull\Support\Http\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class PostsController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly PostsService $posts)
    {
        $this->middleware('can:create,blog')->only('store');
        $this->middleware('can:update,post')->only('update');
        $this->middleware('can:delete,post')->only('destroy');
    }

    public function index(Blog $blog): JsonResponse
    {
        if (! $blog->is_active) {
            return $this->error(__('Not found.'));
        }

        return $this->success($this->posts->allForBlog($blog->id));
    }

    public function show(Blog $blog, Post $post): JsonResponse
    {
        if (! $blog->is_active ||
            ! $post->is_active ||
            $post->blog_id !== $blog->id) {
            return $this->error(__('Not found.'));
        }

        $post->loadOptional(['comments']);

        return $this->success($post);
    }

    public function store(StorePostsRequest $request, Blog $blog): JsonResponse
    {
        return $this->success($this->posts->create($blog->id, auth('api')->id(), $request->validated()), Response::HTTP_CREATED);
    }

    public function update(StorePostsRequest $request, Blog $_blog, Post $post): JsonResponse
    {
        return $this->success($this->posts->update($post, $request->validated()));
    }

    public function destroy(Blog $_blog, Post $post): JsonResponse
    {
        $this->posts->delete($post);

        return $this->noContent();
    }
}
