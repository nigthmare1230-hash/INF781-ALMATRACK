{{-- ARCHIVO: resources/views/errors/403.blade.php --}}
{{-- Página de error 403 personalizada con mensaje claro --}}
@extends('layouts.app')
@section('title', 'Acceso Denegado')

@section('content')
<div style="text-align: center; padding: 4rem 2rem;">
    <div style="font-family: var(--mono); font-size: 5rem; font-weight: 700; color: var(--danger); line-height: 1; margin-bottom: 1rem;">
        403
    </div>
    <div style="font-size: 1.4rem; font-weight: 600; margin-bottom: 0.75rem;">
        Acceso Denegado
    </div>
    <div style="color: var(--muted); font-size: 0.95rem; margin-bottom: 0.5rem;">
        No tienes los permisos necesarios para acceder a esta sección.
    </div>
    @if(isset($mensaje))
        <div style="font-family: var(--mono); font-size: 0.8rem; color: var(--danger); background: rgba(239,68,68,.1); padding: 0.75rem 1.25rem; border-radius: 6px; display: inline-block; margin-bottom: 2rem; border: 1px solid rgba(239,68,68,.3);">
            {{ $mensaje }}
        </div>
    @endif
    <div style="color: var(--muted); font-size: 0.85rem; margin-bottom: 2rem; max-width: 480px; margin-left: auto; margin-right: auto;">
        El sistema de autorización de AlmaTrack bloqueó esta solicitud.
        Si crees que esto es un error, contacta al administrador del sistema.
    </div>
    <div style="display: flex; gap: 0.75rem; justify-content: center;">
        <a href="{{ route('dashboard') }}" class="btn btn-primary">← Ir al Dashboard</a>
        @auth
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Ver Productos</a>
        @endauth
    </div>

    @auth
    <div style="margin-top: 3rem; padding: 1rem; border: 1px dashed var(--border); border-radius: 6px; display: inline-block; font-size: 0.78rem; color: var(--muted); font-family: var(--mono);">
        Usuario: {{ auth()->user()->email }} |
        Roles: {{ auth()->user()->getRoleNames()->implode(', ') }}
    </div>
    @endauth
</div>
@endsection
