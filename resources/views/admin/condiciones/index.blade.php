@extends('layouts.admin')

@section('titulo', 'Condiciones')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header">
            <strong>Listado de condiciones</strong>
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
                        @forelse ($condiciones as $condicion)
                            <tr>
                                <td>{{ $condicion->id }}</td>
                                <td>{{ $condicion->nombre }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-body-secondary">
                                    No hay condiciones registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection