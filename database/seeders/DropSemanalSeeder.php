<?php

namespace Database\Seeders;

use App\Models\DropSemanal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DropSemanalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DropSemanal::insert([

        ['nombre' => 'Drop Diciembre Semana 1', 'fecha_lanzamiento' => '2026-12-01'],
        ['nombre' => 'Drop Diciembre Semana 2', 'fecha_lanzamiento' => '2026-12-08'],
        ['nombre' => 'Drop Diciembre Semana 3', 'fecha_lanzamiento' => '2026-12-15'],
        ['nombre' => 'Drop Diciembre Semana 4', 'fecha_lanzamiento' => '2026-12-22'],
        ['nombre' => 'Drop Diciembre Semana 5', 'fecha_lanzamiento' => '2026-12-29'],
        ]);
    }
}
