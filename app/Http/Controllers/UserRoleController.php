<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'permissions'])->orderBy('id')->get();
        $roles = Role::with('permissions')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::whereIn('name', ['Jugador', 'Capitan', 'Administrador'])->get();
        $permissions = Permission::orderBy('name')->get();

        return view('users.create', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->assignRole($data['role']);

        $selectedPermissions = $data['permissions'] ?? Role::findByName($data['role'])->permissions->pluck('name')->toArray();

        if ($data['role'] !== 'Administrador') {
            $selectedPermissions = array_values(array_diff($selectedPermissions, ['gestionar usuarios']));
        }

        $user->syncPermissions($selectedPermissions);

        return redirect()->route('users.index')->with('success', 'Usuario creado con rol y permisos asignados.');
    }

    public function show(User $user)
    {
        $user->load(['roles', 'permissions']);

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::whereIn('name', ['Jugador', 'Capitan', 'Administrador'])->get();
        $permissions = Permission::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles', 'permissions'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $updatePayload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if ($request->filled('password')) {
            $updatePayload['password'] = Hash::make($data['password']);
        }

        $user->update($updatePayload);
        $user->syncRoles([$data['role']]);

        $selectedPermissions = $data['permissions'] ?? [];

        if ($data['role'] !== 'Administrador') {
            $selectedPermissions = array_values(array_diff($selectedPermissions, ['gestionar usuarios']));
        }

        $user->syncPermissions($selectedPermissions);

        return redirect()->route('users.index')->with('success', 'Permisos y rol actualizados correctamente.');
    }

    public function destroy(User $user)
    {
        if ((int) Auth::id() === $user->id)
        {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado.');
    }
}
