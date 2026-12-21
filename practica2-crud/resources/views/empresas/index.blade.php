@extends('layouts.app')

@section('titulo', 'Empresas')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Empresas</h1>
        <a href="{{ route('empresas.create') }}" class="btn btn-primary">Nueva empresa</a>
    </div>

    <form method="GET" action="{{ route('empresas.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por razón social o NIT" value="{{ $buscar }}">
            <button class="btn btn-outline-secondary">Buscar</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr><th>NIT</th><th>Razón social</th><th>Rubro</th><th>Email</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($empresas as $empresa)
            <tr>
                <td>{{ $empresa->nit }}</td>
                <td>{{ $empresa->razon_social }}</td>
                <td>{{ $empresa->rubro }}</td>
                <td>{{ $empresa->email }}</td>
                <td>
                    <a href="{{ route('empresas.show', $empresa) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('empresas.edit', $empresa) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('empresas.destroy', $empresa) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('¿Eliminar esta empresa?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">No hay empresas registradas.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $empresas->links() }}
@endsection