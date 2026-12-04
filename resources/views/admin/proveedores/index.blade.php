@extends('layouts.admin')

@section('titulo', 'Proveedores')

@section('contenido')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-coreui-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-coreui-dismiss="alert"></button>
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
        <div class="card-header"><strong>Nuevo proveedor</strong></div>
        <div class="card-body">
            <form action="{{ route('admin.proveedores.store') }}" method="POST" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-6">
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre del proveedor" maxlength="255"
                        required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="telefono" class="form-control" placeholder="Teléfono (8 dígitos)" maxlength="8"
                        minlength="8" required>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary">+ Agregar proveedor</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><strong>Listado de proveedores</strong></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proveedores as $proveedor)
                            <tr>
                                <td>{{ $proveedor->nombre }}</td>
                                <td>{{ $proveedor->telefono }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-warning btn-sm btn-editar-proveedor"
                                            data-url="{{ route('admin.proveedores.update', $proveedor) }}"
                                            data-nombre="{{ $proveedor->nombre }}" data-telefono="{{ $proveedor->telefono }}">
                                            Editar
                                        </button>
                                        <form action="{{ route('admin.proveedores.destroy', $proveedor) }}" method="POST"
                                            onsubmit="return confirm('¿Eliminar proveedor {{ $proveedor->nombre }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-body-secondary">No hay proveedores registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditarProveedor" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarProveedor" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar proveedor</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" id="editProveedorNombre" class="form-control" maxlength="255"
                            required>
                    </div>
                    <div>
                        <label class="form-label">Teléfono (8 dígitos) *</label>
                        <input type="text" name="telefono" id="editProveedorTelefono" class="form-control" maxlength="8"
                            minlength="8" required>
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
            const modalEl = document.getElementById('modalEditarProveedor');
            const formEl = document.getElementById('formEditarProveedor');
            const inputNombre = document.getElementById('editProveedorNombre');
            const inputTelefono = document.getElementById('editProveedorTelefono');

            document.querySelectorAll('.btn-editar-proveedor').forEach(btn => {
                btn.addEventListener('click', function () {
                    formEl.action = this.dataset.url;
                    inputNombre.value = this.dataset.nombre;
                    inputTelefono.value = this.dataset.telefono;
                    coreui.Modal.getOrCreateInstance(modalEl).show();
                });
            });
        });
    </script>
@endpush