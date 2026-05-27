{{-- ARCHIVO: resources/views/products/show.blade.php --}}
@extends('layouts.app')
@section('title', $product->nombre)

@section('content')
<div class="page-title">
    Producto <span>/ {{ $product->nombre }}</span>
</div>
<div class="form-card" style="max-width: 500px;">
    <div style="margin-bottom: 1rem;">
        <label>NOMBRE</label>
        <div style="font-size: 1.1rem; font-weight: 600; color: var(--text); margin-top: 0.3rem;">{{ $product->nombre }}</div>
    </div>
    <div style="margin-bottom: 1rem;">
        <label>DESCRIPCIÓN</label>
        <div style="color: var(--muted);">{{ $product->descripcion ?? '—' }}</div>
    </div>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
        <div>
            <label>STOCK</label>
            <div style="font-family: var(--mono); font-size: 1.1rem; color: var(--accent);">{{ $product->stock }}</div>
        </div>
        <div>
            <label>PRECIO</label>
            <div style="font-family: var(--mono); font-size: 1.1rem;">Bs. {{ number_format($product->precio, 2) }}</div>
        </div>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('products.index') }}" class="btn btn-ghost">← Volver</a>
        @can('editar productos')
            <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary">Editar</a>
        @endcan
    </div>
</div>
@endsection
