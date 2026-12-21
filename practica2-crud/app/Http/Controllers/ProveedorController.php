<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');

        $proveedores = Proveedor::with('empresa')
            ->when($buscar, function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('codigo', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores', 'buscar'));
    }

    public function create()
    {
        $empresas = Empresa::orderBy('razon_social')->get();
        return view('proveedores.create', compact('empresas'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo'     => 'required|string|max:10|unique:proveedores,codigo',
            'nombre'     => 'required|string|max:150',
            'tipo'       => 'required|in:bienes,servicios',
            'contacto'   => 'required|string|max:100',
            'email'      => 'required|email|max:120',
            'telefono'   => 'required|string|max:20',
            'activo'     => 'nullable|boolean',
            'empresa_id' => 'required|exists:empresas,id',
        ], $this->mensajes());

        $datos['activo'] = $request->boolean('activo');

        Proveedor::create($datos);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function show(Proveedor $proveedor)
    {
        $proveedor->load('empresa');
        return view('proveedores.show', compact('proveedor'));
    }

    public function edit(Proveedor $proveedor)
    {
        $empresas = Empresa::orderBy('razon_social')->get();
        return view('proveedores.edit', compact('proveedor', 'empresas'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $datos = $request->validate([
            'codigo'     => ['required', 'string', 'max:10', Rule::unique('proveedores', 'codigo')->ignore($proveedor->id)],
            'nombre'     => 'required|string|max:150',
            'tipo'       => 'required|in:bienes,servicios',
            'contacto'   => 'required|string|max:100',
            'email'      => 'required|email|max:120',
            'telefono'   => 'required|string|max:20',
            'activo'     => 'nullable|boolean',
            'empresa_id' => 'required|exists:empresas,id',
        ], $this->mensajes());

        $datos['activo'] = $request->boolean('activo');

        $proveedor->update($datos);

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();

        return redirect()->route('proveedores.index')
            ->with('success', 'Proveedor eliminado correctamente.');
    }

    private function mensajes(): array
    {
        return [
            'codigo.required'     => 'El código es obligatorio.',
            'codigo.unique'       => 'El código ya está registrado.',
            'nombre.required'     => 'El nombre es obligatorio.',
            'tipo.required'       => 'El tipo es obligatorio.',
            'tipo.in'             => 'El tipo debe ser bienes o servicios.',
            'contacto.required'   => 'El contacto es obligatorio.',
            'email.required'      => 'El email es obligatorio.',
            'email.email'         => 'El email no tiene un formato válido.',
            'telefono.required'   => 'El teléfono es obligatorio.',
            'empresa_id.required' => 'La empresa es obligatoria.',
            'empresa_id.exists'   => 'La empresa seleccionada no existe.',
        ];
    }
}