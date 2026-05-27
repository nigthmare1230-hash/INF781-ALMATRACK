{{-- ARCHIVO: resources/views/roles/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestión de Roles')

@section('content')
<div class="page-title">
    Roles <span>/ Gestión dinámica</span>
</div>

<div class="actions-row">
    <div style="font-size: 0.85rem; color: var(--muted);">{{ $roles->count() }} rol(es) en el sistema</div>
    <a href="{{ route('roles.create') }}" class="btn btn-primary">+ Nuevo Rol</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Rol</th>
                <th>Guard</th>
                <th>Permisos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $rol)
            <tr>
                <td>
                    <strong style="font-family: var(--mono);">{{ $rol->name }}</strong>
                    @if($rol->name === 'admin')
                        <span class="badge badge-danger" style="margin-left: 0.5rem;">PROTEGIDO</span>
                    @endif
                </td>
                <td><span class="badge badge-info">{{ $rol->guard_name }}</span></td>
                <td>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.3rem;">
                        @forelse($rol->permissions as $perm)
                            <span class="badge badge-success">{{ $perm->name }}</span>
                        @empty
                            <span style="color: var(--muted); font-size: 0.8rem;">Sin permisos</span>
                        @endforelse
                    </div>
                </td>
                <td>
                    <div style="display: flex; gap: 0.4rem;">
                        @if($rol->name !== 'admin')
                            <a href="{{ route('roles.edit', $rol) }}" class="btn btn-secondary btn-sm">Editar</a>
                            <form method="POST" action="{{ route('roles.destroy', $rol) }}"
                                  onsubmit="return confirm('¿Eliminar el rol {{ $rol->name }}? Esta acción no se puede deshacer.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        @else
                            <span style="font-size: 0.75rem; color: var(--muted); font-family: var(--mono);">
                                No editable (rol crítico)
                            </span>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top: 1.5rem; padding: 1rem; border: 1px dashed var(--border); border-radius: 6px; font-size: 0.8rem; color: var(--muted);">
    <strong style="color: var(--accent); font-family: var(--mono);">PARTE E — Nota de seguridad:</strong>
    El rol "admin" está protegido y no puede editarse ni eliminarse.
    Tras cada cambio de permisos, Spatie limpia su caché automáticamente mediante
    <code>PermissionRegistrar::forgetCachedPermissions()</code>.
</div>
@endsection
