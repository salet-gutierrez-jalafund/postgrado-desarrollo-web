@extends('layouts.app')

@section('titulo', 'Lista de vehículos')

@section('contenido')
    <h1>Vehículos registrados</h1>

    @forelse ($vehiculos as $v)
        @if ($loop->first)
            <table>
                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Tipo</th>
                        <th>Capacidad (kg)</th>
                        <th>Tarifa por km (Bs)</th>
                        <th>Detalle</th>
                    </tr>
                </thead>
                <tbody>
        @endif

        <tr>
            <td>{{ $v['placa'] }}</td>
            <td>{{ $v['tipo'] }}</td>
            <td>{{ $v['capacidadKg'] }}</td>
            <td>{{ number_format($v['tarifaPorKm'], 2) }}</td>
            <td>
                <a href="{{ route('vehiculos.show', ['placa' => $v['placa']]) }}">Ver detalle</a>
            </td>
        </tr>

        @if ($loop->last)
                </tbody>
            </table>
        @endif
    @empty
        <p>No hay vehículos registrados.</p>
    @endforelse
@endsection