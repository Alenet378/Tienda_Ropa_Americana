<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\MedidaCliente;
use Illuminate\Database\Seeder;

class MedidaClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = Cliente::orderBy('id')->get();

        foreach ($clientes as $index => $cliente) {

            // Evita duplicar las medidas del cliente
            if (MedidaCliente::where('cliente_id', $cliente->id)->exists()) {
                continue;
            }

            // Genera medidas de ejemplo para cada cliente
            $variaciones = [
                ['hombro' => 42, 'pecho' => 88,  'cintura' => 74, 'largo' => 65],
                ['hombro' => 45, 'pecho' => 92,  'cintura' => 82, 'largo' => 70],
                ['hombro' => 40, 'pecho' => 84,  'cintura' => 72, 'largo' => 63],
                ['hombro' => 47, 'pecho' => 102, 'cintura' => 90, 'largo' => 73],
                ['hombro' => 43, 'pecho' => 92,  'cintura' => 80, 'largo' => 68],
                ['hombro' => 39, 'pecho' => 82,  'cintura' => 70, 'largo' => 62],
                ['hombro' => 44, 'pecho' => 90,  'cintura' => 78, 'largo' => 66],
                ['hombro' => 48, 'pecho' => 105, 'cintura' => 92, 'largo' => 75],
            ];

            $medidas = $variaciones[$index % count($variaciones)];

            MedidaCliente::create([
                'cliente_id' => $cliente->id,
                'hombro'     => $medidas['hombro'],
                'pecho'      => $medidas['pecho'],
                'cintura'    => $medidas['cintura'],
                'largo'      => $medidas['largo'],
            ]);
        }
    }
}
