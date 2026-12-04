@extends('layouts.admin')

@section('titulo', 'Grupos de talla')

@section('contenido')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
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
        <div class="card-header"><strong>Nuevo grupo de talla</strong></div>
        <div class="card-body">
            <form action="{{ route('admin.grupos-talla.store') }}" method="POST" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-9">
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="{{ old('nombre') }}"
                           placeholder="Nombre del grupo (ej. Camisas, Pantalones, Calzado...)"
                           maxlength="100"
                           required>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">+ Agregar grupo</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Listado de grupos de talla</strong></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gruposTalla as $grupo)
                            <tr>
                                <td>{{ $grupo->id }}</td>
                                <td>{{ $grupo->nombre }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button"
                                                class="btn btn-warning btn-sm btn-editar-grupo"
                                                data-url="{{ route('admin.grupos-talla.update', $grupo) }}"
                                                data-nombre="{{ $grupo->nombre }}">
                                            Editar
                                        </button>

                                        <form action="{{ route('admin.grupos-talla.destroy', $grupo) }}" method="POST"
                                              onsubmit="return confirm('¿Eliminar el grupo {{ $grupo->nombre }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-body-secondary">
                                    No hay grupos de talla registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Editar único --}}
    <div class="modal fade" id="modalEditarGrupo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarGrupo" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar grupo de talla</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label for="inputEditarNombreGrupo" class="form-label">Nombre *</label>
                    <input type="text"
                           name="nombre"
                           id="inputEditarNombreGrupo"
                           class="form-control"
                           maxlength="100"
                           required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('modalEditarGrupo');
    const formEl = document.getElementById('formEditarGrupo');
    const inputNombre = document.getElementById('inputEditarNombreGrupo');

    document.querySelectorAll('.btn-editar-grupo').forEach(btn => {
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