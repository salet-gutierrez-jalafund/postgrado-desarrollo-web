<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PersonaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');

        $personas = Persona::with('empresa')
            ->when($buscar, function ($q) use ($buscar) {
                $q->where('nombres', 'like', "%{$buscar}%")
                  ->orWhere('apellidos', 'like', "%{$buscar}%")
                  ->orWhere('ci', 'like', "%{$buscar}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('personas.index', compact('personas', 'buscar'));
    }

    public function create()
    {
        $empresas = Empresa::orderBy('razon_social')->get();
        return view('personas.create', compact('empresas'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'ci'               => 'required|string|max:15|unique:personas,ci',
            'nombres'          => 'required|string|max:80',
            'apellidos'        => 'required|string|max:80',
            'fecha_nacimiento' => 'required|date|before:today',
            'email'            => 'required|email|max:120|unique:personas,email',
            'telefono'         => 'nullable|string|max:20',
            'direccion'        => 'nullable|string|max:200',
            'empresa_id'       => 'nullable|exists:empresas,id',
        ], $this->mensajes());

        Persona::create($datos);

        return redirect()->route('personas.index')
            ->with('success', 'Persona registrada correctamente.');
    }

    public function show(Persona $persona)
    {
        $persona->load('empresa');
        return view('personas.show', compact('persona'));
    }

    public function edit(Persona $persona)
    {
        $empresas = Empresa::orderBy('razon_social')->get();
        return view('personas.edit', compact('persona', 'empresas'));
    }

    public function update(Request $request, Persona $persona)
    {
        $datos = $request->validate([
            'ci'               => ['required', 'string', 'max:15', Rule::unique('personas', 'ci')->ignore($persona->id)],
            'nombres'          => 'required|string|max:80',
            'apellidos'        => 'required|string|max:80',
            'fecha_nacimiento' => 'required|date|before:today',
            'email'            => ['required', 'email', 'max:120', Rule::unique('personas', 'email')->ignore($persona->id)],
            'telefono'         => 'nullable|string|max:20',
            'direccion'        => 'nullable|string|max:200',
            'empresa_id'       => 'nullable|exists:empresas,id',
        ], $this->mensajes());

        $persona->update($datos);

        return redirect()->route('personas.index')
            ->with('success', 'Persona actualizada correctamente.');
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();

        return redirect()->route('personas.index')
            ->with('success', 'Persona eliminada correctamente.');
    }

    private function mensajes(): array
    {
        return [
            'ci.required'               => 'El CI es obligatorio.',
            'ci.unique'                 => 'El CI ya está registrado.',
            'nombres.required'          => 'Los nombres son obligatorios.',
            'apellidos.required'        => 'Los apellidos son obligatorios.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.before'   => 'La fecha de nacimiento debe ser anterior a hoy.',
            'email.required'            => 'El email es obligatorio.',
            'email.email'               => 'El email no tiene un formato válido.',
            'email.unique'              => 'El email ya está registrado.',
            'empresa_id.exists'         => 'La empresa seleccionada no existe.',
        ];
    }
}