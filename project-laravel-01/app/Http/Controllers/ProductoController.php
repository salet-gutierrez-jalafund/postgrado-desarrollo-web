<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Crypt;
use App\Models\Producto;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    private function encryptId($id)
    {
        return Crypt::encryptString($id);
    }
    private function decryptId($encryptedId)
    {
        return Crypt::decryptString($encryptedId);
    }


    public function index()
    {
        $productos = Producto::all();

        $productos = $productos->map(function ($producto) {
            $producto->id_encriptado = $this->encryptId($producto->id);
            return $producto;
        });
        //print_r($productos);
        $datos = [
            'productos' => $productos
        ];
        //print_r($datos);
        return view('producto.index', $datos);
        //return view('producto.crud', $datos);
    }

    public function create()
    {
        return view('producto.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'cantidad' => 'required|integer|min:0',
        ]);

        Producto::create($request->all());

        return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente.');
    }

    public function edit($token)
    {
        $id = $this->decryptId($token);

        $producto = Producto::findOrFail($id);

        $datos = [
            'producto' => $producto,
            'id_encriptado' => $token
        ];
        return view('producto.edit', $datos);
    }

    public function update(Request $request, $token)
    {
        $id = $this->decryptId($token);
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'cantidad' => 'required|integer|min:0',
        ]);

        $producto = Producto::findOrFail($id);
        $producto->update($request->all());

        return redirect()->route('productos.index')->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $datos = [
            'producto' => $producto
        ];
        return view('producto.destroy', $datos);
    }

    public function delete($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente.');
    }
}
 