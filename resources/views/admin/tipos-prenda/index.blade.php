@extends('layouts.admin')

@section('titulo', 'Tipos de prenda')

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

    <div class="card mb-4">
        <div class="card-header"><strong>Nuevo tipo de prenda</strong></div>
        <div class="card-body">
            <form action="{{ route('admin.tipos-prenda.store') }}" method="POST" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-5">
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="{{ old('nombre') }}"
                           placeholder="Nombre (ej. Camisa, Pantalón, Vestido...)"
                           maxlength="255"
                           required>
                </div>
                <div class="col-md-4">
                    <select name="grupo_talla_id" class="form-select" required>
                        <option value="">Grupo de talla...</option>
                        @foreach ($grupos as $grupo)
                            <option value="{{ $grupo->id }}" @selected(old('grupo_talla_id') == $grupo->id)>
                                {{ $grupo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">+ Agregar tipo</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><strong>Listado de tipos de prenda</strong></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Grupo de talla</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tipos as $tipo)
                            <tr>
                                <td>{{ $tipo->id }}</td>
                                <td>{{ $tipo->nombre }}</td>
                                <td>{{ $tipo->grupoTalla->nombre ?? '—' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button"
                                                class="btn btn-warning btn-sm btn-editar-tipo"
                                                data-url="{{ route('admin.tipos-prenda.update', $tipo) }}"
                                                data-nombre="{{ $tipo->nombre }}"
                                                data-grupo="{{ $tipo->grupo_talla_id }}">
                                            Editar
                                        </button>

                                        <form action="{{ route('admin.tipos-prenda.destroy', $tipo) }}" method="POST"
                                              onsubmit="return confirm('¿Eliminar el tipo de prenda {{ $tipo->nombre }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary">
                                    No hay tipos de prenda registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditarTipo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarTipo" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar tipo de prenda</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editTipoNombre" class="form-label">Nombre *</label>
                        <input type="text"
                               name="nombre"
                               id="editTipoNombre"
                               class="form-control"
                               maxlength="255"
                               required>
                    </div>
                    <div>
                        <label for="editTipoGrupo" class="form-label">Grupo de talla *</label>
                        <select name="grupo_talla_id" id="editTipoGrupo" class="form-select" required>
                            <option value="">Selecciona un grupo...</option>
                            @foreach ($grupos as $grupo)
                                <option value="{{ $grupo->id }}">{{ $grupo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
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
    const modalEl = document.getElementById('modalEditarTipo');
    const formEl = document.getElementById('formEditarTipo');
    const inputNombre = document.getElementById('editTipoNombre');
    const selectGrupo = document.getElementById('editTipoGrupo');

    document.querySelectorAll('.btn-editar-tipo').forEach(btn => {
        btn.addEventListener('click', function () {
            formEl.action = this.dataset.url;
            inputNombre.value = this.dataset.nombre;
            selectGrupo.value = this.dataset.grupo;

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