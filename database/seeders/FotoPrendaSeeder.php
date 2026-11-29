<?php

namespace Database\Seeders;

use App\Models\FotoPrenda;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FotoPrendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FotoPrenda::insert([

        //agregamos la ruta de las fotos de las prendas
        ['prenda_id' => 1, 'ruta' => 'public/img/blusa/azul.jpg','orden' => 1],
        ['prenda_id' => 2, 'ruta' => 'public/img/blusa/blanco.jpg','orden' => 1],
        ['prenda_id' => 3, 'ruta' => 'public/img/blusa/naranja.jpg','orden' => 1],
        ['prenda_id' => 4, 'ruta' => 'public/img/camisa/blanco.jpg','orden' => 1],
        ['prenda_id' => 5, 'ruta' => 'public/img/camisa/formal.jpg','orden' => 1],
        ['prenda_id' => 6, 'ruta' => 'public/img/camisa/formal2.jpg','orden' => 1],
        ['prenda_id' => 7, 'ruta' => 'public/img/cartera/blanco.jpg','orden' => 1],
        ['prenda_id' => 8, 'ruta' => 'public/img/cartera/negro.jpg','orden' => 1],
        ['prenda_id' => 9, 'ruta' => 'public/img/cartera/verde.jpg','orden' => 1],
        ['prenda_id' => 10, 'ruta' =>'public/img/falda/azul.jpg','orden' => 1],
        ['prenda_id' => 11, 'ruta' => 'public/img/falda/beige.jpg','orden' => 1],
        ['prenda_id' => 12, 'ruta' => 'public/img/falda/negro.jpg','orden' => 1],
        ['prenda_id' => 13, 'ruta' => 'public/img/mono/gris.jpg','orden' => 1],
        ['prenda_id' => 14, 'ruta' => 'public/img/mono/lila.jpg','orden' => 1],
        ['prenda_id' => 15, 'ruta' => 'public/img/mono/negro.jpg','orden' => 1],
        ['prenda_id' => 16, 'ruta' => 'public/img/pantalon/cuero.jpg','orden' => 1],
        ['prenda_id' => 17, 'ruta' => 'public/img/pantalon/jean.jpg','orden' => 1],
        ['prenda_id' => 18, 'ruta' => 'public/img/pantalon/tela.jpg','orden' => 1],
        ['prenda_id' => 19, 'ruta' => 'public/img/sueter/azul.jpg','orden' => 1],
        ['prenda_id' => 20, 'ruta' => 'public/img/sueter/blanco.jpg','orden' => 1],
        ['prenda_id' => 21, 'ruta' => 'public/img/sueter/negro.jpg','orden' => 1],
        ['prenda_id' => 22, 'ruta' => 'public/img/vestido/conmangas.jpg','orden' => 1],
        ['prenda_id' => 23, 'ruta' => 'public/img/vestido/negro.jpg','orden' => 1],
        ['prenda_id' => 24, 'ruta' => 'public/img/vestido/salmon.jpg','orden' => 1],
        ['prenda_id' => 25, 'ruta' => 'public/img/zapato/sandalia.jpg','orden' => 1],
        ['prenda_id' => 26, 'ruta' => 'public/img/zapato/tacon.jpg','orden' => 1],
        ['prenda_id' => 27, 'ruta' => 'public/img/zapato/tacongrueso.jpg','orden' => 1],

        ]);
    }
}
