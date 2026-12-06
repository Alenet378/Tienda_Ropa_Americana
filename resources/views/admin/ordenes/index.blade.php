@extends('layouts.admin')

@section('titulo', 'Órdenes')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header">
            <strong>Historial de órdenes</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Ciudad</th>
                            <th class="text-center">Prendas</th>
                            <th class="text-end">Total</th>
                            <th>Estado</th>
                            <th>Factura</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ordenes as $orden)
                            @php
                                $color = match ($orden->estado) {
                                    'pagada'    => 'info',
                                    'enviada'   => 'warning',
                                    'entregada' => 'success',
                                    'cancelada' => 'danger',
                                    default     => 'secondary',
                                };
                            @endphp
                            <tr>
                                <td>{{ $orden->id }}</td>
                                <td>{{ $orden->created_at->format('d/m/Y') }}</td>
                                <td>{{ $orden->cliente->usuario->nombre ?? '—' }}</td>
                                <td>{{ $orden->ciudad }}</td>
                                <td class="text-center">{{ $orden->items_count }}</td>
                                <td class="text-end">L {{ number_format($orden->total, 2) }}</td>
                                <td><span class="badge bg-{{ $color }}">{{ ucfirst($orden->estado) }}</span></td>
                                <td>{{ $orden->factura->numero ?? '—' }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-info btn-sm text-white btn-detalle"
                                            data-url="{{ route('admin.ordenes.show', $orden) }}">
                                        Ver detalle
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-body-secondary">No hay órdenes registradas.</td>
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
                    <h5 class="modal-title" id="detalleTitulo">Detalle de la orden</h5>
                    <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body" id="detalleCuerpo">
                    <div class="text-center text-body-secondary">Cargando...</div>
                </div>
                <div class="modal-footer">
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

    function pintarDetalle(o) {
        const filas = o.items.map(i => `
            <tr>
                <td>${esc(i.prenda.sku)}</td>
                <td>${esc(i.prenda.nombre)}</td>
                <td class="text-end">${lempiras(i.precio)}</td>
            </tr>`).join('');

        const factura = o.factura
            ? `${esc(o.factura.numero)} <span class="badge bg-success">${esc(o.factura.estado)}</span>`
            : 'Sin factura';

        document.getElementById('detalleTitulo').textContent = 'Orden #' + o.id;

        cuerpo.innerHTML = `
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="text-body-secondary small">Cliente</div>
                    <div class="fw-semibold">${esc(o.cliente.usuario.nombre)}</div>
                    <div>${esc(o.cliente.usuario.correo)}</div>
                    <div>Tel. ${esc(o.cliente.telefono)}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-body-secondary small">Envío</div>
                    <div>${esc(o.direccion)}</div>
                    <div>${esc(o.ciudad)}, ${esc(o.departamento)}</div>
                    <div class="mt-1"><span class="text-body-secondary small">Factura:</span> ${factura}</div>
                </div>
            </div>

            <table class="table table-sm align-middle">
                <thead><tr><th>SKU</th><th>Prenda</th><th class="text-end">Precio</th></tr></thead>
                <tbody>${filas}</tbody>
            </table>

            <div class="d-flex flex-column align-items-end">
                <div>Subtotal: <strong>${lempiras(o.subtotal)}</strong></div>
                <div>ISV 15%: <strong>${lempiras(o.isv)}</strong></div>
                <div>Flete: <strong>${lempiras(o.flete)}</strong></div>
                <div class="fs-5">Total: <strong>${lempiras(o.total)}</strong></div>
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