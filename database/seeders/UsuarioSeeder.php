<?php

namespace Database\Seeders;

use App\Models\Usuario;  
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Usuario::insert([

            //creción de administradores (2)
            [
                'rol_id' => 1, 
                'nombre' => 'Admin Principal', 
                'correo' => 'admin1@gmail.com',
                'password' => Hash::make('admin123'),
                'activo' => true,
            ],

            [
                'rol_id' => 1, 
                'nombre' => 'Admin Secundario',
                'correo' => 'admin2@gmail.com',
                'password' => Hash::make('admin123'),
                'activo' => true,
            ],

            //creación de empleados (3)
            [
                'rol_id' => 3,
                'nombre' => 'Alejandro', 
                'correo' => 'empleado1@gmail.com',
                'password' => Hash::make('empleado123'),
                'activo' => true,
            ],

            [
                'rol_id' => 3,
                'nombre' => 'Carlos', 
                'correo' => 'empleado2@gmail.com',
                'password' => Hash::make('empleado123'),
                'activo' => true,
            ],

            [
                'rol_id' => 3,
                'nombre' => 'Samuel', 
                'correo' => 'empleado3@gmail.com',
                'password' => Hash::make('empleado123'),
                'activo' => true,
            ],

            //creación de clientes (20)
            [
                'rol_id' => 2,
                'nombre' => 'Maria Garcia', 
                'correo' => 'cliente1@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Santiago Hernandez', 
                'correo' => 'cliente2@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Juan Rivera', 
                'correo' => 'cliente3@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Andrea Meza', 
                'correo' => 'cliente4@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Milagro Hernandez', 
                'correo' => 'cliente5@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Isaac Garcia', 
                'correo' => 'cliente6@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Luis Hernandez', 
                'correo' => 'cliente7@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Karla Figueroa', 
                'correo' => 'cliente8@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Dylan Martinez', 
                'correo' => 'cliente9@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Angel Figueroa', 
                'correo' => 'cliente10@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Dorian Garcia', 
                'correo' => 'cliente11@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Gloria Hernandez', 
                'correo' => 'cliente12@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Lidia Martinez', 
                'correo' => 'cliente13@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Jennifer Garcia', 
                'correo' => 'cliente14@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Jafet Olivera', 
                'correo' => 'cliente15@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Francisco Garcia', 
                'correo' => 'cliente16@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Reina Gomez', 
                'correo' => 'cliente17@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Mirian Mendoza', 
                'correo' => 'cliente18@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Martha Garcia', 
                'correo' => 'cliente19@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

            [
                'rol_id' => 2,
                'nombre' => 'Alexis Sanchez', 
                'correo' => 'cliente20@gmail.com',
                'password' => Hash::make('cliente123'),
                'activo' => true,
            ],

        ]);
    }
}
