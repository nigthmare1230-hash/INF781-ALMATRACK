{{-- ARCHIVO: resources/views/products/create.blade.php --}}
{{-- PARTE B: este formulario no debería ser accesible porque el middleware --}}
{{-- bloquea antes. Solo existe para demostrar el 403. --}}
@extends('layouts.app')
@section('title', 'Nuevo Producto')
@section('content')
<div class="page-title">Nuevo Producto</div>
<div class="form-card" style="max-width: 600px;">
    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        <div class="form-group">
            <label>NOMBRE</label>
            <input type="text" name="nombre" required>
        </div>
        <div class="form-group">
            <label>DESCRIPCIÓN</label>
            <textarea name="descripcion" rows="3"></textarea>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label>STOCK</label>
                <input type="number" name="stock" value="0" min="0" required>
            </div>
            <div class="form-group">
                <label>PRECIO (Bs.)</label>
                <input type="number" name="precio" value="0" min="0" step="0.01" required>
            </div>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">Crear</button>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
