<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Orden;
use App\Models\Prenda;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrdenSeeder extends Seeder
{
    private const FLETE = 100.00;   // flete fijo, en lempiras
    private const ISV   = 0.15;

    public function run(): void
    {
        // Evita duplicar las órdenes si se ejecuta dos veces
        if (Orden::exists()) {
            return;
        }

        $clientes = Cliente::orderBy('id')->get();

        // Las prendas que ya están marcadas como Vendida
        $vendidas = Prenda::whereHas('estado', fn ($q) => $q->where('nombre', 'Vendida'))
            ->orderBy('id')
            ->get();

        // Cuántas prendas lleva cada orden (suma 7), su estado y hace cuántos días se hizo
        $plan = [
            ['prendas' => 2, 'estado' => 'entregada', 'dias' => 28,
             'departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa',  'direccion' => 'Col. Kennedy, bloque 12, casa 4'],
            ['prendas' => 1, 'estado' => 'entregada', 'dias' => 21,
             'departamento' => 'Cortés',            'ciudad' => 'San Pedro Sula', 'direccion' => 'Barrio Guamilito, 3 calle, 5 avenida'],
            ['prendas' => 2, 'estado' => 'enviada',   'dias' => 14,
             'departamento' => 'Atlántida',         'ciudad' => 'La Ceiba',       'direccion' => 'Col. El Naranjal, casa 20'],
            ['prendas' => 1, 'estado' => 'pagada',    'dias' => 7,
             'departamento' => 'Comayagua',         'ciudad' => 'Comayagua',      'direccion' => 'Barrio Torondón, frente al parque'],
            ['prendas' => 1, 'estado' => 'pagada',    'dias' => 2,
             'departamento' => 'Choluteca',         'ciudad' => 'Choluteca',      'direccion' => 'Col. Las Brisas, casa 8'],
        ];

        DB::transaction(function () use ($plan, $clientes, $vendidas) {
            $indice = 0;

            foreach ($plan as $i => $datos) {
                $prendas = $vendidas->slice($indice, $datos['prendas']);
                $indice += $datos['prendas'];

                $subtotal = $prendas->sum('precio');
                $isv      = round($subtotal * self::ISV, 2);

                $orden = new Orden([
                    'cliente_id'   => $clientes[$i]->id,
                    'estado'       => $datos['estado'],
                    'departamento' => $datos['departamento'],
                    'ciudad'       => $datos['ciudad'],
                    'direccion'    => $datos['direccion'],
                    'subtotal'     => $subtotal,
                    'isv'          => $isv,
                    'flete'        => self::FLETE,
                    'total'        => $subtotal + $isv + self::FLETE,
                ]);
                $orden->created_at = now()->subDays($datos['dias']);
                $orden->save();

                foreach ($prendas as $prenda) {
                    $orden->items()->create([
                        'prenda_id' => $prenda->id,
                        'precio'    => $prenda->precio,   // precio congelado, sin ISV
                    ]);
                }
            }
        });
    }
}