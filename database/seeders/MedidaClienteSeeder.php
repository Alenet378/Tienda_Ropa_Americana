<?php

namespace Database\Seeders;

use App\Models\MedidaCliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedidaClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MedidaCliente::insert([
            //creación de medidas para los 20 clientes
            [ 'cliente_id' => 6, 'hombro' => 42, 'pecho ' => 88, 'cintura' => 74, 'largo' => 65, ],
            [ 'cliente_id' => 7, 'hombro' => 45, 'pecho ' => 92, 'cintura' => 82, 'largo' => 70, ],
            [ 'cliente_id' => 8, 'hombro' => 40, 'pecho ' => 84, 'cintura' => 72, 'largo' => 63, ],
            [ 'cliente_id' => 9, 'hombro' => 47, 'pecho ' => 102, 'cintura' => 90, 'largo' => 73, ],
            [ 'cliente_id' => 10, 'hombro' => 43, 'pecho ' => 92, 'cintura' => 80, 'largo' => 68, ],
            [ 'cliente_id' => 11, 'hombro' => 39, 'pecho ' => 82, 'cintura' => 70, 'largo' => 62, ],
            [ 'cliente_id' => 12, 'hombro' => 44, 'pecho ' => 90, 'cintura' => 78, 'largo' => 66, ],
            [ 'cliente_id' => 13, 'hombro' => 48, 'pecho ' => 105, 'cintura' => 92, 'largo' => 75, ],
            [ 'cliente_id' => 14, 'hombro' => 42, 'pecho ' => 88, 'cintura' => 74, 'largo' => 65, ],
            [ 'cliente_id' => 15, 'hombro' => 45, 'pecho ' => 92, 'cintura' => 82, 'largo' => 71, ],
            [ 'cliente_id' => 16, 'hombro' => 40, 'pecho ' => 84, 'cintura' => 72, 'largo' => 64, ],
            [ 'cliente_id' => 17, 'hombro' => 47, 'pecho ' => 102, 'cintura' => 90, 'largo' => 74, ],
            [ 'cliente_id' => 18, 'hombro' => 43, 'pecho ' => 92, 'cintura' => 80, 'largo' => 69, ],
            [ 'cliente_id' => 19, 'hombro' => 39, 'pecho ' => 82, 'cintura' => 70, 'largo' => 63, ],
            [ 'cliente_id' => 20, 'hombro' => 44, 'pecho ' => 90, 'cintura' => 78, 'largo' => 67, ],
            [ 'cliente_id' => 21, 'hombro' => 48, 'pecho ' => 105, 'cintura' => 92, 'largo' => 76, ],
            [ 'cliente_id' => 22, 'hombro' => 42, 'pecho ' => 88, 'cintura' => 74, 'largo' => 65, ],
            [ 'cliente_id' => 23, 'hombro' => 45, 'pecho ' => 93, 'cintura' => 83, 'largo' => 74, ],
            [ 'cliente_id' => 24, 'hombro' => 40, 'pecho ' => 85, 'cintura' => 73, 'largo' => 65, ],
            [ 'cliente_id' => 25, 'hombro' => 47, 'pecho ' => 103, 'cintura' => 91, 'largo' => 74, ],  
            
        ]);
    }
}
