@extends('layouts.app')

@section('titulo', 'Nuevo proveedor')

@section('contenido')
    <h1>Nuevo proveedor</h1>
    <form action="{{ route('proveedores.store') }}" method="POST">
        @include('proveedores._form')
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection