<?php

namespace App\Sites\Policies;

use App\Models\User;
use App\Sites\Models\Site;

class SitesPolicy
{
    public function view(User $user, Site $site): bool
    {
        return $site->users()->whereKey($user->id)->exists();
    }
}
