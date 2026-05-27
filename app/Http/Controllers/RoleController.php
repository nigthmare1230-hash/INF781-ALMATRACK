<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('permission:gestionar roles'),
        ];
    }

    public function index()
    {
        $roles = Role::where('guard_name', 'web')->with('permissions')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permisos = Permission::where('guard_name', 'web')->get();
        return view('roles.create', compact('permisos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $rol = Role::create([
            'name'       => $validated['name'],
            'guard_name' => 'web',
        ]);

        if (!empty($validated['permissions'])) {
            $permisos = Permission::whereIn('id', $validated['permissions'])
                ->where('guard_name', 'web')
                ->get();
            $rol->syncPermissions($permisos);
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', "Rol '{$rol->name}' creado correctamente.");
    }

    public function edit(Role $role)
    {
        $permisos         = Permission::where('guard_name', 'web')->get();
        $permisosDelRol   = $role->permissions->pluck('id')->toArray();
        return view('roles.edit', compact('role', 'permisos', 'permisosDelRol'));
    }

    public function update(Request $request, Role $role)
    {
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')
                ->with('error', '⚠️ Seguridad: El rol "admin" no puede ser modificado.');
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update(['name' => $validated['name']]);

        $permisos = Permission::whereIn('id', $validated['permissions'] ?? [])
            ->where('guard_name', 'web')
            ->get();

        $role->syncPermissions($permisos);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', "Rol '{$role->name}' actualizado. Caché de permisos limpiada.");
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'admin') {
            throw new \RuntimeException(
                'Intento de eliminación del rol crítico "admin" bloqueado por política de seguridad.'
            );
        }

        $nombre = $role->name;
        $role->delete();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', "Rol '{$nombre}' eliminado correctamente.");
    }
}
