@extends('layouts.admin')

@section('titulo', 'Tallas')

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
        <div class="card-header"><strong>Nueva talla</strong></div>
        <div class="card-body">
            <form action="{{ route('admin.tallas.store') }}" method="POST" class="row g-2 align-items-center">
                @csrf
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
                <div class="col-md-3">
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="{{ old('nombre') }}"
                           placeholder="Talla (ej. S, M, 32...)"
                           maxlength="50"
                           required>
                </div>
                <div class="col-md-2">
                    <input type="number"
                           name="orden"
                           class="form-control"
                           value="{{ old('orden', 0) }}"
                           placeholder="Orden"
                           min="0"
                           required>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">+ Agregar talla</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Listado de tallas</strong></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Grupo de talla</th>
                            <th>Nombre</th>
                            <th>Orden</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tallas as $talla)
                            <tr>
                                <td>{{ $talla->id }}</td>
                                <td>{{ $talla->grupoTalla->nombre ?? '—' }}</td>
                                <td>{{ $talla->nombre }}</td>
                                <td>{{ $talla->orden }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button"
                                                class="btn btn-warning btn-sm btn-editar-talla"
                                                data-url="{{ route('admin.tallas.update', $talla) }}"
                                                data-grupo="{{ $talla->grupo_talla_id }}"
                                                data-nombre="{{ $talla->nombre }}"
                                                data-orden="{{ $talla->orden }}">
                                            Editar
                                        </button>

                                        <form action="{{ route('admin.tallas.destroy', $talla) }}" method="POST"
                                              onsubmit="return confirm('¿Eliminar la talla {{ $talla->nombre }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-body-secondary">
                                    No hay tallas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Editar único --}}
    <div class="modal fade" id="modalEditarTalla" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarTalla" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar talla</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editTallaGrupo" class="form-label">Grupo de talla *</label>
                        <select name="grupo_talla_id" id="editTallaGrupo" class="form-select" required>
                            <option value="">Selecciona un grupo...</option>
                            @foreach ($grupos as $grupo)
                                <option value="{{ $grupo->id }}">{{ $grupo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editTallaNombre" class="form-label">Nombre *</label>
                        <input type="text"
                               name="nombre"
                               id="editTallaNombre"
                               class="form-control"
                               maxlength="50"
                               required>
                    </div>
                    <div>
                        <label for="editTallaOrden" class="form-label">Orden *</label>
                        <input type="number"
                               name="orden"
                               id="editTallaOrden"
                               class="form-control"
                               min="0"
                               required>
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
    const modalEl = document.getElementById('modalEditarTalla');
    const formEl = document.getElementById('formEditarTalla');
    const selectGrupo = document.getElementById('editTallaGrupo');
    const inputNombre = document.getElementById('editTallaNombre');
    const inputOrden = document.getElementById('editTallaOrden');

    document.querySelectorAll('.btn-editar-talla').forEach(btn => {
        btn.addEventListener('click', function () {
            formEl.action = this.dataset.url;
            selectGrupo.value = this.dataset.grupo;
            inputNombre.value = this.dataset.nombre;
            inputOrden.value = this.dataset.orden;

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