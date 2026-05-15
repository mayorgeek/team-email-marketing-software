<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use App\Traits\ActivityLogger;
use App\Traits\HandlesSorting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    use ActivityLogger;
    use HandlesSorting;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = User::with('permissions');
        $query = $this->applySearch($query, $search, ['name', 'email']);
        $query = $this->applySorting($query, $request, ['name', 'email', 'created_at', 'is_active'], 'created_at', 'desc');
        $users = $query->paginate(20);

        return view('admin.users.index', compact('users', 'request'));
    }

    public function create(): View
    {
        $permissions = Permission::all();
        return view('admin.users.create', compact('permissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'is_admin' => ['boolean'],
            'is_active' => ['boolean'],
            'phone' => ['nullable', 'string', 'max:20'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['is_admin'] = $request->boolean('is_admin');
        $validated['is_active'] = $request->boolean('is_active', true);

        $user = User::create($validated);

        if ($request->has('permissions')) {
            $user->permissions()->sync($request->permissions);
        }

        $this->logActivity('user_created', "Created user: {$user->name}", User::class, $user->id);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user): View
    {
        $permissions = Permission::all();
        $user->load('permissions');
        return view('admin.users.edit', compact('user', 'permissions'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'is_admin' => ['boolean'],
            'is_active' => ['boolean'],
            'phone' => ['nullable', 'string', 'max:20'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_admin'] = $request->boolean('is_admin');
        $validated['is_active'] = $request->boolean('is_active');

        $user->update($validated);

        if ($request->has('permissions')) {
            $user->permissions()->sync($request->permissions);
        }

        $this->logActivity('user_updated', "Updated user: {$user->name}", User::class, $user->id);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is_admin && User::where('is_admin', true)->count() === 1) {
            return back()->with('error', 'Cannot delete the last admin user.');
        }

        $this->logActivity('user_deleted', "Deleted user: {$user->name}", User::class, $user->id);
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function massDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array']])['ids'];

        $users = User::whereIn('id', $ids)->get();

        foreach ($users as $user) {
            if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
                return back()->with('error', 'Cannot delete the last admin user.');
            }
            $this->logActivity('user_deleted', "Deleted user: {$user->name}", User::class, $user->id);
        }

        User::whereIn('id', $users->pluck('id'))->delete();

        return redirect()->route('admin.users.index')
            ->with('success', count($users) . ' users deleted successfully.');
    }

    public function impersonate(User $user): RedirectResponse
    {
        if ($user->is_admin) {
            return back()->with('error', 'Cannot impersonate admin users.');
        }

        session()->put('impersonated_by', auth()->id());
        auth()->login($user);

        return redirect()->route('dashboard')
            ->with('success', "Impersonating {$user->name}");
    }

    public function stopImpersonating(): RedirectResponse
    {
        $adminId = session()->pull('impersonated_by');
        if ($adminId) {
            auth()->loginUsingId($adminId);
            return redirect()->route('admin.users.index')
                ->with('success', 'Stopped impersonating.');
        }

        return redirect()->route('dashboard');
    }
}
