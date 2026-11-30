@extends('layouts.admin')

@section('titulo', 'Fardos')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header">
            <strong>Listado de fardos</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Peso (lb/kg)</th>
                            <th>Costo USD</th>
                            <th>Tipo cambio</th>
                            <th>Costos adicionales</th>
                            <th>Cant. estimada</th>
                            <th>Fecha llegada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fardos as $fardo)
                            <tr>
                                <td>{{ $fardo->codigo }}</td>
                                <td>{{ $fardo->peso }}</td>
                                <td>${{ number_format($fardo->costo_usd, 2) }}</td>
                                <td>L {{ number_format($fardo->tipo_cambio, 2) }}</td>
                                <td>L {{ number_format($fardo->costos_adicionales, 2) }}</td>
                                <td>{{ $fardo->cantidad_estimada }}</td>
                                <td>{{ \Carbon\Carbon::parse($fardo->fecha_llegada)->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-body-secondary">
                                    No hay fardos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection