<?php

namespace Database\Seeders;

use App\Models\CostoPrenda;
use App\Models\Prenda;
use Illuminate\Database\Seeder;

class CostoPrendaSeeder extends Seeder
{
    public function run(): void
    {
        // Costo = 40% del precio de venta. El fardo se toma de la propia prenda.
        $filas = Prenda::doesntHave('costo')->get()->map(fn ($p) => [
            'prenda_id'  => $p->id,
            'fardo_id'   => $p->fardo_id,
            'costo'      => round($p->precio * 0.40, 2),
            'created_at' => now(),
        ])->all();

        CostoPrenda::insert($filas);
    }
}