<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Factura;

class FacturaController extends Controller
{
    public function index()
    {
        $facturas = Factura::withCount('detalles')
            ->orderByDesc('id')
            ->get();

        return view('admin.facturas.index', compact('facturas'));
    }

    public function show(Factura $factura)
    {
        return response()->json(
            $factura->load(['detalles.prenda', 'cai', 'orden'])
        );
    }

    public function imprimir(Factura $factura)
    {
        $factura->load(['detalles', 'cai', 'orden']);

        return view('facturas.imprimir', [
            'factura' => $factura,
            'volver' => route('admin.facturas.index'),
        ]);
    }

}