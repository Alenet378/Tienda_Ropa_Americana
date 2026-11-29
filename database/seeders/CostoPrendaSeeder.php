<?php

namespace Database\Seeders;

use App\Models\CostoPrenda;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CostoPrendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CostoPrenda::insert([

        ['prenda_id' => 1, 'costo' => 88], //Costo será igual al 40% de venta
        ['prenda_id' => 2, 'costo' => 90],
        ['prenda_id' => 3, 'costo' => 88],
        ['prenda_id' => 4, 'costo' => 114],
        ['prenda_id' => 5, 'costo' => 90],
        ['prenda_id' => 6, 'costo' => 90],
        ['prenda_id' => 7, 'costo' => 154],
        ['prenda_id' => 8, 'costo' => 154],
        ['prenda_id' => 9, 'costo' => 154],
        ['prenda_id' => 10, 'costo' => 80],
        ['prenda_id' => 11, 'costo' => 80],
        ['prenda_id' => 12, 'costo' => 108],
        ['prenda_id' => 13, 'costo' => 152],
        ['prenda_id' => 14, 'costo' => 144],
        ['prenda_id' => 15, 'costo' => 152],
        ['prenda_id' => 16, 'costo' => 80],
        ['prenda_id' => 17, 'costo' => 100],
        ['prenda_id' => 18, 'costo' => 80],
        ['prenda_id' => 19, 'costo' => 96],
        ['prenda_id' => 20, 'costo' => 90],
        ['prenda_id' => 21, 'costo' => 114],
        ['prenda_id' => 22, 'costo' => 128],
        ['prenda_id' => 23, 'costo' => 140],
        ['prenda_id' => 24, 'costo' => 148],
        ['prenda_id' => 25, 'costo' => 120],
        ['prenda_id' => 26, 'costo' => 128],
        ['prenda_id' => 27, 'costo' => 120],
    
        ]);
    }
}
