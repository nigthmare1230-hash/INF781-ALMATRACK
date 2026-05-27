<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movement;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiProductController extends Controller
{

    public function index(): JsonResponse
    {
        $productos = Product::select('id', 'nombre', 'stock', 'precio')->get();

        return response()->json([
            'success'   => true,
            'guard'     => 'api',
            'usuario'   => auth('sanctum')->user()->name,
            'productos' => $productos,
            'total'     => $productos->count(),
        ]);
    }


    public function confirmarEntrega(Request $request, int $id): JsonResponse
    {
        
        $movimiento = Movement::find($id);

        if (!$movimiento) {
            return response()->json([
                'success' => false,
                'error'   => 'Movimiento/entrega no encontrado.',
            ], 404);
        }

        if ($movimiento->tipo !== 'salida') {
            return response()->json([
                'success' => false,
                'error'   => 'Solo se pueden confirmar entregas de tipo "salida".',
            ], 422);
        }

    
        return response()->json([
            'success'    => true,
            'mensaje'    => "Entrega #{$id} confirmada por el repartidor.",
            'confirmado_por' => auth('sanctum')->user()->name,
            'movimiento' => [
                'id'       => $movimiento->id,
                'producto' => $movimiento->producto,
                'tipo'     => $movimiento->tipo,
                'aprobado' => $movimiento->aprobado,
            ],
        ]);
    }


    public function intentarCrear(Request $request): JsonResponse
    {

        return response()->json(['mensaje' => 'Esto nunca debería verse.'], 403);
    }
}
