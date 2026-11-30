<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            GrupoTallaSeeder::class,
            EstadoPrendaSeeder::class,
            MarcaSeeder::class,
            CondicionSeeder::class,
            ProveedorSeeder::class,
            DropSemanalSeeder::class,
            FardoSeeder::class,
            TallaSeeder::class,
            TipoPrendaSeeder::class,
            PrendaSeeder::class,
            UsuarioSeeder::class,
        ]);
    }
}
