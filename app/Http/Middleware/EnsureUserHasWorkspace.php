<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasWorkspace
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return $next($request);
        }

        // Check if user has any workspaces (owned or member of)
        $hasWorkspace = $request->user()
            ->ownedWorkspaces()
            ->exists()
            || $request->user()
                ->workspaces()
                ->exists();

        if (! $hasWorkspace) {
            return redirect()->route('workspaces.create');
        }

        return $next($request);
    }
}
