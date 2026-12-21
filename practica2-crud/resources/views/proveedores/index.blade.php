@extends('layouts.app')

@section('titulo', 'Proveedores')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Proveedores</h1>
        <a href="{{ route('proveedores.create') }}" class="btn btn-primary">Nuevo proveedor</a>
    </div>

    <form method="GET" action="{{ route('proveedores.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o código" value="{{ $buscar }}">
            <button class="btn btn-outline-secondary">Buscar</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr><th>Código</th><th>Nombre</th><th>Tipo</th><th>Empresa</th><th>Activo</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($proveedores as $proveedor)
            <tr>
                <td>{{ $proveedor->codigo }}</td>
                <td>{{ $proveedor->nombre }}</td>
                <td>{{ ucfirst($proveedor->tipo) }}</td>
                <td>{{ $proveedor->empresa?->razon_social ?? '—' }}</td>
                <td>{{ $proveedor->activo ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('proveedores.show', $proveedor) }}" class="btn btn-info btn-sm">Ver</a>
                    <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('¿Eliminar este proveedor?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">No hay proveedores registrados.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $proveedores->links() }}
@endsection