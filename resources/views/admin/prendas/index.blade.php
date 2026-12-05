@extends('layouts.admin')

@section('titulo', 'Prendas')

@section('contenido')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Listado de prendas</strong>
            <a href="{{ route('admin.prendas.create') }}" class="btn btn-primary btn-sm">
                + Nueva prenda
            </a>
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
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prendas as $prenda)
                            <tr>
                                <td>{{ $prenda->sku }}</td>
                                <td>{{ $prenda->nombre }}</td>
                                <td>L {{ number_format($prenda->precio, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($prenda->fecha_ingreso)->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.prendas.edit', $prenda) }}" class="btn btn-warning btn-sm">
                                            Editar
                                        </a>

                                        <form action="{{ route('admin.prendas.destroy', $prenda) }}" method="POST"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar la prenda {{ $prenda->sku }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-body-secondary">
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