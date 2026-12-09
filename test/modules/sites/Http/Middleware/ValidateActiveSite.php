<?php

namespace App\Sites\Http\Middleware;

use App\Sites\Models\Site;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateActiveSite
{
    public function handle(Request $request, Closure $next): Response
    {
        $siteId = $request->header('X-Active-Site');

        if (! $siteId) {
            return response()->json([
                'message' => __('X-Active-Site header is required.'),
                'errors'  => ['x-active-site' => [__('The X-Active-Site header is required.')]],
            ], 422);
        }

        $site = Site::query()
            ->where(fn ($query) => $query->where('id', $siteId)->orWhere('slug', $siteId))
            ->first();

        if (! $site || ! $site->is_active) {
            return response()->json([
                'message' => __('Not found.'),
                'errors'  => ['x-active-site' => [__('Not found.')]],
            ], 422);
        }

        // The active site must belong to the authenticated user.
        $user = $request->user();
        if (! $site->users()->whereKey($user->id)->exists()) {
            return response()->json(['message' => __('Forbidden.')], 403);
        }

        // Keep nested site routes scoped to the active site selected by the client.
        if (! $this->routeSiteMatchesActiveSite($request->route('site'), $site)) {
            return response()->json(['message' => __('Not found.')], 404);
        }

        $request->attributes->set('activeSite', $site);

        return $next($request);
    }

    // Route model binding may provide a Site instance or a raw route value.
    private function routeSiteMatchesActiveSite(mixed $routeSite, Site $activeSite): bool
    {
        // Routes without a {site} parameter only need the active-site access check above.
        if ($routeSite === null) {
            return true;
        }

        // Bound Site models can be compared by identity, avoiding slug/id ambiguity.
        if ($routeSite instanceof Site) {
            return $routeSite->is($activeSite);
        }

        // Raw route values are accepted only when they identify the active site.
        return in_array((string) $routeSite, [(string) $activeSite->getKey(), $activeSite->slug], true);
    }
}
