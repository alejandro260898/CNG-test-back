<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ProductoController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Producto::with('proveedores')->get();

        $data->each(fn (Producto $producto) => $producto->evaluarPromocion());

        return response()->json([
            'mensaje' => 'Lista de productos', 'data' => $data],
            Response::HTTP_OK
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:255', Rule::unique('productos', 'sku')],
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'es_promocion' => ['nullable', 'boolean'],
            'inventario' => ['nullable', 'integer', 'min:0'],
            'fecha_inicio_promocion' => ['nullable', 'date'],
        ], [
            'sku.required' => 'El SKU es obligatorio.',
            'sku.unique' => 'El SKU ya está registrado.',
            'nombre.required' => 'El nombre es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
            'inventario.integer' => 'El inventario debe ser un número entero.',
            'inventario.min' => 'El inventario no puede ser negativo.',
            'es_promocion.boolean' => 'El campo es promoción debe ser verdadero o falso.',
            'fecha_inicio_promocion.date' => 'La fecha de inicio de promoción no es válida.',
        ]);

        $producto = Producto::create($validated);

        if ($request->has('proveedor_ids')) {
            $producto->proveedores()->sync($request->input('proveedor_ids', []));
        }

        $producto->load('proveedores');

        return response()->json(
            ['mensaje' => 'Producto creado correctamente', 'data' => $producto],
            Response::HTTP_CREATED
        );
    }

    public function update(Request $request, string $sku): JsonResponse
    {
        $producto = Producto::where('sku', $sku)->firstOrFail();

        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'precio' => ['sometimes', 'required', 'numeric', 'min:0'],
            'es_promocion' => ['sometimes', 'boolean'],
            'inventario' => ['sometimes', 'integer', 'min:0'],
            'fecha_inicio_promocion' => ['sometimes', 'nullable', 'date'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
            'inventario.integer' => 'El inventario debe ser un número entero.',
            'inventario.min' => 'El inventario no puede ser negativo.',
            'es_promocion.boolean' => 'El campo es promoción debe ser verdadero o falso.',
            'fecha_inicio_promocion.date' => 'La fecha de inicio de promoción no es válida.',
        ]);

        $producto->update($validated);

        if ($request->has('proveedor_ids')) {
            $producto->proveedores()->sync($request->input('proveedor_ids', []));
        }

        $producto->load('proveedores');

        return response()->json(
            ['mensaje' => 'Producto actualizado correctamente', 'data' => $producto],
            Response::HTTP_OK
        );
    }

    public function show(string $sku): JsonResponse
    {
        $producto = Producto::with('proveedores')->where('sku', $sku)->firstOrFail();

        return response()->json(
            ['mensaje' => 'Detalle del producto', 'data' => $producto], 
            Response::HTTP_OK
        );
    }

    public function destroy(string $sku): JsonResponse
    {
        $producto = Producto::where('sku', $sku)->firstOrFail();
        $producto->delete();

        return response()->json(
            ['mensaje' => 'Producto archivado correctamente'],
            Response::HTTP_OK
        );
    }
}
