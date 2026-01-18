<?php

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user without workspace is redirected to create workspace', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('dashboard'));

    $response->assertRedirect(route('workspaces.create'));
});

test('user can view workspace creation form', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('workspaces.create'));

    $response->assertOk();
});

test('user can create a workspace', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('workspaces.store'), [
            'name' => 'My Workspace',
            'slug' => 'my-workspace',
            'description' => 'A test workspace',
        ]);

    $response->assertRedirect(route('dashboard'));

    expect($user->ownedWorkspaces()->count())->toBe(1);
    expect($user->ownedWorkspaces()->first()->name)->toBe('My Workspace');
    expect($user->ownedWorkspaces()->first()->slug)->toBe('my-workspace');
});

test('workspace creation requires name', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('workspaces.store'), [
            'slug' => 'my-workspace',
        ]);

    $response->assertSessionHasErrors('name');
});

test('workspace creation requires slug', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('workspaces.store'), [
            'name' => 'My Workspace',
        ]);

    $response->assertSessionHasErrors('slug');
});

test('workspace slug must be unique', function () {
    $user = User::factory()->create();

    $workspace = Workspace::factory()->create(['slug' => 'my-workspace']);

    $response = $this
        ->actingAs($user)
        ->post(route('workspaces.store'), [
            'name' => 'Another Workspace',
            'slug' => 'my-workspace',
        ]);

    $response->assertSessionHasErrors('slug');
});

test('user can access dashboard after creating workspace', function () {
    $user = User::factory()->create();

    $workspace = Workspace::factory()->create(['owner_id' => $user->id]);
    $workspace->members()->attach($user->id, ['role' => 'admin']);

    $response = $this
        ->actingAs($user)
        ->get(route('dashboard'));

    $response->assertOk();
});

test('workspace owner is automatically added as admin member', function () {
    $user = User::factory()->create();

    $this
        ->actingAs($user)
        ->post(route('workspaces.store'), [
            'name' => 'My Workspace',
            'slug' => 'my-workspace',
        ]);

    $workspace = $user->ownedWorkspaces()->first();

    expect($workspace->members()->count())->toBe(1);
    expect($workspace->members()->first()->id)->toBe($user->id);
    expect($workspace->members()->first()->pivot->role)->toBe('admin');
});

test('user can list their workspaces', function () {
    $user = User::factory()->create();

    $workspace1 = Workspace::factory()->create(['owner_id' => $user->id]);
    $workspace2 = Workspace::factory()->create(['owner_id' => $user->id]);

    $workspace1->members()->attach($user->id, ['role' => 'admin']);
    $workspace2->members()->attach($user->id, ['role' => 'member']);

    $response = $this
        ->actingAs($user)
        ->get(route('workspaces.index'));

    $response->assertOk();
    $response->assertPropValue('workspaces', fn ($workspaces) => count($workspaces) >= 2);
});

test('user can switch between workspaces', function () {
    $user = User::factory()->create();

    $workspace1 = Workspace::factory()->create(['owner_id' => $user->id]);
    $workspace2 = Workspace::factory()->create();

    $workspace1->members()->attach($user->id, ['role' => 'admin']);
    $workspace2->members()->attach($user->id, ['role' => 'member']);

    $response = $this
        ->actingAs($user)
        ->post(route('workspaces.switch', $workspace2->id));

    $response->assertRedirect(route('dashboard'));

    expect(session('workspace_id'))->toBe($workspace2->id);
});

test('user cannot switch to workspace they do not have access to', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('workspaces.switch', $workspace->id));

    $response->assertForbidden();
});
