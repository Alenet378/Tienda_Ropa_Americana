@extends('layouts.admin')

@section('titulo', 'Grupos de talla')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header">
            <strong>Listado de grupos de talla</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gruposTalla as $grupo)
                            <tr>
                                <td>{{ $grupo->id }}</td>
                                <td>{{ $grupo->nombre }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-body-secondary">
                                    No hay grupos de talla registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection