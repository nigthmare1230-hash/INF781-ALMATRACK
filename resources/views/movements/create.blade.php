{{-- ARCHIVO: resources/views/movements/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Registrar Movimiento')

@section('content')
<div class="page-title">
    Registrar Movimiento <span>/ Almacén</span>
</div>

@role('almacenista')
<div class="alert alert-warning">
    ⚠️ Como almacenista, solo puedes registrar movimientos en tu almacén
    (warehouse_id = <strong>{{ auth()->user()->warehouse_id }}</strong>).
    Si introduces otro warehouse_id, el sistema retornará Error 403.
</div>
@endrole

<div class="form-card" style="max-width: 540px;">
    <form method="POST" action="{{ route('movements.store') }}">
        @csrf

        <div class="form-group">
            <label>PRODUCTO</label>
            <input type="text" name="producto" value="{{ old('producto') }}" placeholder="Nombre del producto" required>
            @error('producto')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>TIPO DE MOVIMIENTO</label>
            <select name="tipo" required>
                <option value="">— Seleccionar —</option>
                <option value="entrada" {{ old('tipo') === 'entrada' ? 'selected' : '' }}>Entrada (ingreso al almacén)</option>
                <option value="salida"  {{ old('tipo') === 'salida'  ? 'selected' : '' }}>Salida (despacho)</option>
            </select>
            @error('tipo')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>ID DE ALMACÉN</label>
            {{-- Si es almacenista, pre-llenar con su warehouse_id --}}
            <input type="number" name="warehouse_id"
                   value="{{ old('warehouse_id', auth()->user()->warehouse_id ?? '') }}"
                   min="1" required
                   @role('almacenista') readonly @endrole>
            @error('warehouse_id')<div class="form-error">{{ $message }}</div>@enderror
            @role('almacenista')
                <div style="font-size: 0.75rem; color: var(--muted); margin-top: 0.3rem; font-family: var(--mono);">
                    Campo bloqueado — solo puedes operar en tu almacén asignado.
                </div>
            @endrole
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">Registrar</button>
            <a href="{{ route('movements.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
