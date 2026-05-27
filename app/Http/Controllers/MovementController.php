<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class MovementController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('permission:ver productos', only: ['index', 'show']),
            new Middleware('permission:registrar movimiento', only: ['create', 'store']),
            new Middleware('permission:aprobar movimiento', only: ['aprobar']),
        ];
    }

    public function index()
    {
        // CORREGIDO: Usamos Gate::authorize de forma nativa
        Gate::authorize('viewAny', Movement::class);

        $movimientos = Movement::with('registradoPor')->orderByDesc('created_at')->paginate(10);
        return view('movements.index', compact('movimientos'));
    }

    public function create()
    {
        return view('movements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'producto'     => 'required|string|max:255',
            'tipo'         => 'required|in:entrada,salida',
            'warehouse_id' => 'required|integer|min:1',
        ]);

        $movimientoTemporal = new Movement([
            'warehouse_id' => $validated['warehouse_id'],
            'user_id'      => Auth::id(), 
            'producto'     => $validated['producto'],
            'tipo'         => $validated['tipo'],
        ]);

       
        Gate::authorize('crear', $movimientoTemporal);

        $movimientoTemporal->save();

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento registrado correctamente.');
    }

    public function show(Movement $movement)
    {
        
        Gate::authorize('view', $movement);
        return view('movements.show', compact('movement'));
    }


    public function aprobar(Movement $movement)
    {
        
        $response = Gate::inspect('aprobar', $movement);

        if ($response->denied()) {
            return redirect()->route('movements.index')
                ->with('error', 'No tienes permiso para aprobar movimientos.');
        }

        $movement->update(['aprobado' => true]);

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento aprobado correctamente.');
    }
}