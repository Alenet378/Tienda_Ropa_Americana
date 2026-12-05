@extends('layouts.admin')

@section('titulo', 'Administración de Usuarios')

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

    {{-- Formulario rápido para crear Operadores / Administradores --}}
    <div class="card mb-4">
        <div class="card-header"><strong>Registrar nuevo operador o administrador</strong></div>
        <div class="card-body">
            <form action="{{ route('admin.usuarios.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Nombre completo *</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}"
                        placeholder="Ej. María López" maxlength="150" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Correo electrónico *</label>
                    <input type="email" name="correo" class="form-control" value="{{ old('correo') }}"
                        placeholder="operador@lorenas.com" maxlength="150" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Rol asignado *</label>
                    <select name="rol_id" class="form-select" required>
                        <option value="{{ \App\Models\Usuario::ROL_EMPLEADO }}" {{ old('rol_id') == \App\Models\Usuario::ROL_EMPLEADO ? 'selected' : '' }}>
                            Empleado / Operador
                        </option>
                        <option value="{{ \App\Models\Usuario::ROL_ADMIN }}" {{ old('rol_id') == \App\Models\Usuario::ROL_ADMIN ? 'selected' : '' }}>
                            Administrador
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Contraseña *</label>
                    <input type="password" name="password" class="form-control" placeholder="Mín. 8 caracteres"
                        minlength="8" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Confirmar *</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repetir"
                        minlength="8" required>
                </div>

                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">+ Registrar operador</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla de Usuarios con Filtro --}}
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <strong>Usuarios registrados ({{ $usuarios->total() }})</strong>

            <form action="{{ route('admin.usuarios.index') }}" method="GET" class="d-flex gap-2">
                <select name="rol_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Todos los roles</option>
                    <option value="{{ \App\Models\Usuario::ROL_ADMIN }}" {{ request('rol_id') == \App\Models\Usuario::ROL_ADMIN ? 'selected' : '' }}>Administradores</option>
                    <option value="{{ \App\Models\Usuario::ROL_EMPLEADO }}" {{ request('rol_id') == \App\Models\Usuario::ROL_EMPLEADO ? 'selected' : '' }}>Empleados</option>
                    <option value="{{ \App\Models\Usuario::ROL_CLIENTE }}" {{ request('rol_id') == \App\Models\Usuario::ROL_CLIENTE ? 'selected' : '' }}>Clientes</option>
                </select>
                <input type="text" name="buscar" class="form-control form-control-sm" value="{{ request('buscar') }}"
                    placeholder="Buscar nombre o correo...">
                <button type="submit" class="btn btn-dark btn-sm">Filtrar</button>
                @if(request()->hasAny(['rol_id', 'buscar']))
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
                @endif
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Registro</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usuarios as $usuario)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $usuario->nombre }}
                                    @if($usuario->id === Auth::id())
                                        <span class="badge bg-secondary ms-1">Tú</span>
                                    @endif
                                </td>
                                <td>{{ $usuario->correo }}</td>
                                <td>
                                    @switch($usuario->rol_id)
                                        @case(\App\Models\Usuario::ROL_ADMIN)
                                            <span class="badge bg-dark">Administrador</span>
                                            @break
                                        @case(\App\Models\Usuario::ROL_EMPLEADO)
                                            <span class="badge bg-info text-dark">Empleado / Operador</span>
                                            @break
                                        @default
                                            <span class="badge bg-light text-dark border">Cliente</span>
                                    @endswitch
                                </td>
                                <td>
                                    @if($usuario->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-danger">Inactivo</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    {{ $usuario->created_at ? $usuario->created_at->format('d/m/Y') : '—' }}
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-warning btn-sm btn-editar-usuario"
                                            data-url="{{ route('admin.usuarios.update', $usuario) }}"
                                            data-nombre="{{ $usuario->nombre }}"
                                            data-correo="{{ $usuario->correo }}"
                                            data-rol="{{ $usuario->rol_id }}"
                                            data-activo="{{ $usuario->activo ? 1 : 0 }}">
                                            Editar
                                        </button>

                                       @if($usuario->id !== Auth::id())
                                            <form action="{{ route('admin.usuarios.toggle', $usuario) }}" method="POST"
                                                data-confirm="¿Seguro que deseas {{ $usuario->activo ? 'desactivar' : 'activar' }} a {{ $usuario->nombre }}?"
                                                onsubmit="return confirm(this.dataset.confirm);">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="btn btn-sm {{ $usuario->activo ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-body-secondary py-3">
                                    No se encontraron usuarios con esos filtros.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $usuarios->links() }}
            </div>
        </div>
    </div>

    {{-- Modal Editar Usuario único --}}
    <div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="formEditarUsuario" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar usuario y permisos</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editNombre" class="form-label">Nombre completo *</label>
                        <input type="text" name="nombre" id="editNombre" class="form-control" maxlength="150" required>
                    </div>

                    <div class="mb-3">
                        <label for="editCorreo" class="form-label">Correo electrónico *</label>
                        <input type="email" name="correo" id="editCorreo" class="form-control" maxlength="150" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-7">
                            <label for="editRol" class="form-label">Rol del sistema *</label>
                            <select name="rol_id" id="editRol" class="form-select" required>
                                <option value="{{ \App\Models\Usuario::ROL_ADMIN }}">Administrador</option>
                                <option value="{{ \App\Models\Usuario::ROL_EMPLEADO }}">Empleado / Operador</option>
                                <option value="{{ \App\Models\Usuario::ROL_CLIENTE }}">Cliente</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="editActivo" class="form-label">Estado de acceso *</label>
                            <select name="activo" id="editActivo" class="form-select" required>
                                <option value="1">Activo</option>
                                <option value="0">Inactivo (Bloqueado)</option>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <p class="small text-muted mb-2">Restablecer contraseña (dejar vacío para conservar la actual)</p>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="password" name="password" class="form-control form-control-sm"
                                placeholder="Nueva contraseña (mín. 8)" minlength="8">
                        </div>
                        <div class="col-md-6">
                            <input type="password" name="password_confirmation" class="form-control form-control-sm"
                                placeholder="Confirmar contraseña" minlength="8">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('modalEditarUsuario');
                const formEl = document.getElementById('formEditarUsuario');
                const inputNombre = document.getElementById('editNombre');
                const inputCorreo = document.getElementById('editCorreo');
                const selectRol = document.getElementById('editRol');
                const selectActivo = document.getElementById('editActivo');

                document.querySelectorAll('.btn-editar-usuario').forEach(btn => {
                    btn.addEventListener('click', function () {
                        formEl.action = this.dataset.url;
                        inputNombre.value = this.dataset.nombre;
                        inputCorreo.value = this.dataset.correo;
                        selectRol.value = this.dataset.rol;
                        selectActivo.value = this.dataset.activo;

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