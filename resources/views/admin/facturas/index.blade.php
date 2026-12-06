@extends('layouts.admin')

@section('titulo', 'Facturación')

@section('contenido')
    @php
        // Los totales no cuentan las facturas anuladas
        $vigentes = $facturas->where('estado', '!=', 'anulada');
    @endphp

    <div class="row">
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="text-body-secondary small">Facturas emitidas</div>
                    <div class="fs-4 fw-semibold">{{ $vigentes->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="text-body-secondary small">Importe gravado</div>
                    <div class="fs-4 fw-semibold">L {{ number_format($vigentes->sum('importe_gravado'), 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="text-body-secondary small">ISV 15% cobrado</div>
                    <div class="fs-4 fw-semibold">L {{ number_format($vigentes->sum('isv_15'), 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="text-body-secondary small">Total facturado</div>
                    <div class="fs-4 fw-semibold">L {{ number_format($vigentes->sum('total'), 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <strong>Historial de facturación fiscal</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>RTN</th>
                            <th class="text-end">Gravado</th>
                            <th class="text-end">ISV 15%</th>
                            <th class="text-end">Total</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($facturas as $factura)
                            <tr>
                                <td><strong>{{ $factura->numero }}</strong></td>
                                <td>{{ $factura->fecha_emision->format('d/m/Y') }}</td>
                                <td>{{ $factura->nombre_cliente }}</td>
                                <td>{{ $factura->rtn_cliente ?? 'Consumidor final' }}</td>
                                <td class="text-end">L {{ number_format($factura->importe_gravado, 2) }}</td>
                                <td class="text-end">L {{ number_format($factura->isv_15, 2) }}</td>
                                <td class="text-end">L {{ number_format($factura->total, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $factura->estado === 'anulada' ? 'danger' : 'success' }}">
                                        {{ ucfirst($factura->estado) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-info btn-sm text-white btn-detalle"
                                        data-url="{{ route('admin.facturas.show', $factura) }}">
                                        Ver detalle
                                    </button>
                                    <a href="{{ route('admin.facturas.imprimir', $factura) }}" target="_blank"
                                        class="btn btn-secondary btn-sm">
                                        Imprimir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-body-secondary">No hay facturas emitidas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal de detalle --}}
    <div class="modal fade" id="modalDetalle" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detalleTitulo">Factura</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body" id="detalleCuerpo">
                    <div class="text-center text-body-secondary">Cargando...</div>
                </div>
                
                <div class="modal-footer">
                    <a href="#" id="btnImprimirDetalle" target="_blank" class="btn btn-primary">Imprimir</a>
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const modalDetalle = new coreui.Modal(document.getElementById('modalDetalle'));
        const cuerpo = document.getElementById('detalleCuerpo');

        const esc = (t) => String(t ?? '').replace(/[&<>"']/g, c =>
            ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        const lempiras = (n) => 'L ' + Number(n).toLocaleString('en-US',
            { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        // "2027-12-31T00:00:00..." -> "31/12/2027" (sin convertir zona horaria)
        const fecha = (iso) => String(iso).slice(0, 10).split('-').reverse().join('/');

        function pintarDetalle(f) {
            const filas = f.detalles.map(d => `
                <tr>
                    <td>${esc(d.descripcion)}</td>
                    <td class="text-end">${lempiras(d.precio)}</td>
                </tr>`).join('');

            const estado = f.estado === 'anulada'
                ? '<span class="badge bg-danger">Anulada</span>'
                : '<span class="badge bg-success">Emitida</span>';

            document.getElementById('detalleTitulo').textContent = 'Factura ' + f.numero;
            document.getElementById('btnImprimirDetalle').href = `{{ url('/admin/facturas') }}/${f.id}/imprimir`;
            cuerpo.innerHTML = `
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="text-body-secondary small">Cliente</div>
                        <div class="fw-semibold">${esc(f.nombre_cliente)}</div>
                        <div>RTN: ${esc(f.rtn_cliente ?? 'Consumidor final')}</div>
                        <div class="mt-2 text-body-secondary small">Orden</div>
                        <div>#${f.orden_id}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-body-secondary small">Datos fiscales</div>
                        <div>Fecha de emisión: ${fecha(f.fecha_emision)}</div>
                        <div>Estado: ${estado}</div>
                        <div class="mt-2 text-body-secondary small">CAI</div>
                        <div class="small text-break">${esc(f.cai.codigo_cai)}</div>
                        <div class="small">Rango autorizado: ${f.cai.rango_inicial} al ${f.cai.rango_final}</div>
                        <div class="small">Fecha límite de emisión: ${fecha(f.cai.fecha_limite)}</div>
                    </div>
                </div>

                <table class="table table-sm align-middle">
                    <thead><tr><th>Descripción</th><th class="text-end">Precio</th></tr></thead>
                    <tbody>${filas}</tbody>
                </table>

                <div class="d-flex flex-column align-items-end">
                    <div>Importe gravado 15%: <strong>${lempiras(f.importe_gravado)}</strong></div>
                    <div>Importe exento: <strong>${lempiras(f.importe_exento)}</strong></div>
                    <div>ISV 15%: <strong>${lempiras(f.isv_15)}</strong></div>
                    <div class="fs-5">Total: <strong>${lempiras(f.total)}</strong></div>
                </div>`;
        }

        document.querySelector('tbody').addEventListener('click', async (e) => {
            const btn = e.target.closest('.btn-detalle');
            if (!btn) return;

            cuerpo.innerHTML = '<div class="text-center text-body-secondary">Cargando...</div>';
            modalDetalle.show();

            try {
                const res = await fetch(btn.dataset.url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('Error ' + res.status);
                pintarDetalle(await res.json());
            } catch (err) {
                cuerpo.innerHTML = '<div class="text-center text-danger">No se pudo cargar el detalle.</div>';
            }
        });
    </script>
@endpush