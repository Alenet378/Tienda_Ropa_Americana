<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Orden;

class OrdenController extends Controller
{
    public function index()
    {
        $ordenes = $ordenes = Orden::with(['cliente.usuario', 'factura'])
            ->withCount('items')
            ->orderByDesc('id')
            ->get();

        return view('admin.ordenes.index', compact('ordenes'));
    }

    public function show(Orden $orden)
    {
        return response()->json(
            $orden->load(['cliente.usuario', 'items.prenda', 'factura'])
        );
    }
}