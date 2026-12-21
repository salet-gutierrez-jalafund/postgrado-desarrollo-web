@extends('layouts.master')

@section('contenido')
    <h1>Lista de Productos</h1>
    <a href="{{ route('productos.create') }}" class="btn btn-secondary">Nuevo Producto</a>

    <ul>
        @foreach($productos as $d)
            <li>
                {{ $d->nombre }} - {{ $d->precio }}Bs.
                <a href="{{ route('productos.edit', $d->id_encriptado) }}">Editar</a>
                <a href="{{ route('productos.destroy', $d->id_encriptado) }}">Eliminar</a>
            </li>
        @endforeach
    </ul>
@endsection
