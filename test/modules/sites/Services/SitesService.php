<?php

namespace App\Sites\Services;

use App\Models\User;
use App\Sites\Models\Site;
use Illuminate\Pagination\LengthAwarePaginator;

class SitesService
{
    public function all(): LengthAwarePaginator
    {
        return Site::where('is_active', true)
            ->orderBy('name')
            ->paginate(15);
    }

    public function allForUser(User $user): LengthAwarePaginator
    {
        return Site::whereHas('users', fn ($query) => $query->whereKey($user->id))
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(15);
    }

    public function createForUser(User $user, array $data): Site
    {
        $site = Site::create($data);
        $site->users()->attach($user->id);

        return $site;
    }
}
