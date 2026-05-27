<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            
            new Middleware('permission:ver productos', only: ['index', 'show']),

            new Middleware('permission:crear productos', only: ['store']),

            new Middleware('permission:editar productos', only: ['update']),

            new Middleware('permission:eliminar productos', only: ['destroy']),

            new Middleware('role_or_permission:admin|editar productos', only: ['edit', 'create']),
        ];
    }

    public function index()
    {
        $productos = Product::orderBy('nombre')->paginate(10);
        return view('products.index', compact('productos'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
            'precio'      => 'required|numeric|min:0',
        ]);

        $producto = Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', "Producto '{$producto->nombre}' creado correctamente.");
    }


    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
            'precio'      => 'required|numeric|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', "Producto '{$product->nombre}' actualizado correctamente.");
    }

    public function destroy(Product $product)
    {
        $nombre = $product->nombre;
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', "Producto '{$nombre}' eliminado correctamente.");
    }
}
