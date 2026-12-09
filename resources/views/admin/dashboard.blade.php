@extends('layouts.admin')

@section('titulo', 'Prendas')

@section('contenido')
    <div class="row">
        <div class="col-sm-6 col-lg-3">
            <div class="card text-white bg-primary mb-4">
                <div class="card-body">
                    <div class="fs-4 fw-semibold">L {{ number_format($ventasTotales, 2) }}</div>
                    <div>Ventas totales (sin ISV)</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card text-white bg-info mb-4">
                <div class="card-body">
                    <div class="fs-4 fw-semibold">L {{ number_format($ticketPromedio, 2) }}</div>
                    <div>Ticket promedio ({{ $totalOrdenes }} órdenes)</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card text-white bg-success mb-4">
                <div class="card-body">
                    <div class="fs-4 fw-semibold">{{ $porcentajeVendidas }}%</div>
                    <div>Piezas vendidas ({{ $vendidas }} de {{ $totalPrendas }})</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card text-white bg-warning mb-4">
                <div class="card-body">
                    <div class="fs-4 fw-semibold">{{ $disponibles }}</div>
                    <div>Piezas disponibles</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Rentabilidad por fardo</strong>
            <span class="text-body-secondary small">Costo del fardo vs. dinero recaudado (sin ISV)</span>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <strong>Costo del fardo vs. recaudado</strong>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 320px;">
                    <canvas id="graficoRentabilidad"></canvas>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Fardo</th>
                            <th class="text-end">Costo del fardo</th>
                            <th class="text-center">Vendidas</th>
                            <th class="text-end">Recaudado</th>
                            <th style="min-width: 140px">Recuperado</th>
                            <th class="text-end">Ganancia neta</th>
                            <th class="text-end">Utilidad de lo vendido</th>
                        </tr>
                    </thead>
                    <tbody id="tablaRentabilidad">
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary">Cargando...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/vendors/chart.js/js/chart.umd.js') }}"></script>
    <script>
        const cuerpo = document.getElementById('tablaRentabilidad');

        const lempiras = (n) => 'L ' + Number(n).toLocaleString('en-US',
            { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        const esc = (t) => String(t ?? '').replace(/[&<>"']/g, c =>
            ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        let grafico = null;

        function dibujarGrafico(fardos) {
    const canvas = document.getElementById('graficoRentabilidad');
    if (grafico) grafico.destroy();

    grafico = new Chart(canvas, {
        type: 'bar',
        data: {
            labels: fardos.map(f => f.codigo),
            datasets: [
                {
                    label: 'Costo del fardo',
                    data: fardos.map(f => f.costo_fardo),
                    backgroundColor: 'rgba(239, 68, 68, 0.75)',
                    hoverBackgroundColor: 'rgba(220, 38, 38, 0.9)',
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 42
                },
                {
                    label: 'Recaudado',
                    data: fardos.map(f => f.recaudado),
                    backgroundColor: 'rgba(16, 185, 129, 0.75)',
                    hoverBackgroundColor: 'rgba(5, 150, 105, 0.9)',
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 42
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    labels: { usePointStyle: true, boxWidth: 8 }
                },
                tooltip: {
                    padding: 10,
                    callbacks: {
                        label: (c) => ` ${c.dataset.label}: ${lempiras(c.parsed.y)}`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: 'rgba(128, 128, 128, 0.12)' },
                    ticks: {
                        callback: (v) => 'L ' + Number(v).toLocaleString('en-US')
                    }
                }
            }
        }
    });
}
        async function cargarRentabilidad() {
            try {
                const res = await fetch("{{ route('admin.dashboard.rentabilidad') }}", {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('Error ' + res.status);
                const fardos = await res.json();
                dibujarGrafico(fardos);
                if (fardos.length === 0) {
                    cuerpo.innerHTML = '<tr><td colspan="7" class="text-center text-body-secondary">No hay fardos registrados.</td></tr>';
                    return;
                }

                cuerpo.innerHTML = fardos.map(f => {
                    const clase = f.ganancia_neta >= 0 ? 'text-success' : 'text-danger';
                    const barra = Math.min(f.recuperado_pct, 100);
                    const colorBarra = f.recuperado_pct >= 100 ? 'bg-success' : 'bg-warning';

                    return `
                                <tr>
                                    <td><strong>${esc(f.codigo)}</strong></td>
                                    <td class="text-end">${lempiras(f.costo_fardo)}</td>
                                    <td class="text-center">${f.prendas_vendidas} / ${f.prendas_total}</td>
                                    <td class="text-end">${lempiras(f.recaudado)}</td>
                                    <td>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar ${colorBarra}" style="width: ${barra}%"></div>
                                        </div>
                                        <small class="text-body-secondary">${f.recuperado_pct}%</small>
                                    </td>
                                    <td class="text-end fw-semibold ${clase}">${lempiras(f.ganancia_neta)}</td>
                                    <td class="text-end">${lempiras(f.utilidad_vendido)}</td>
                                </tr>`;
                }).join('');
            } catch (e) {
                cuerpo.innerHTML = '<tr><td colspan="7" class="text-center text-danger">No se pudieron cargar los datos.</td></tr>';
            }
        }

        cargarRentabilidad();
    </script>
@endpush