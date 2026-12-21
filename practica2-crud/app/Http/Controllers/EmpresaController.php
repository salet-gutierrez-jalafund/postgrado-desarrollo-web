<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmpresaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');

        $empresas = Empresa::when($buscar, function ($q) use ($buscar) {
                $q->where('razon_social', 'like', "%{$buscar}%")
                  ->orWhere('nit', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('empresas.index', compact('empresas', 'buscar'));
    }

    public function create()
    {
        return view('empresas.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nit'          => 'required|numeric|unique:empresas,nit',
            'razon_social' => 'required|string|max:150',
            'rubro'        => 'required|string|max:80',
            'email'        => 'required|email|max:120',
            'telefono'     => 'required|string|max:20',
            'direccion'    => 'required|string|max:200',
            'sitio_web'    => 'nullable|url|max:150',
        ], $this->mensajes());

        Empresa::create($datos);

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa registrada correctamente.');
    }

    public function show(Empresa $empresa)
    {
        $empresa->load(['personas', 'proveedores']);
        return view('empresas.show', compact('empresa'));
    }

    public function edit(Empresa $empresa)
    {
        return view('empresas.edit', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
    {
        $datos = $request->validate([
            'nit'          => ['required', 'numeric', Rule::unique('empresas', 'nit')->ignore($empresa->id)],
            'razon_social' => 'required|string|max:150',
            'rubro'        => 'required|string|max:80',
            'email'        => 'required|email|max:120',
            'telefono'     => 'required|string|max:20',
            'direccion'    => 'required|string|max:200',
            'sitio_web'    => 'nullable|url|max:150',
        ], $this->mensajes());

        $empresa->update($datos);

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa actualizada correctamente.');
    }

    public function destroy(Empresa $empresa)
    {
        if ($empresa->proveedores()->exists()) {
            return redirect()->route('empresas.index')
                ->with('error', 'No se puede eliminar la empresa porque tiene proveedores asociados.');
        }

        $empresa->delete();

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa eliminada correctamente.');
    }

    private function mensajes(): array
    {
        return [
            'nit.required'          => 'El NIT es obligatorio.',
            'nit.numeric'           => 'El NIT debe ser numérico.',
            'nit.unique'            => 'El NIT ya está registrado.',
            'razon_social.required' => 'La razón social es obligatoria.',
            'rubro.required'        => 'El rubro es obligatorio.',
            'email.required'        => 'El email es obligatorio.',
            'email.email'           => 'El email no tiene un formato válido.',
            'telefono.required'     => 'El teléfono es obligatorio.',
            'direccion.required'    => 'La dirección es obligatoria.',
            'sitio_web.url'         => 'El sitio web debe ser una URL válida.',
        ];
    }
}