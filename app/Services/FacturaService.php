<?php

namespace App\Services;

use App\Models\Cai;
use App\Models\Factura;
use App\Models\Orden;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FacturaService
{
    public function emitir(Orden $orden): Factura
    {
        return DB::transaction(function () use ($orden) {
            $orden->loadMissing(['items.prenda', 'cliente.usuario']);

            // lockForUpdate: si dos compras llegan a la vez, la segunda espera
            // y recibe el número siguiente
            $cai = Cai::where('activo', true)->lockForUpdate()->first();

            if (! $cai) {
                throw ValidationException::withMessages([
                    'factura' => 'No hay un CAI activo para emitir facturas.',
                ]);
            }

            if ($cai->fecha_limite->copy()->endOfDay()->isPast()) {
                throw ValidationException::withMessages([
                    'factura' => 'El CAI venció. No se pueden emitir facturas.',
                ]);
            }

            if ($cai->correlativo_actual + 1 > $cai->rango_final) {
                throw ValidationException::withMessages([
                    'factura' => 'Se agotó el rango autorizado del CAI.',
                ]);
            }

            $cai->correlativo_actual++;
            $cai->save();

            $factura = Factura::create([
                'orden_id'        => $orden->id,
                'cai_id'          => $cai->id,
                'numero'          => sprintf('%s-%s-%s-%08d',
                    $cai->establecimiento, $cai->punto_emision,
                    $cai->tipo_documento, $cai->correlativo_actual),
                // Los datos del cliente se copian: la factura queda congelada
                'rtn_cliente'     => $orden->cliente->rtn,
                'nombre_cliente'  => $orden->cliente->usuario->nombre,
                'importe_gravado' => $orden->subtotal,
                'importe_exento'  => $orden->flete,
                'isv_15'          => $orden->isv,
                'total'           => $orden->total,
                'estado'          => 'emitida',
                'fecha_emision'   => now(),
            ]);

            foreach ($orden->items as $item) {
                $factura->detalles()->create([
                    'prenda_id'   => $item->prenda_id,
                    'descripcion' => $item->prenda->nombre . ' (' . $item->prenda->sku . ')',
                    'precio'      => $item->precio,
                ]);
            }

            return $factura;
        });
    }
}