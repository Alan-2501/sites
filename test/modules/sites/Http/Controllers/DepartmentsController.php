<?php

namespace App\Sites\Http\Controllers;

use App\Sites\Models\Site;
use App\Sites\Services\DepartmentsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Pull\Support\Http\ApiResponse;

class DepartmentsController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly DepartmentsService $departments) {}

    public function index(Request $request, Site $site): JsonResponse
    {
        Gate::authorize('view', $site);

        // Departments are resolved from the active site, not from an arbitrary route parameter.
        return $this->success($this->departments->bySite($request->activeSite()));
    }
}
