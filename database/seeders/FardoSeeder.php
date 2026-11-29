<?php

namespace Database\Seeders;

use App\Models\Fardo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FardoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Fardo::insert ([

        [
            'proveedor_id' => 1,
            'codigo' => 'fardo-001',
            'costo_usd' => 350,
            'tipo_cambio' => 24.50,
            'costos_adicionales' => 500,
            'peso' => 35,
            'cantidad_estimada' => 5,
            'fecha_llegada' => '2016-11-01',
        ],

        [
            'proveedor_id' => 2,
            'codigo' => 'fardo-002',
            'costo_usd' => 300,
            'tipo_cambio' => 24.50,
            'costos_adicionales' => 450,
            'peso' => 30,
            'cantidad_estimada' => 5,
            'fecha_llegada' => '2016-11-03',
        ],

        [
            'proveedor_id' => 3,
            'codigo' => 'fardo-003',
            'costo_usd' => 450,
            'tipo_cambio' => 24.50,
            'costos_adicionales' => 650,
            'peso' => 40,
            'cantidad_estimada' => 5,
            'fecha_llegada' => '2016-11-10',
        ],

        [
            'proveedor_id' => 4,
            'codigo' => 'fardo-004',
            'costo_usd' => 500,
            'tipo_cambio' => 24.50,
            'costos_adicionales' => 700,
            'peso' => 45,
            'cantidad_estimada' => 5,
            'fecha_llegada' => '2016-11-12',
        ],

        ]) 
    }
}
