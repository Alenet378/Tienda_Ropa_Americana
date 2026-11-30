@extends('layouts.admin')

@section('titulo', 'Tallas')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header">
            <strong>Listado de tallas</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Grupo ID</th>
                            <th>Orden</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tallas as $talla)
                            <tr>
                                <td>{{ $talla->id }}</td>
                                <td>{{ $talla->nombre }}</td>
                                <td>{{ $talla->grupo_talla_id }}</td>
                                <td>{{ $talla->orden }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary">
                                    No hay tallas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection