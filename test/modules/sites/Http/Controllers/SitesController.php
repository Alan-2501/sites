<?php

namespace App\Sites\Http\Controllers;

use App\Sites\Http\Requests\StoreSiteRequest;
use App\Sites\Models\Site;
use App\Sites\Services\SitesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Pull\Support\Http\ApiResponse;

class SitesController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly SitesService $sites) {}

    public function index(): JsonResponse
    {
        return $this->success($this->sites->allForUser(auth('api')->user()));
    }

    public function store(StoreSiteRequest $request): JsonResponse
    {
        $site = $this->sites->createForUser(auth('api')->user(), $request->validated());

        return $this->success($site, 201);
    }

    public function show(Site $site): JsonResponse
    {
        Gate::authorize('view', $site);

        if (! $site->is_active) {
            return $this->error(__('Not found.'));
        }

        return $this->success($site);
    }
}
