<?php

namespace Database\Seeders;

use App\Models\Cai;
use Illuminate\Database\Seeder;

class CaiSeeder extends Seeder
{
    public function run(): void
    {
        Cai::firstOrCreate(
            ['codigo_cai' => 'A1B2C3-D4E5F6-A7B8C9-D0E1F2-A3B4C5-D6'],
            [
                'establecimiento'    => '000',
                'punto_emision'      => '001',
                'tipo_documento'     => '01',
                'tienda'             => '01',
                'rango_inicial'      => 1,
                'rango_final'        => 500,
                'correlativo_actual' => 0,
                'fecha_limite'       => '2027-12-31',
                'activo'             => true,
            ]
        );
    }
}