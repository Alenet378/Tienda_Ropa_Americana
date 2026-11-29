<?php

namespace Database\Seeders;

use App\Models\MedidaPrenda;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedidaPrendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MedidaPrenda::insert([

            ['prenda_id' => 1, 'hombro' => 38, 'pecho' => 92, 'cintura' => 88, 'largo'=> 60],
            ['prenda_id' => 2, 'hombro' => 30, 'pecho' => 95, 'cintura' => 90, 'largo'=> 58],
            ['prenda_id' => 3, 'hombro' => 37, 'pecho' => 90, 'cintura' => 86, 'largo'=> 60],
            ['prenda_id' => 4, 'hombro' => 44, 'pecho' => 106, 'cintura' => 102, 'largo'=> 72],
            ['prenda_id' => 5, 'hombro' => 42, 'pecho' => 100, 'cintura' => 96, 'largo'=> 70],
            ['prenda_id' => 6, 'hombro' => 40, 'pecho' => 95, 'cintura' => 90, 'largo'=> 68],
            ['prenda_id' => 7, 'hombro' => null, 'pecho' => null, 'cintura' => null, 'largo'=> null],
            ['prenda_id' => 8, 'hombro' => null, 'pecho' => null, 'cintura' => null, 'largo'=> null],
            ['prenda_id' => 9, 'hombro' => null, 'pecho' => null, 'cintura' => null, 'largo'=> null],
            ['prenda_id' => 10, 'hombro' => null, 'pecho' => null, 'cintura' => 72, 'largo'=> 78],
            ['prenda_id' => 11, 'hombro' => null, 'pecho' => null, 'cintura' => 74, 'largo'=> 85],
            ['prenda_id' => 12, 'hombro' => null, 'pecho' => null, 'cintura' => 68, 'largo'=> 82],
            ['prenda_id' => 13, 'hombro' => 40, 'pecho' => 96, 'cintura' => 84, 'largo'=> 140],
            ['prenda_id' => 14, 'hombro' => 42, 'pecho' => 100, 'cintura' => 88, 'largo'=> 145],
            ['prenda_id' => 15, 'hombro' => 39, 'pecho' => 92, 'cintura' => 80, 'largo'=> 140],
            ['prenda_id' => 16, 'hombro' => null, 'pecho' => null, 'cintura' => 78, 'largo'=> 102],
            ['prenda_id' => 17, 'hombro' => null, 'pecho' => null, 'cintura' => 90, 'largo'=> 105],
            ['prenda_id' => 18, 'hombro' => null, 'pecho' => null, 'cintura' => 82, 'largo'=> 103],
            ['prenda_id' => 19, 'hombro' => 44, 'pecho' => 104, 'cintura' => 100, 'largo'=> 68],
            ['prenda_id' => 20, 'hombro' => 40, 'pecho' => 92, 'cintura' => 88, 'largo'=> 65],
            ['prenda_id' => 21, 'hombro' => 46, 'pecho' => 108, 'cintura' => 104, 'largo'=> 72],
            ['prenda_id' => 22, 'hombro' => 38, 'pecho' => 90, 'cintura' => 74, 'largo'=> 112],
            ['prenda_id' => 23, 'hombro' => 42, 'pecho' => 98, 'cintura' => 84, 'largo'=> 95],
            ['prenda_id' => 24, 'hombro' => 41, 'pecho' => 96, 'cintura' => 80, 'largo'=> 118],
            ['prenda_id' => 25, 'hombro' => null, 'pecho' => null, 'cintura' => null, 'largo'=> null],
            ['prenda_id' => 26, 'hombro' => null, 'pecho' => null, 'cintura' => null, 'largo'=> null],
            ['prenda_id' => 27, 'hombro' => null, 'pecho' => null, 'cintura' => null, 'largo'=> null],        
        ]);
    }
}
