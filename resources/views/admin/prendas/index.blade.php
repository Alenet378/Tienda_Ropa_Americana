@extends('layouts.admin')

@section('titulo', 'Prendas')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header">
            <strong>Listado de prendas</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Fecha ingreso</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prendas as $prenda)
                            <tr>
                                <td>{{ $prenda->sku }}</td>
                                <td>{{ $prenda->nombre }}</td>
                                <td>L {{ number_format($prenda->precio, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($prenda->fecha_ingreso)->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary">
                                    No hay prendas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection