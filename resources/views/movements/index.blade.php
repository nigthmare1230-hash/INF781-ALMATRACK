{{-- ARCHIVO: resources/views/movements/index.blade.php --}}
{{-- PARTE C — Directivas @can y @role para ocultar botones --}}
@extends('layouts.app')
@section('title', 'Movimientos')

@section('content')
<div class="page-title">
    Movimientos <span>/ Control de almacén</span>
</div>

<div class="actions-row">
    <div style="font-size: 0.85rem; color: var(--muted);">
        {{ $movimientos->total() }} movimiento(s) registrado(s)
    </div>
    {{-- PARTE C — Botón CREAR oculto si no tiene permiso 'registrar movimiento' --}}
    @can('registrar movimiento')
        <a href="{{ route('movements.create') }}" class="btn btn-primary">+ Registrar Movimiento</a>
    @endcan
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th>Almacén</th>
                <th>Registrado por</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movimientos as $mov)
            <tr>
                <td style="font-family: var(--mono); color: var(--muted);">{{ $mov->id }}</td>
                <td style="font-weight: 500;">{{ $mov->producto }}</td>
                <td>
                    <span class="badge {{ $mov->tipo === 'entrada' ? 'badge-success' : 'badge-info' }}">
                        {{ $mov->tipo }}
                    </span>
                </td>
                <td style="font-family: var(--mono);">WH-{{ $mov->warehouse_id }}</td>
                <td style="color: var(--muted);">{{ $mov->registradoPor?->name ?? '—' }}</td>
                <td>
                    @if($mov->aprobado)
                        <span class="badge badge-success">Aprobado</span>
                    @else
                        <span class="badge badge-warning">Pendiente</span>
                    @endif
                </td>
                <td>
                    <div style="display: flex; gap: 0.4rem;">
                        {{-- PARTE C — Botón APROBAR: solo visible con permiso 'aprobar movimiento' --}}
                        @can('aprobar movimiento')
                            @if(!$mov->aprobado)
                                <form method="POST" action="{{ route('movements.aprobar', $mov) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm">Aprobar</button>
                                </form>
                            @endif
                        @endcan

                        {{-- PARTE C — @role para mostrar info de contexto --}}
                        @role('almacenista')
                            @if($mov->warehouse_id == auth()->user()->warehouse_id)
                                <span class="badge badge-info" title="Este movimiento es de tu almacén">MI ALM.</span>
                            @endif
                        @endrole
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: var(--muted); padding: 2rem;">
                    No hay movimientos registrados. <a href="{{ route('movements.create') }}" style="color: var(--accent);">Registrar el primero</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $movimientos->links() }}</div>

<div style="margin-top: 1.5rem; padding: 1rem; border: 1px dashed var(--border); border-radius: 6px; font-size: 0.8rem; color: var(--muted);">
    <strong style="color: var(--accent); font-family: var(--mono);">PARTE C — Nota:</strong>
    El botón "Aprobar" solo aparece si el usuario tiene permiso 'aprobar movimiento' (admin/supervisor).
    El almacenista solo puede registrar movimientos en su propio almacén (warehouse_id={{ auth()->user()->warehouse_id ?? 'N/A' }}).
</div>
@endsection
