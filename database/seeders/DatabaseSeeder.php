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

            // 1. Roles y catálogos
            RolSeeder::class,
            GrupoTallaSeeder::class,
            EstadoPrendaSeeder::class,
            MarcaSeeder::class,
            CondicionSeeder::class,

            // 2. Proveedores, drops y fardos
            ProveedorSeeder::class,
            DropSemanalSeeder::class,
            FardoSeeder::class,

            // 3. Catálogos de prendas
            TallaSeeder::class,
            TipoPrendaSeeder::class,

            // 4. Prendas y sus datos relacionados
            PrendaSeeder::class,
            CostoPrendaSeeder::class,
            FotoPrendaSeeder::class,
            MedidaPrendaSeeder::class,

            // 5. Usuarios y clientes
            UsuarioSeeder::class,
            ClienteSeeder::class,
            MedidaClienteSeeder::class,

            // 6. Facturación y órdenes
            CaiSeeder::class,
            OrdenSeeder::class,
            FacturaSeeder::class,

        ]);
    }
}
