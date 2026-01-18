<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $currentWorkspace = null;
        $user = $request->user();

        if ($user) {
            $workspaceId = session('workspace_id');

            if ($workspaceId) {
                $currentWorkspace = $user
                    ->workspaces()
                    ->where('workspaces.id', $workspaceId)
                    ->first();
            }

            if (! $currentWorkspace) {
                $currentWorkspace = $user->ownedWorkspaces()->first();
            }

            // Eager load workspaces for the user
            $user->load('ownedWorkspaces', 'workspaces');
        }

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user,
            ],
            'workspace' => $currentWorkspace,
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
