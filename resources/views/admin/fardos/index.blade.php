@extends('layouts.admin')

@section('titulo', 'Fardos')

@section('contenido')
    <div id="alertas"></div>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Listado de fardos</strong>
            <button type="button" class="btn btn-primary btn-sm" id="btnNuevo">
                + Nuevo fardo
            </button>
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
                    <tbody id="tablaFardos">
                        @forelse ($fardos as $fardo)
                            <tr id="fila-{{ $fardo->id }}">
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
                                        <button type="button" class="btn btn-warning btn-sm btn-editar"
                                            data-url="{{ route('admin.fardos.update', $fardo) }}"
                                            data-fardo="{{ json_encode($fardo) }}">
                                            Editar
                                        </button>

                                        <button type="button" class="btn btn-danger btn-sm btn-eliminar"
                                            data-url="{{ route('admin.fardos.destroy', $fardo) }}"
                                            data-codigo="{{ $fardo->codigo }}">
                                            Eliminar
                                        </button>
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
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Eliminar fardo</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que deseas eliminar el fardo <strong id="eliminarCodigo"></strong>?
                    <div id="eliminarError" class="text-danger mt-2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">Eliminar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalFardo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formFardo" novalidate>
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFardoTitulo">Nuevo fardo</h5>
                        <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <div id="erroresFardo" class="alert alert-danger d-none">
                            <ul class="mb-0"></ul>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="codigo" class="form-label">Código *</label>
                                <input type="text" name="codigo" id="codigo" maxlength="255" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="proveedor_id" class="form-label">Proveedor *</label>
                                <select name="proveedor_id" id="proveedor_id" class="form-select" required>
                                    <option value="">Selecciona un proveedor...</option>
                                    @foreach ($proveedores as $proveedor)
                                        <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="costo_usd" class="form-label">Costo (USD) *</label>
                                <input type="number" step="0.01" min="0" name="costo_usd" id="costo_usd"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label for="tipo_cambio" class="form-label">Tipo de cambio *</label>
                                <input type="number" step="0.0001" min="0.0001" name="tipo_cambio" id="tipo_cambio"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label for="costos_adicionales" class="form-label">Costos adicionales (L) *</label>
                                <input type="number" step="0.01" min="0" name="costos_adicionales" id="costos_adicionales"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label for="peso" class="form-label">Peso *</label>
                                <input type="number" step="0.01" min="0" name="peso" id="peso" class="form-control"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <label for="cantidad_estimada" class="form-label">Cantidad estimada</label>
                                <input type="number" min="1" name="cantidad_estimada" id="cantidad_estimada"
                                    class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label for="fecha_llegada" class="form-label">Fecha de llegada *</label>
                                <input type="date" name="fecha_llegada" id="fecha_llegada" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="btnGuardarFardo">Guardar fardo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const urlBase = "{{ url('/admin/fardos') }}";
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const tbody = document.getElementById('tablaFardos');
    const form = document.getElementById('formFardo');
    const cajaErrores = document.getElementById('erroresFardo');
    const btnGuardar = document.getElementById('btnGuardarFardo');

    const modalFardo = new coreui.Modal(document.getElementById('modalFardo'));
    const modalEliminar = new coreui.Modal(document.getElementById('modalEliminar'));

    let urlActual = null;      // a dónde se envía el formulario
    let metodoActual = 'POST'; // POST = crear, PUT = editar
    let filaEliminar = null;

    // ---------- Utilidades ----------
    const esc = (t) => String(t ?? '').replace(/[&<>"']/g, c =>
        ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const fmt = (n, d) => Number(n).toLocaleString('en-US',
        { minimumFractionDigits: d, maximumFractionDigits: d });

    function mostrarAlerta(mensaje, tipo = 'success') {
        const caja = document.getElementById('alertas');
        caja.innerHTML = `
            <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                ${esc(mensaje)}
                <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Cerrar"></button>
            </div>`;
        setTimeout(() => caja.innerHTML = '', 4000);
    }

    // Dibuja (o redibuja) una fila con los datos del fardo
    function pintarFila(tr, f) {
        tr.id = 'fila-' + f.id;
        tr.innerHTML = `
            <td>${esc(f.codigo)}</td>
            <td>${esc(f.proveedor?.nombre ?? '—')}</td>
            <td>$ ${fmt(f.costo_usd, 2)}</td>
            <td>${fmt(f.tipo_cambio, 4)}</td>
            <td>L ${fmt(f.costos_adicionales, 2)}</td>
            <td>${fmt(f.peso, 2)}</td>
            <td>${f.prendas_count ?? 0}${f.cantidad_estimada ? ' / ' + f.cantidad_estimada : ''}</td>
            <td>${esc(f.fecha_llegada)}</td>
            <td class="text-end">
                <div class="d-inline-flex gap-1">
                    <button type="button" class="btn btn-warning btn-sm btn-editar">Editar</button>
                    <button type="button" class="btn btn-danger btn-sm btn-eliminar">Eliminar</button>
                </div>
            </td>`;

        const editar = tr.querySelector('.btn-editar');
        editar.dataset.url = `${urlBase}/${f.id}`;
        editar.dataset.fardo = JSON.stringify(f);

        const eliminar = tr.querySelector('.btn-eliminar');
        eliminar.dataset.url = `${urlBase}/${f.id}`;
        eliminar.dataset.codigo = f.codigo;
    }

    // ---------- Abrir el modal para CREAR ----------
    document.getElementById('btnNuevo').addEventListener('click', () => {
        form.reset();
        cajaErrores.classList.add('d-none');
        document.getElementById('modalFardoTitulo').textContent = 'Nuevo fardo';
        document.getElementById('costos_adicionales').value = '0.00';
        document.getElementById('fecha_llegada').value = new Date().toISOString().slice(0, 10);
        urlActual = urlBase;
        metodoActual = 'POST';
        modalFardo.show();
    });

    // ---------- Botones de cada fila (Editar y Eliminar) ----------
    tbody.addEventListener('click', (e) => {
        const editar = e.target.closest('.btn-editar');
        if (editar) {
            const f = JSON.parse(editar.dataset.fardo);
            form.reset();
            cajaErrores.classList.add('d-none');
            ['codigo', 'proveedor_id', 'costo_usd', 'tipo_cambio', 'costos_adicionales',
             'peso', 'cantidad_estimada', 'fecha_llegada'].forEach(campo => {
                form.elements[campo].value = f[campo] ?? '';
            });
            document.getElementById('modalFardoTitulo').textContent = 'Editar fardo: ' + f.codigo;
            urlActual = editar.dataset.url;
            metodoActual = 'PUT';
            modalFardo.show();
            return;
        }

        const eliminar = e.target.closest('.btn-eliminar');
        if (eliminar) {
            urlActual = eliminar.dataset.url;
            filaEliminar = eliminar.closest('tr');
            document.getElementById('eliminarCodigo').textContent = eliminar.dataset.codigo;
            document.getElementById('eliminarError').textContent = '';
            modalEliminar.show();
        }
    });

    // ---------- Guardar (crear o editar) con fetch ----------
    form.addEventListener('submit', async (e) => {
        e.preventDefault();   // evita el envío normal que recarga la página
        btnGuardar.disabled = true;
        btnGuardar.textContent = 'Guardando...';
        cajaErrores.classList.add('d-none');

        try {
            const res = await fetch(urlActual, {
                method: metodoActual,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(Object.fromEntries(new FormData(form)))
            });
            const data = await res.json();

            if (res.ok) {
                const f = data.fardo;
                if (metodoActual === 'POST') {
                    const vacia = tbody.querySelector('td[colspan]');   // quita "No hay fardos"
                    if (vacia) vacia.parentElement.remove();
                    const tr = document.createElement('tr');
                    pintarFila(tr, f);
                    tbody.prepend(tr);
                } else {
                    pintarFila(document.getElementById('fila-' + f.id), f);
                }
                modalFardo.hide();
                mostrarAlerta(data.message);
            } else if (res.status === 422) {
                const lista = cajaErrores.querySelector('ul');
                lista.innerHTML = '';
                Object.values(data.errors).flat().forEach(msg => {
                    lista.insertAdjacentHTML('beforeend', `<li>${esc(msg)}</li>`);
                });
                cajaErrores.classList.remove('d-none');
            } else {
                throw new Error(data.message || 'Error del servidor');
            }
        } catch (err) {
            const lista = cajaErrores.querySelector('ul');
            lista.innerHTML = '<li>No se pudo guardar. Intenta de nuevo.</li>';
            cajaErrores.classList.remove('d-none');
        } finally {
            btnGuardar.disabled = false;
            btnGuardar.textContent = 'Guardar fardo';
        }
    });

    // ---------- Confirmar eliminar con fetch ----------
    const btnConfirmar = document.getElementById('btnConfirmarEliminar');
    btnConfirmar.addEventListener('click', async () => {
        const errorBox = document.getElementById('eliminarError');
        btnConfirmar.disabled = true;
        btnConfirmar.textContent = 'Eliminando...';

        try {
            const res = await fetch(urlActual, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
            });
            const data = await res.json();

            if (res.ok) {
                filaEliminar.remove();
                modalEliminar.hide();
                mostrarAlerta(data.message);
            } else {
                errorBox.textContent = data.message;
            }
        } catch (err) {
            errorBox.textContent = 'No se pudo conectar con el servidor.';
        } finally {
            btnConfirmar.disabled = false;
            btnConfirmar.textContent = 'Eliminar';
        }
    });
</script>
@endpush