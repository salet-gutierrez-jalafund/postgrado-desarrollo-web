@extends('layouts.app')

@section('titulo', 'Editar proveedor')

@section('contenido')
    <h1>Editar proveedor</h1>
    <form action="{{ route('proveedores.update', ['proveedor' => $proveedor]) }}" method="POST">
        @method('PUT')
        @include('proveedores._form')
        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection