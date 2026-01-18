<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkspaceCreateRequest;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WorkspaceController extends Controller
{
    /**
     * Show the form to create a new workspace.
     */
    public function create(): Response
    {
        return Inertia::render('Workspace/Create');
    }

    /**
     * Store a newly created workspace.
     */
    public function store(WorkspaceCreateRequest $request): RedirectResponse
    {
        $workspace = $request->user()->ownedWorkspaces()->create(
            $request->validated()
        );

        // Add the owner as a member with admin role
        $workspace->members()->attach($request->user()->id, ['role' => 'admin']);

        return to_route('dashboard');
    }

    /**
     * Show all workspaces for the user.
     */
    public function index(Request $request): Response
    {
        $ownedWorkspaces = $request->user()->ownedWorkspaces()->get();
        $memberWorkspaces = $request->user()->workspaces()->get();

        $workspaces = $ownedWorkspaces->merge($memberWorkspaces)->unique('id');

        return Inertia::render('Workspace/Index', [
            'workspaces' => $workspaces,
        ]);
    }

    /**
     * Switch to a workspace.
     */
    public function switch(Request $request, Workspace $workspace): RedirectResponse
    {
        // Check if user has access to this workspace
        $hasAccess = $workspace->members()
            ->where('user_id', $request->user()->id)
            ->exists()
            || $workspace->owner_id === $request->user()->id;

        if (! $hasAccess) {
            abort(403, 'Unauthorized to access this workspace');
        }

        session(['workspace_id' => $workspace->id]);

        return to_route('dashboard');
    }
}
