{{-- ARCHIVO: resources/views/roles/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Nuevo Rol')

@section('content')
<div class="page-title">Nuevo Rol</div>

<div class="form-card" style="max-width: 650px;">
    <form method="POST" action="{{ route('roles.store') }}">
        @csrf

        <div class="form-group">
            <label>NOMBRE DEL ROL</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="ej: operador, auditor..." required>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>PERMISOS ASIGNADOS (guard: web)</label>
            <div class="checkbox-grid" style="margin-top: 0.5rem;">
                @foreach($permisos as $permiso)
                    <div class="checkbox-item">
                        <input type="checkbox" name="permissions[]"
                               id="perm_{{ $permiso->id }}"
                               value="{{ $permiso->id }}"
                               {{ in_array($permiso->id, old('permissions', [])) ? 'checked' : '' }}>
                        <label for="perm_{{ $permiso->id }}">{{ $permiso->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem;">
            <button type="submit" class="btn btn-primary">Crear Rol</button>
            <a href="{{ route('roles.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
