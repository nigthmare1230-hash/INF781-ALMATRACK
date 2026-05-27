{{-- ARCHIVO: resources/views/products/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Editar Producto')

@section('content')
<div class="page-title">
    Editar Producto <span>/ {{ $product->nombre }}</span>
</div>

<div class="form-card" style="max-width: 600px;">
    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label>NOMBRE DEL PRODUCTO</label>
            <input type="text" name="nombre" value="{{ old('nombre', $product->nombre) }}" required>
            @error('nombre')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>DESCRIPCIÓN</label>
            <textarea name="descripcion" rows="3">{{ old('descripcion', $product->descripcion) }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label>STOCK</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                @error('stock')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>PRECIO (Bs.)</label>
                <input type="number" name="precio" value="{{ old('precio', $product->precio) }}" min="0" step="0.01" required>
                @error('precio')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem;">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
