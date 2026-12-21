<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Producto;

class WSProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::all();
        return response()->json([
            'success' => true,
            'message' => $productos->isEmpty() ? 'No se encontraron productos' : 'Productos encontrados',
            'data' => $productos
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:30',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'cantidad' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación de datos de Producto',
                'data' => $validator->errors()
            ], 422);
        }
        try{
            $producto = Producto::create($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Producto creado correctamente',
                'data' => $producto
            ], 201);

        }catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el producto por fall de servicio',
                'data' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $producto = Producto::find($id);
        if(!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
                'data' => null
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Producto encontrado',
            'data' => $producto
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $producto = Producto::find($id);
        if(!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
                'data' => null
            ], 404);
        }
        try{
            $producto->update($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Producto actualizado correctamente',
                'data' => $producto
            ]);
        }catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el producto por falla de servicio',
                'data' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $producto = Producto::find($id);
        if(!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
                'data' => null
            ], 404);
        }
        try{
            $producto->delete();
            return response()->json([
                'success' => true,
                'message' => 'Producto eliminado correctamente',
                'data' => null
            ]);
        }catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el producto por falla de servicio',
                'data' => $e->getMessage()
            ], 500);
        }
    }
}
 