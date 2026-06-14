<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ProveedorController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Proveedor::with('productos')->get();

        return response()->json([
            'mensaje' => 'Lista de proveedores', 'data' => $data], 
            Response::HTTP_OK
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', Rule::unique('proveedores', 'correo')],
            'telefono' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'estatus' => ['nullable', Rule::in([Proveedor::ESTATUS_ACTIVO, Proveedor::ESTATUS_INACTIVO])],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo debe ser una dirección válida.',
            'correo.unique' => 'El correo ya está registrado.',
            'estatus.in' => 'El estatus debe ser activo o inactivo.',
        ]);

        $proveedor = Proveedor::create($validated);
        $proveedor->load('productos');

        return response()->json(
            ['mensaje' => 'Proveedor creado correctamente', 'data' => $proveedor],
            Response::HTTP_CREATED
        );
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $proveedor = Proveedor::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'correo' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('proveedores', 'correo')->ignore($id),
            ],
            'telefono' => ['sometimes', 'nullable', 'string', 'max:255'],
            'direccion' => ['sometimes', 'nullable', 'string', 'max:255'],
            'estatus' => ['sometimes', Rule::in([Proveedor::ESTATUS_ACTIVO, Proveedor::ESTATUS_INACTIVO])],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'El correo debe ser una dirección válida.',
            'correo.unique' => 'El correo ya está registrado.',
            'estatus.in' => 'El estatus debe ser activo o inactivo.',
        ]);

        $proveedor->update($validated);
        $proveedor->load('productos');

        return response()->json(
            ['mensaje' => 'Proveedor actualizado correctamente', 'data' => $proveedor],
            Response::HTTP_OK
        );
    }

    public function show(int $id): JsonResponse
    {
        $proveedor = Proveedor::with('productos')->findOrFail($id);

        return response()->json(
            ['mensaje' => 'Detalle del proveedor', 'data' => $proveedor], 
            Response::HTTP_OK
        );
    }

    public function productos(int $id): JsonResponse
    {
        $proveedor = Proveedor::findOrFail($id);
        $productos = $proveedor->productos()->orderBy('nombre')->get();

        return response()->json([
            'mensaje' => 'Productos del proveedor',
            'data' => [
                'proveedor' => $proveedor->only(['id', 'nombre']),
                'productos' => $productos,
            ],
        ], Response::HTTP_OK);
    }

    public function destroy(int $id): JsonResponse
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->update(['estatus' => Proveedor::ESTATUS_INACTIVO]);
        $proveedor->delete();

        return response()->json(
            ['mensaje' => 'Proveedor archivado correctamente'],
            Response::HTTP_OK
        );
    }
}
