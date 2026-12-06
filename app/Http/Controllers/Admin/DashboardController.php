<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Orden;
use App\Models\Prenda;

class DashboardController extends Controller
{
    public function index()
    {
        // Una sola consulta para las métricas de ventas (sin contar canceladas)
        $ventas = Orden::where('estado', '!=', 'cancelada')
            ->selectRaw('COUNT(*) as ordenes, COALESCE(SUM(subtotal), 0) as total, COALESCE(AVG(subtotal), 0) as ticket')
            ->first();

        // Una sola consulta para contar prendas por estado
        $porEstado = Prenda::join('estados_prenda', 'estados_prenda.id', '=', 'prendas.estado_id')
            ->selectRaw('estados_prenda.nombre as estado, COUNT(*) as total')
            ->groupBy('estados_prenda.nombre')
            ->pluck('total', 'estado');

        $vendidas    = $porEstado['Vendida'] ?? 0;
        $disponibles = $porEstado['Disponible'] ?? 0;
        $totalPrendas = $porEstado->sum();
        $porcentajeVendidas = $totalPrendas > 0 ? round($vendidas / $totalPrendas * 100, 1) : 0;

        return view('admin.dashboard', [
            'ventasTotales'      => $ventas->total,
            'ticketPromedio'     => $ventas->ticket,
            'totalOrdenes'       => $ventas->ordenes,
            'vendidas'           => $vendidas,
            'disponibles'        => $disponibles,
            'totalPrendas'       => $totalPrendas,
            'porcentajeVendidas' => $porcentajeVendidas,
        ]);
    }

    public function rentabilidad()
{
    $filas = DB::table('fardos as f')
        ->leftJoin('prendas as p', 'p.fardo_id', '=', 'f.id')
        ->leftJoin('orden_items as oi', 'oi.prenda_id', '=', 'p.id')
        ->leftJoin('ordenes as o', function ($join) {
            $join->on('o.id', '=', 'oi.orden_id')->where('o.estado', '!=', 'cancelada');
        })
        ->leftJoin('costos_prenda as cp', 'cp.prenda_id', '=', 'p.id')
        ->groupBy('f.id', 'f.codigo', 'f.costo_usd', 'f.tipo_cambio', 'f.costos_adicionales')
        ->orderBy('f.id')
        ->selectRaw('
            f.id,
            f.codigo,
            (f.costo_usd * f.tipo_cambio + f.costos_adicionales) as costo_fardo,
            COUNT(DISTINCT p.id) as prendas_total,
            COUNT(DISTINCT CASE WHEN o.id IS NOT NULL THEN p.id END) as prendas_vendidas,
            COALESCE(SUM(CASE WHEN o.id IS NOT NULL THEN oi.precio END), 0) as recaudado,
            COALESCE(SUM(CASE WHEN o.id IS NOT NULL THEN cp.costo END), 0) as costo_vendido
        ')
        ->get()
        ->map(function ($f) {
            $f->costo_fardo       = round($f->costo_fardo, 2);
            $f->recaudado         = round($f->recaudado, 2);
            $f->ganancia_neta     = round($f->recaudado - $f->costo_fardo, 2);
            $f->utilidad_vendido  = round($f->recaudado - $f->costo_vendido, 2);
            $f->recuperado_pct    = $f->costo_fardo > 0
                ? round($f->recaudado / $f->costo_fardo * 100, 1) : 0;
            return $f;
        });

    return response()->json($filas);
}

}