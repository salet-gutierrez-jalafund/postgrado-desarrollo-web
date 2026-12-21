@extends('layouts.app')

@section('titulo', 'Detalle de empresa')

@section('contenido')
    <h1>Detalle de empresa</h1>
    <table class="table table-bordered">
        <tr><th>NIT</th><td>{{ $empresa->nit }}</td></tr>
        <tr><th>Razón social</th><td>{{ $empresa->razon_social }}</td></tr>
        <tr><th>Rubro</th><td>{{ $empresa->rubro }}</td></tr>
        <tr><th>Email</th><td>{{ $empresa->email }}</td></tr>
        <tr><th>Teléfono</th><td>{{ $empresa->telefono }}</td></tr>
        <tr><th>Dirección</th><td>{{ $empresa->direccion }}</td></tr>
        <tr><th>Sitio web</th><td>{{ $empresa->sitio_web ?? '—' }}</td></tr>
    </table>

    <h2>Personas ({{ $empresa->personas->count() }})</h2>
    <ul>
        @forelse ($empresa->personas as $p)
            <li>{{ $p->nombres }} {{ $p->apellidos }} (CI {{ $p->ci }})</li>
        @empty
            <li>No hay personas asociadas.</li>
        @endforelse
    </ul>

    <h2>Proveedores ({{ $empresa->proveedores->count() }})</h2>
    <ul>
        @forelse ($empresa->proveedores as $pr)
            <li>{{ $pr->codigo }} — {{ $pr->nombre }} ({{ $pr->tipo }})</li>
        @empty
            <li>No hay proveedores asociados.</li>
        @endforelse
    </ul>

    <a href="{{ route('empresas.index') }}" class="btn btn-secondary">Volver</a>
@endsection