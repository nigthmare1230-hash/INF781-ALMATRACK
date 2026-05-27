{{-- ARCHIVO: resources/views/dashboard.blade.php --}}
{{-- Dashboard principal: muestra usuario, roles y permisos actuales --}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-title">
    Dashboard <span>/ Panel de Control</span>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.5rem;">
    {{-- Tarjeta de usuario --}}
    <div class="form-card">
        <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
            👤 Sesión Activa
        </div>
        <div style="font-size: 1.3rem; font-weight: 600; margin-bottom: 0.4rem;">{{ $user->name }}</div>
        <div style="color: var(--muted); font-size: 0.85rem; margin-bottom: 1rem;">{{ $user->email }}</div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; margin-bottom: 1rem;">
            @foreach($roles as $rol)
                <span class="badge badge-warning">{{ $rol }}</span>
            @endforeach
        </div>

        @if($user->warehouse_id)
            <div style="font-size: 0.82rem; color: var(--muted); font-family: var(--mono);">
                warehouse_id: <span style="color: var(--accent);">{{ $user->warehouse_id }}</span>
            </div>
        @endif
    </div>

    {{-- Tarjeta de permisos --}}
    <div class="form-card">
        <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
            🔐 Permisos Activos
        </div>
        @if($permisos->count() > 0)
            <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                @foreach($permisos as $permiso)
                    <span class="badge badge-success">{{ $permiso }}</span>
                @endforeach
            </div>
        @else
            <div style="color: var(--muted); font-size: 0.85rem;">Sin permisos asignados.</div>
        @endif
    </div>
</div>

{{-- Accesos rápidos según permisos --}}
<div class="form-card">
    <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
        ⚡ Accesos rápidos
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
        @can('ver productos')
            <a href="{{ route('products.index') }}" class="btn btn-primary">📦 Ver Productos</a>
        @endcan
        @can('registrar movimiento')
            <a href="{{ route('movements.create') }}" class="btn btn-secondary">➕ Registrar Movimiento</a>
        @endcan
        @can('gestionar roles')
            <a href="{{ route('roles.index') }}" class="btn btn-ghost">🛡️ Gestionar Roles</a>
        @endcan
        @cannot('ver productos')
            <div class="alert alert-warning" style="margin: 0; flex: 1;">
                No tienes permisos para acceder al sistema. Contacta al administrador.
            </div>
        @endcannot
    </div>
</div>

{{-- Info del sistema --}}
<div style="margin-top: 1.5rem; padding: 1rem; border: 1px solid var(--border); border-radius: 6px; font-family: var(--mono); font-size: 0.75rem; color: var(--muted);">
    <div style="margin-bottom: 0.3rem;">AlmaTrack SRL · Sistema de Control de Inventario</div>
    <div>Laravel 13 · Spatie Permission ^7.0 · Guard activo: <span style="color: var(--accent);">web</span></div>
</div>
@endsection
{{-- ARCHIVO: resources/views/dashboard.blade.php --}}
{{-- Dashboard principal: muestra usuario, roles y permisos actuales --}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-title">
    Dashboard <span>/ Panel de Control</span>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.5rem;">
    {{-- Tarjeta de usuario --}}
    <div class="form-card">
        <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
            👤 Sesión Activa
        </div>
        <div style="font-size: 1.3rem; font-weight: 600; margin-bottom: 0.4rem;">{{ $user->name }}</div>
        <div style="color: var(--muted); font-size: 0.85rem; margin-bottom: 1rem;">{{ $user->email }}</div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; margin-bottom: 1rem;">
            @foreach($roles as $rol)
                <span class="badge badge-warning">{{ $rol }}</span>
            @endforeach
        </div>

        @if($user->warehouse_id)
            <div style="font-size: 0.82rem; color: var(--muted); font-family: var(--mono);">
                warehouse_id: <span style="color: var(--accent);">{{ $user->warehouse_id }}</span>
            </div>
        @endif
    </div>

    {{-- Tarjeta de permisos --}}
    <div class="form-card">
        <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
            🔐 Permisos Activos
        </div>
        @if($permisos->count() > 0)
            <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                @foreach($permisos as $permiso)
                    <span class="badge badge-success">{{ $permiso }}</span>
                @endforeach
            </div>
        @else
            <div style="color: var(--muted); font-size: 0.85rem;">Sin permisos asignados.</div>
        @endif
    </div>
</div>

{{-- Accesos rápidos según permisos --}}
<div class="form-card">
    <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
        ⚡ Accesos rápidos
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
        @can('ver productos')
            <a href="{{ route('products.index') }}" class="btn btn-primary">📦 Ver Productos</a>
        @endcan
        @can('registrar movimiento')
            <a href="{{ route('movements.create') }}" class="btn btn-secondary">➕ Registrar Movimiento</a>
        @endcan
        @can('gestionar roles')
            <a href="{{ route('roles.index') }}" class="btn btn-ghost">🛡️ Gestionar Roles</a>
        @endcan
        @cannot('ver productos')
            <div class="alert alert-warning" style="margin: 0; flex: 1;">
                No tienes permisos para acceder al sistema. Contacta al administrador.
            </div>
        @endcannot
    </div>
</div>

{{-- Info del sistema --}}
<div style="margin-top: 1.5rem; padding: 1rem; border: 1px solid var(--border); border-radius: 6px; font-family: var(--mono); font-size: 0.75rem; color: var(--muted);">
    <div style="margin-bottom: 0.3rem;">AlmaTrack SRL · Sistema de Control de Inventario</div>
    <div>Laravel 13 · Spatie Permission ^7.0 · Guard activo: <span style="color: var(--accent);">web</span></div>
</div>
@endsection
{{-- ARCHIVO: resources/views/dashboard.blade.php --}}
{{-- Dashboard principal: muestra usuario, roles y permisos actuales --}}
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-title">
    Dashboard <span>/ Panel de Control</span>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.5rem;">
    {{-- Tarjeta de usuario --}}
    <div class="form-card">
        <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
            👤 Sesión Activa
        </div>
        <div style="font-size: 1.3rem; font-weight: 600; margin-bottom: 0.4rem;">{{ $user->name }}</div>
        <div style="color: var(--muted); font-size: 0.85rem; margin-bottom: 1rem;">{{ $user->email }}</div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; margin-bottom: 1rem;">
            @foreach($roles as $rol)
                <span class="badge badge-warning">{{ $rol }}</span>
            @endforeach
        </div>

        @if($user->warehouse_id)
            <div style="font-size: 0.82rem; color: var(--muted); font-family: var(--mono);">
                warehouse_id: <span style="color: var(--accent);">{{ $user->warehouse_id }}</span>
            </div>
        @endif
    </div>

    {{-- Tarjeta de permisos --}}
    <div class="form-card">
        <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
            🔐 Permisos Activos
        </div>
        @if($permisos->count() > 0)
            <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                @foreach($permisos as $permiso)
                    <span class="badge badge-success">{{ $permiso }}</span>
                @endforeach
            </div>
        @else
            <div style="color: var(--muted); font-size: 0.85rem;">Sin permisos asignados.</div>
        @endif
    </div>
</div>

{{-- Accesos rápidos según permisos --}}
<div class="form-card">
    <div style="font-family: var(--mono); font-size: 0.7rem; color: var(--muted); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem;">
        ⚡ Accesos rápidos
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
        @can('ver productos')
            <a href="{{ route('products.index') }}" class="btn btn-primary">📦 Ver Productos</a>
        @endcan
        @can('registrar movimiento')
            <a href="{{ route('movements.create') }}" class="btn btn-secondary">➕ Registrar Movimiento</a>
        @endcan
        @can('gestionar roles')
            <a href="{{ route('roles.index') }}" class="btn btn-ghost">🛡️ Gestionar Roles</a>
        @endcan
        @cannot('ver productos')
            <div class="alert alert-warning" style="margin: 0; flex: 1;">
                No tienes permisos para acceder al sistema. Contacta al administrador.
            </div>
        @endcannot
    </div>
</div>

{{-- Info del sistema --}}
<div style="margin-top: 1.5rem; padding: 1rem; border: 1px solid var(--border); border-radius: 6px; font-family: var(--mono); font-size: 0.75rem; color: var(--muted);">
    <div style="margin-bottom: 0.3rem;">AlmaTrack SRL · Sistema de Control de Inventario</div>
    <div>Laravel 13 · Spatie Permission ^7.0 · Guard activo: <span style="color: var(--accent);">web</span></div>
</div>
@endsection
