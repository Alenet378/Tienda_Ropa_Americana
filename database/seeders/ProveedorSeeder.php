<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Proveedor::insert([

        ['nombre' => 'American Clothing', 'telefono' => '98765432'],
        ['nombre' => 'Kima Shop', 'telefono' => '86870123'],
        ['nombre' => 'Multimarcas International', 'telefono' => '99123415'],
        ['nombre' => 'Divas Shop', 'telefono' => '98778654'],


        ]);
    }
}
