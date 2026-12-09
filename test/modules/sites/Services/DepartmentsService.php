<?php

namespace App\Sites\Services;

use App\Sites\Models\Department;
use App\Sites\Models\Site;
use Illuminate\Pagination\LengthAwarePaginator;

class DepartmentsService
{
    public function all(): LengthAwarePaginator
    {
        return Department::where('is_active', true)
            ->orderByDesc('created_at')
            ->paginate(15);
    }

    public function bySite(Site $site): LengthAwarePaginator
    {
        return Department::where('site_id', $site->id)
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->paginate(15);
    }
}
