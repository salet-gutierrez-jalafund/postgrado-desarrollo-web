@extends('layouts.app')

@section('titulo', 'Detalle de persona')

@section('contenido')
    <h1>Detalle de persona</h1>
    <table class="table table-bordered">
        <tr><th>CI</th><td>{{ $persona->ci }}</td></tr>
        <tr><th>Nombres</th><td>{{ $persona->nombres }}</td></tr>
        <tr><th>Apellidos</th><td>{{ $persona->apellidos }}</td></tr>
        <tr><th>Fecha de nacimiento</th><td>{{ $persona->fecha_nacimiento->format('d/m/Y') }}</td></tr>
        <tr><th>Email</th><td>{{ $persona->email }}</td></tr>
        <tr><th>Teléfono</th><td>{{ $persona->telefono ?? '—' }}</td></tr>
        <tr><th>Dirección</th><td>{{ $persona->direccion ?? '—' }}</td></tr>
        <tr><th>Empresa</th><td>{{ $persona->empresa?->razon_social ?? '—' }}</td></tr>
    </table>
    <a href="{{ route('personas.index') }}" class="btn btn-secondary">Volver</a>
@endsection