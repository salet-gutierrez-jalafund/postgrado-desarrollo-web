@extends('layouts.app')

@section('titulo', 'Personas')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Personas</h1>
        <a href="{{ route('personas.create') }}" class="btn btn-primary">Nueva persona</a>
    </div>

    <form method="GET" action="{{ route('personas.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre, apellido o CI" value="{{ $buscar }}">
            <button class="btn btn-outline-secondary">Buscar</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>CI</th><th>Nombres</th><th>Apellidos</th><th>Email</th><th>Empresa</th><th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($personas as $persona)
            <tr>
                <td>{{ $persona->ci }}</td>
                <td>{{ $persona->nombres }}</td>
                <td>{{ $persona->apellidos }}</td>
                <td>{{ $persona->email }}</td>
                <td>{{ $persona->empresa?->razon_social ?? '—' }}</td>
                <td>
                    <a href="{{ route('personas.show', $persona) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('personas.edit', $persona) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('personas.destroy', $persona) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('¿Eliminar esta persona?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">No hay personas registradas.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $personas->links() }}
@endsection