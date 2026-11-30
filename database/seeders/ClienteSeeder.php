<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            ['correo' => 'cliente1@gmail.com',  'dni' => '1206197200002', 'rtn' => '12061972000002', 'telefono' => '99999877'],
            ['correo' => 'cliente2@gmail.com',  'dni' => '1206197400003', 'rtn' => '12061974000003', 'telefono' => '99999876'],
            ['correo' => 'cliente3@gmail.com',  'dni' => '1206197100004', 'rtn' => '12061971000004', 'telefono' => '99999874'],
            ['correo' => 'cliente4@gmail.com',  'dni' => '1206197800005', 'rtn' => '12061978000005', 'telefono' => '99999875'],
            ['correo' => 'cliente5@gmail.com',  'dni' => '1206197200006', 'rtn' => '12061972000006', 'telefono' => '99999878'],
            ['correo' => 'cliente6@gmail.com',  'dni' => '1206199800010', 'rtn' => '12061998000010', 'telefono' => '88858885'],
            ['correo' => 'cliente7@gmail.com',  'dni' => '1206199900011', 'rtn' => '12061999000011', 'telefono' => '88886565'],
            ['correo' => 'cliente8@gmail.com',  'dni' => '1206199600012', 'rtn' => '12061996000012', 'telefono' => '89208890'],
            ['correo' => 'cliente9@gmail.com',  'dni' => '1206199500014', 'rtn' => '12061995000014', 'telefono' => '89891010'],
            ['correo' => 'cliente10@gmail.com', 'dni' => '1206199000013', 'rtn' => '12061990000013', 'telefono' => '87676543'],
            ['correo' => 'cliente11@gmail.com', 'dni' => '0801200000100', 'rtn' => '08012000000100', 'telefono' => '97975665'],
            ['correo' => 'cliente12@gmail.com', 'dni' => '0801200100101', 'rtn' => '08012001000101', 'telefono' => '98765432'],
            ['correo' => 'cliente13@gmail.com', 'dni' => '0801200300102', 'rtn' => '08012003000102', 'telefono' => '97654321'],
            ['correo' => 'cliente14@gmail.com', 'dni' => '0801200000110', 'rtn' => '08012000000110', 'telefono' => '99879978'],
            ['correo' => 'cliente15@gmail.com', 'dni' => '0801200400113', 'rtn' => '08012004000113', 'telefono' => '98765431'],
            ['correo' => 'cliente16@gmail.com', 'dni' => '0801199901000', 'rtn' => '08011999001000', 'telefono' => '84567654'],
            ['correo' => 'cliente17@gmail.com', 'dni' => '0801200501001', 'rtn' => '08012005001001', 'telefono' => '89812345'],
            ['correo' => 'cliente18@gmail.com', 'dni' => '0801200201010', 'rtn' => '08012002001010', 'telefono' => '89891010'],
            ['correo' => 'cliente19@gmail.com', 'dni' => '0801199801015', 'rtn' => '08011998001015', 'telefono' => '84356789'],
            ['correo' => 'cliente20@gmail.com', 'dni' => '0801199901025', 'rtn' => '08011999001025', 'telefono' => '84567654'],
        ];

        $usuariosPorCorreo = Usuario::whereIn('correo', array_column($clientes, 'correo'))
            ->pluck('id', 'correo');

        $filas = [];
        foreach ($clientes as $item) {
            $usuarioId = $usuariosPorCorreo[$item['correo']] ?? null;

            if (!$usuarioId) {
                throw new \RuntimeException("No se encontró el usuario con correo {$item['correo']}");
            }

            $filas[] = [
                'usuario_id' => $usuarioId,
                'dni'        => $item['dni'],
                'rtn'        => $item['rtn'],
                'telefono'   => $item['telefono'],
            ];
        }

        Cliente::insert($filas);
    }
}