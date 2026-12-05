@extends('layouts.admin')

@section('titulo', 'Prendas')

@section('contenido')
    <div id="alertas"></div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Listado de prendas</strong>
            <button type="button" class="btn btn-primary btn-sm" id="btnNuevo">
                + Nueva prenda
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Nombre</th>
                            <th>Marca</th>
                            <th>Tipo</th>
                            <th>Talla</th>
                            <th>Condición</th>
                            <th>Estado</th>
                            <th>Precio</th>
                            <th>Fecha ingreso</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaPrendas">
                        @forelse ($prendas as $prenda)
                            <tr id="fila-{{ $prenda->id }}">
                                <td>{{ $prenda->sku }}</td>
                                <td>{{ $prenda->nombre }}</td>
                                <td>{{ $prenda->marca->nombre ?? '—' }}</td>
                                <td>{{ $prenda->tipoPrenda->nombre ?? '—' }}</td>
                                <td>{{ $prenda->talla->nombre ?? '—' }}</td>
                                <td>{{ $prenda->condicion->nombre ?? '—' }}</td>
                                <td>{{ $prenda->estado->nombre ?? '—' }}</td>
                                <td>L {{ number_format($prenda->precio, 2) }}</td>
                                <td>{{ $prenda->fecha_ingreso->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-warning btn-sm btn-editar"
                                            data-url="{{ route('admin.prendas.update', $prenda) }}"
                                            data-prenda="{{ json_encode($prenda) }}">
                                            Editar
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm btn-eliminar"
                                            data-url="{{ route('admin.prendas.destroy', $prenda) }}"
                                            data-codigo="{{ $prenda->sku }}">
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-body-secondary">
                                    No hay prendas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal para crear y editar --}}
    <div class="modal fade" id="modalPrenda" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <form id="formPrenda" novalidate>
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPrendaTitulo">Nueva prenda</h5>
                        <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <div id="erroresPrenda" class="alert alert-danger d-none">
                            <ul class="mb-0"></ul>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="sku" class="form-label">SKU *</label>
                                <input type="text" name="sku" id="sku" maxlength="30" class="form-control" required>
                            </div>

                            <div class="col-md-8">
                                <label for="nombre" class="form-label">Nombre *</label>
                                <input type="text" name="nombre" id="nombre" maxlength="255" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="fardo_id" class="form-label">Fardo *</label>
                                <select name="fardo_id" id="fardo_id" class="form-select" required>
                                    <option value="">Selecciona un fardo...</option>
                                    @foreach ($fardos as $fardo)
                                        <option value="{{ $fardo->id }}">{{ $fardo->codigo }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="drop_id" class="form-label">Drop semanal</label>
                                <select name="drop_id" id="drop_id" class="form-select">
                                    <option value="">Sin drop</option>
                                    @foreach ($drops as $drop)
                                        <option value="{{ $drop->id }}">{{ $drop->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="marca_id" class="form-label">Marca *</label>
                                <select name="marca_id" id="marca_id" class="form-select" required>
                                    <option value="">Selecciona...</option>
                                    @foreach ($marcas as $marca)
                                        <option value="{{ $marca->id }}">{{ $marca->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="tipo_prenda_id" class="form-label">Tipo de prenda *</label>
                                <select name="tipo_prenda_id" id="tipo_prenda_id" class="form-select" required>
                                    <option value="">Selecciona...</option>
                                    @foreach ($tiposPrenda as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="talla_id" class="form-label">Talla *</label>
                                <select name="talla_id" id="talla_id" class="form-select" required disabled>
                                    <option value="">Primero elige el tipo</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="condicion_id" class="form-label">Condición *</label>
                                <select name="condicion_id" id="condicion_id" class="form-select" required>
                                    <option value="">Selecciona...</option>
                                    @foreach ($condiciones as $condicion)
                                        <option value="{{ $condicion->id }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="estado_id" class="form-label">Estado *</label>
                                <select name="estado_id" id="estado_id" class="form-select" required>
                                    <option value="">Selecciona...</option>
                                    @foreach ($estados as $estado)
                                        <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="precio" class="form-label">Precio (L, sin ISV) *</label>
                                <input type="number" step="0.01" min="0" name="precio" id="precio" class="form-control"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label for="fecha_ingreso" class="form-label">Fecha de ingreso *</label>
                                <input type="date" name="fecha_ingreso" id="fecha_ingreso" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <input type="text" name="descripcion" id="descripcion" maxlength="255" class="form-control">
                            </div>

                            <div class="col-12">
                                <hr class="my-1">
                                <strong>Medidas en cm</strong>
                                <span class="text-body-secondary small">(opcionales; cada prenda usa las que
                                    apliquen)</span>
                            </div>

                            <div class="col-6 col-md-3">
                                <label for="hombro" class="form-label">Hombro</label>
                                <input type="number" step="0.01" min="0" name="hombro" id="hombro" class="form-control">
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="pecho" class="form-label">Pecho</label>
                                <input type="number" step="0.01" min="0" name="pecho" id="pecho" class="form-control">
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="cintura" class="form-label">Cintura</label>
                                <input type="number" step="0.01" min="0" name="cintura" id="cintura" class="form-control">
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="largo" class="form-label">Largo</label>
                                <input type="number" step="0.01" min="0" name="largo" id="largo" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="btnGuardarPrenda">Guardar prenda</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal para confirmar eliminación --}}
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Eliminar prenda</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    ¿Seguro que deseas eliminar la prenda <strong id="eliminarCodigo"></strong>?
                    <div id="eliminarError" class="text-danger mt-2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">Eliminar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const urlBase = "{{ url('/admin/prendas') }}";
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        const tiposData = @json($tiposPrenda->map(fn($t) => [
            'id' => $t->id,
            'grupo_talla_id' => $t->grupo_talla_id,
        ]));
        
        const tallasData = @json($tallas);
        
        const tbody = document.getElementById('tablaPrendas');
        const form = document.getElementById('formPrenda');
        const cajaErrores = document.getElementById('erroresPrenda');
        const btnGuardar = document.getElementById('btnGuardarPrenda');

        const selectTipo = document.getElementById('tipo_prenda_id');
        const selectTalla = document.getElementById('talla_id');

        const modalPrenda = new coreui.Modal(document.getElementById('modalPrenda'));
        const modalEliminar = new coreui.Modal(document.getElementById('modalEliminar'));

        let urlActual = null;
        let metodoActual = 'POST'; // POST = crear, PUT = editar
        let filaEliminar = null;

        // ---------- Utilidades ----------
        const esc = (t) => String(t ?? '').replace(/[&<>"']/g, c =>
            ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        const fmt = (n, d) => Number(n ?? 0).toLocaleString('en-US',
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

        function cargarTallas(tipoId, tallaId = null) {
            const tipo = tiposData.find(t => String(t.id) === String(tipoId));
            selectTalla.innerHTML = '';

            if (!tipo) {
                selectTalla.disabled = true;
                selectTalla.innerHTML = '<option value="">Primero elige el tipo</option>';
                return;
            }

            const opciones = tallasData.filter(t => String(t.grupo_talla_id) === String(tipo.grupo_talla_id));
            selectTalla.disabled = false;
            selectTalla.innerHTML = '<option value="">Selecciona talla...</option>';

            opciones.forEach(t => {
                const opt = document.createElement('option');
                opt.value = t.id;
                opt.textContent = t.nombre;
                if (tallaId && String(t.id) === String(tallaId)) {
                    opt.selected = true;
                }
                selectTalla.appendChild(opt);
            });
        }

        selectTipo.addEventListener('change', () => cargarTallas(selectTipo.value));

        // Dibuja (o redibuja) una fila con los datos de la prenda
        function pintarFila(tr, p) {
            tr.id = 'fila-' + p.id;
            tr.innerHTML = `
                <td>${esc(p.sku)}</td>
                <td>${esc(p.nombre)}</td>
                <td>${esc(p.marca?.nombre ?? '—')}</td>
                <td>${esc(p.tipo_prenda?.nombre ?? p.tipoPrenda?.nombre ?? '—')}</td>
                <td>${esc(p.talla?.nombre ?? '—')}</td>
                <td>${esc(p.condicion?.nombre ?? '—')}</td>
                <td>${esc(p.estado?.nombre ?? '—')}</td>
                <td>L ${fmt(p.precio, 2)}</td>
                <td>${esc((p.fecha_ingreso ?? '').slice(0, 10))}</td>
                <td class="text-end">
                    <div class="d-inline-flex gap-1">
                        <button type="button" class="btn btn-warning btn-sm btn-editar">Editar</button>
                        <button type="button" class="btn btn-danger btn-sm btn-eliminar">Eliminar</button>
                    </div>
                </td>`;

            const editar = tr.querySelector('.btn-editar');
            editar.dataset.url = `${urlBase}/${p.id}`;
            editar.dataset.prenda = JSON.stringify(p);

            const eliminar = tr.querySelector('.btn-eliminar');
            eliminar.dataset.url = `${urlBase}/${p.id}`;
            eliminar.dataset.codigo = p.sku;
        }

        // ---------- Abrir el modal para CREAR ----------
        document.getElementById('btnNuevo').addEventListener('click', () => {
            form.reset();
            cajaErrores.classList.add('d-none');
            cargarTallas(null);
            document.getElementById('modalPrendaTitulo').textContent = 'Nueva prenda';
            document.getElementById('fecha_ingreso').value = new Date().toISOString().slice(0, 10);
            urlActual = urlBase;
            metodoActual = 'POST';
            modalPrenda.show();
        });

        // ---------- Botones de cada fila (Editar y Eliminar) ----------
        tbody.addEventListener('click', (e) => {
            const editar = e.target.closest('.btn-editar');
            if (editar) {
                const p = JSON.parse(editar.dataset.prenda);
                form.reset();
                cajaErrores.classList.add('d-none');

                ['sku', 'nombre', 'fardo_id', 'drop_id', 'marca_id', 'tipo_prenda_id',
                    'condicion_id', 'estado_id', 'precio', 'descripcion'].forEach(campo => {
                        if (form.elements[campo]) {
                            form.elements[campo].value = p[campo] ?? '';
                        }
                    });

                ['hombro', 'pecho', 'cintura', 'largo'].forEach(medida => {
                    if (form.elements[medida]) {
                        form.elements[medida].value = p[medida] ?? p.medidas?.[medida] ?? '';
                    }
                });

                if (form.elements.fecha_ingreso) {
                    form.elements.fecha_ingreso.value = (p.fecha_ingreso ?? '').slice(0, 10);
                }

                cargarTallas(p.tipo_prenda_id, p.talla_id);
                document.getElementById('modalPrendaTitulo').textContent = 'Editar prenda: ' + p.sku;
                urlActual = editar.dataset.url;
                metodoActual = 'PUT';
                modalPrenda.show();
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
            e.preventDefault();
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
                    const p = data.prenda;
                    if (metodoActual === 'POST') {
                        const vacia = tbody.querySelector('td[colspan]');
                        if (vacia) vacia.parentElement.remove();
                        const tr = document.createElement('tr');
                        pintarFila(tr, p);
                        tbody.prepend(tr);
                    } else {
                        pintarFila(document.getElementById('fila-' + p.id), p);
                    }
                    modalPrenda.hide();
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
                btnGuardar.textContent = 'Guardar prenda';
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