@extends('layouts.admin')

@section('titulo', 'Fardos')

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
            <strong>Listado de fardos</strong>
            <a href="{{ route('admin.fardos.create') }}" class="btn btn-primary btn-sm">
                + Nuevo fardo
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Proveedor</th>
                            <th>Costo USD</th>
                            <th>T.C.</th>
                            <th>Adicionales (L)</th>
                            <th>Peso</th>
                            <th>Prendas</th>
                            <th>Fecha llegada</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fardos as $fardo)
                            <tr>
                                <td>{{ $fardo->codigo }}</td>
                                <td>{{ $fardo->proveedor->nombre ?? '—' }}</td>
                                <td>$ {{ number_format($fardo->costo_usd, 2) }}</td>
                                <td>{{ number_format($fardo->tipo_cambio, 4) }}</td>
                                <td>L {{ number_format($fardo->costos_adicionales, 2) }}</td>
                                <td>{{ number_format($fardo->peso, 2) }}</td>
                                <td>
                                    {{ $fardo->prendas_count ?? 0 }}
                                    @if ($fardo->cantidad_estimada)
                                        / {{ $fardo->cantidad_estimada }}
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($fardo->fecha_llegada)->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.fardos.edit', $fardo) }}" class="btn btn-warning btn-sm">
                                            Editar
                                        </a>

                                        <form action="{{ route('admin.fardos.destroy', $fardo) }}" method="POST"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar el fardo {{ $fardo->codigo }}?');">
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
                                <td colspan="9" class="text-center text-body-secondary">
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