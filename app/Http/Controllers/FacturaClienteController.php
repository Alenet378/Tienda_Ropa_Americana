<?php

namespace App\Http\Controllers;

use App\Models\Factura;

class FacturaClienteController extends Controller
{
    public function imprimir(Factura $factura)
    {
        $factura->load(['detalles', 'cai', 'orden.cliente']);

        // Solo el dueño de la factura puede verla
        abort_unless($factura->orden->cliente->usuario_id === auth()->id(), 403);

        return view('facturas.imprimir', [
            'factura' => $factura,
            'volver' => route('profile.edit'),
        ]);
    }
}