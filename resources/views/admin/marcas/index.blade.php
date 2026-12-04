@extends('layouts.admin')

@section('titulo', 'Marcas')

@section('contenido')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario rápido para agregar --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Nueva marca</strong></div>
        <div class="card-body">
            <form action="{{ route('admin.marcas.store') }}" method="POST" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-9">
                    <input type="text" name="nombre" class="form-control"
                        placeholder="Nombre de la marca (ej. Zara, Nike...)" maxlength="255" required>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">+ Agregar marca</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Listado de marcas</strong></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($marcas as $marca)
                            <tr>
                                <td>{{ $marca->nombre }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-warning btn-sm btn-editar-marca"
                                            data-url="{{ route('admin.marcas.update', $marca) }}"
                                            data-nombre="{{ $marca->nombre }}">
                                            Editar
                                        </button>

                                        <form action="{{ route('admin.marcas.destroy', $marca) }}" method="POST"
                                            onsubmit="return confirm('¿Eliminar la marca {{ $marca->nombre }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>


                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-body-secondary">No hay marcas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Modal Editar único --}}
    <div class="modal fade" id="modalEditarMarca" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarMarca" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar marca</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label for="inputEditarNombreMarca" class="form-label">Nombre *</label>
                    <input type="text" name="nombre" id="inputEditarNombreMarca" class="form-control" maxlength="255"
                        required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('modalEditarMarca');
                const formEl = document.getElementById('formEditarMarca');
                const inputNombre = document.getElementById('inputEditarNombreMarca');

                document.querySelectorAll('.btn-editar-marca').forEach(btn => {
                    btn.addEventListener('click', function () {
                        formEl.action = this.dataset.url;
                        inputNombre.value = this.dataset.nombre;

                        if (window.coreui && coreui.Modal) {
                            coreui.Modal.getOrCreateInstance(modalEl).show();
                        } else if (window.bootstrap && bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(modalEl).show();
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection