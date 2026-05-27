{{-- ARCHIVO: resources/views/roles/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Editar Rol')

@section('content')
<div class="page-title">
    Editar Rol <span>/ {{ $role->name }}</span>
</div>

<div class="form-card" style="max-width: 650px;">
    <form method="POST" action="{{ route('roles.update', $role) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label>NOMBRE DEL ROL</label>
            <input type="text" name="name" value="{{ old('name', $role->name) }}" required>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>PERMISOS (guard: web) — Caché se limpia al guardar</label>
            <div class="checkbox-grid" style="margin-top: 0.5rem;">
                @foreach($permisos as $permiso)
                    <div class="checkbox-item">
                        <input type="checkbox"
                               name="permissions[]"
                               id="perm_{{ $permiso->id }}"
                               value="{{ $permiso->id }}"
                               {{ in_array($permiso->id, old('permissions', $permisosDelRol)) ? 'checked' : '' }}>
                        <label for="perm_{{ $permiso->id }}">{{ $permiso->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem;">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('roles.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>

<div style="margin-top: 1rem; padding: 0.75rem 1rem; border: 1px dashed var(--border); border-radius: 6px; font-size: 0.78rem; color: var(--muted);">
    <strong style="color: var(--accent); font-family: var(--mono);">PARTE E — Punto 15:</strong>
    Al guardar, el controlador llama a <code>PermissionRegistrar::forgetCachedPermissions()</code>
    para que los cambios apliquen inmediatamente en producción sin reiniciar el servidor.
</div>
@endsection
