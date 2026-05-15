<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Traits\ActivityLogger;
use App\Traits\HandlesSorting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends Controller
{
    use ActivityLogger;
    use HandlesSorting;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = Permission::withCount('users');
        $query = $this->applySearch($query, $search, ['slug', 'name', 'description']);
        $query = $this->applySorting($query, $request, ['slug', 'name', 'created_at', 'users_count'], 'created_at', 'desc');
        $permissions = $query->paginate(20);

        return view('admin.permissions.index', compact('permissions', 'request'));
    }

    public function create(): View
    {
        return view('admin.permissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:255', 'unique:permissions'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Permission::create($validated);

        $this->logActivity('permission_created', "Created permission: {$validated['name']}");

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    public function edit(Permission $permission): View
    {
        return view('admin.permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:255', 'unique:permissions,slug,' . $permission->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $permission->update($validated);

        $this->logActivity('permission_updated', "Updated permission: {$validated['name']}");

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    public function massDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array']])['ids'];

        $permissions = Permission::whereIn('id', $ids)->get();

        foreach ($permissions as $permission) {
            $this->logActivity('permission_deleted', "Deleted permission: {$permission->name}");
        }

        Permission::whereIn('id', $permissions->pluck('id'))->delete();

        return redirect()->route('admin.permissions.index')
            ->with('success', count($permissions) . ' permissions deleted successfully.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $this->logActivity('permission_deleted', "Deleted permission: {$permission->name}");
        $permission->delete();

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }
}
