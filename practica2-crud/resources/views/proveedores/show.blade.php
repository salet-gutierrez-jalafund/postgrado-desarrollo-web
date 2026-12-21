@extends('layouts.app')

@section('titulo', 'Detalle de proveedor')

@section('contenido')
    <h1>Detalle de proveedor</h1>
    <table class="table table-bordered">
        <tr><th>Código</th><td>{{ $proveedor->codigo }}</td></tr>
        <tr><th>Nombre</th><td>{{ $proveedor->nombre }}</td></tr>
        <tr><th>Tipo</th><td>{{ ucfirst($proveedor->tipo) }}</td></tr>
        <tr><th>Contacto</th><td>{{ $proveedor->contacto }}</td></tr>
        <tr><th>Email</th><td>{{ $proveedor->email }}</td></tr>
        <tr><th>Teléfono</th><td>{{ $proveedor->telefono }}</td></tr>
        <tr><th>Empresa</th><td>{{ $proveedor->empresa?->razon_social ?? '—' }}</td></tr>
        <tr><th>Activo</th><td>{{ $proveedor->activo ? 'Sí' : 'No' }}</td></tr>
    </table>
    <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Volver</a>
@endsection