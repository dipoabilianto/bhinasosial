<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')
            ->latest()
            ->paginate(20)
            ->through(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'is_active' => $user->is_active,
                'roles' => $user->roles->pluck('name'),
                'userable_type' => $user->userable_type ? class_basename($user->userable_type) : null,
            ]);

        return Inertia::render('Admin/User/Index', [
            'users' => $users,
        ]);
    }

    public function edit(User $user)
    {
        $user->load('roles');

        return Inertia::render('Admin/User/Form', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
            ],
            'all_roles' => Role::all()->pluck('name'),
            'user_roles' => $user->roles->pluck('name'),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => 'array',
            'roles.*' => 'string|exists:roles,name',
        ]);

        $user->syncRoles($validated['roles'] ?? []);

        return redirect()->route('admin.users.index')
            ->with('success', 'Role user berhasil diperbarui.');
    }
}
