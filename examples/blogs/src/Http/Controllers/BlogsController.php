<?php

namespace Pull\Blogs\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Pull\Blogs\Http\Requests\StoreBlogsRequest;
use Pull\Blogs\Models\Blog;
use Pull\Blogs\Services\BlogsService;
use Pull\Support\Http\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class BlogsController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly BlogsService $blogs)
    {
        $this->middleware('can:update,blog')->only('update');
        $this->middleware('can:delete,blog')->only('destroy');
    }

    public function index(): JsonResponse
    {
        return $this->success($this->blogs->all());
    }

    public function show(Blog $blog): JsonResponse
    {
        if (! $blog->is_active) {
            return $this->error(__('Not found.'));
        }

        return $this->success($this->blogs->summary($blog));
    }

    public function store(StoreBlogsRequest $request): JsonResponse
    {
        return $this->success($this->blogs->create($request->validated(), auth('api')->id()), Response::HTTP_CREATED);
    }

    public function update(StoreBlogsRequest $request, Blog $blog): JsonResponse
    {
        return $this->success($this->blogs->update($blog, $request->validated()));
    }

    public function destroy(Blog $blog): JsonResponse
    {
        $this->blogs->delete($blog);

        return $this->noContent();
    }
}
