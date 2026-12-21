@extends('layouts.master')

@section('contenido')
    <h1>Borrado de Producto</h1>
    <p>¿Está seguro de que desea eliminar el producto "{{ $producto->nombre }}"?</p>
    <form action="{{ route('productos.delete', $producto->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Eliminar</button>
        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection