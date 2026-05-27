@extends('layouts.app')
@section('title', 'Productos')

@section('content')
<div class="page-title">
    Productos <span>/ Inventario</span>
</div>

<div class="actions-row">
    <div style="font-size: 0.85rem; color: var(--muted);">
        {{ $productos->total() }} producto(s) en el sistema
    </div>
    
    @can('crear productos')
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
    @endcan
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Stock</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->descripcion ?? '—' }}</td>
                <td>{{ $producto->stock }}</td>
                <td>{{ number_format($producto->precio, 2) }}</td>
                <td>
                    <div style="display: flex; gap: 0.4rem;">
                        @can('ver productos')
                            <a href="{{ route('products.show', $producto) }}" class="btn btn-sm">Ver</a>
                        @endcan

                        @can('editar productos')
                            <a href="{{ route('products.edit', $producto) }}" class="btn btn-sm">Editar</a>
                        @endcan

                        @can('eliminar productos')
                            <form method="POST" action="{{ route('products.destroy', $producto) }}" onsubmit="return confirm('¿Eliminar?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No hay productos.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $productos->links() }}

@endsection