<?php

namespace Database\Seeders;

use App\Models\Cai;
use App\Models\Factura;
use App\Models\Orden;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacturaSeeder extends Seeder
{
    public function run(): void
    {
        // Solo las órdenes que todavía no tienen factura (se puede ejecutar dos veces sin duplicar)
        $ordenes = Orden::where('estado', '!=', 'cancelada')
            ->doesntHave('factura')
            ->with(['items.prenda', 'cliente.usuario'])
            ->orderBy('id')
            ->get();

        if ($ordenes->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($ordenes) {
            $cai = Cai::where('activo', true)->lockForUpdate()->firstOrFail();

            if ($cai->correlativo_actual + $ordenes->count() > $cai->rango_final) {
                throw new \RuntimeException('El rango del CAI no alcanza para estas facturas.');
            }

            foreach ($ordenes as $orden) {
                $cai->correlativo_actual++;

                $factura = Factura::create([
                    'orden_id'        => $orden->id,
                    'cai_id'          => $cai->id,
                    // 000-001-01-00000001 (16 dígitos con el correlativo de 8)
                    'numero'          => sprintf('%s-%s-%s-%08d',
                        $cai->establecimiento, $cai->punto_emision,
                        $cai->tipo_documento, $cai->correlativo_actual),
                    // Los datos del cliente se copian: la factura queda congelada
                    'rtn_cliente'     => $orden->cliente->rtn,        // null = consumidor final
                    'nombre_cliente'  => $orden->cliente->usuario->nombre,
                    'importe_gravado' => $orden->subtotal,
                    'importe_exento'  => $orden->flete,
                    'isv_15'          => $orden->isv,
                    'total'           => $orden->total,
                    'estado'          => 'emitida',
                    'fecha_emision'   => $orden->created_at,
                ]);

                foreach ($orden->items as $item) {
                    $factura->detalles()->create([
                        'prenda_id'   => $item->prenda_id,
                        'descripcion' => $item->prenda->nombre.' ('.$item->prenda->sku.')',
                        'precio'      => $item->precio,
                    ]);
                }
            }

            // Guarda hasta dónde llegó el correlativo, para que la próxima factura sea la 6
            $cai->save();
        });
    }
}