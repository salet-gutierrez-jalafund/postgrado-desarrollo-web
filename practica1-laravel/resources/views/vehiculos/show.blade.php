@extends('layouts.app')

@section('titulo', 'Detalle del vehículo')

@section('contenido')
    <h1>Detalle del vehículo</h1>

    <table>
        <tr><th>Placa</th>            <td>{{ $vehiculo['placa'] }}</td></tr>
        <tr><th>Tipo</th>             <td>{{ $vehiculo['tipo'] }}</td></tr>
        <tr><th>Capacidad</th>        <td>{{ $vehiculo['capacidadKg'] }} kg</td></tr>
        <tr><th>Tarifa por km</th>    <td>Bs {{ number_format($vehiculo['tarifaPorKm'], 2) }}</td></tr>
    </table>

    <p style="margin-top:16px;">
        <a href="{{ route('vehiculos.index') }}">← Volver a la lista</a>
    </p>
@endsection