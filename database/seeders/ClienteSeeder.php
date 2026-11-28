<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cliente::insert([
            //crecion de los 20 clientes
            [
                'usuario_id' => 6,
                'dni' => '1206197200002', 
                'rtn' => '12061972000002', 
                'telefono' => '99999877',
                
            ],

             [
                'usuario_id' => 7,
                'dni' => '1206197400003',
                'rtn' => '12061974000003', 
                'telefono' => '99999876',
                
            ],

             [
                'usuario_id' => 8,
                'dni' => '1206197100004',
                'rtn' => '12061971000004', 
                'telefono' => '99999874',
                
            ],

             [
                'usuario_id' => 9,
                'dni' => '1206197800005', 
                'rtn' => '12061978000005', 
                'telefono' => '99999875',
                
            ],

             [
                'usuario_id' => 10,
                'dni' => '1206197200006', 
                'rtn' => '12061972000006', 
                'telefono' => '99999878',
                
            ],

             [
                'usuario_id' => 11,
                'dni' => '1206199800010', 
                'rtn' => '12061998000010', 
                'telefono' => '88858885',
                
            ],

             [
                'usuario_id' => 12,
                'dni' => '1206199900011', 
                'rtn' => '12061999000011', 
                'telefono' => '88886565',
                
            ],

             [
                'usuario_id' => 13,
                'dni' => '1206199600012', 
                'rtn' => '12061996000012', 
                'telefono' => '89208890',
                
            ],

             [
                'usuario_id' => 14,
                'dni' => '1206199500014', 
                'rtn' => '12061995000014', 
                'telefono' => '89891010',
                
            ],

             [
                'usuario_id' => 15,
                'dni' => '1206199000013', 
                'rtn' => '12061990000013', 
                'telefono' => '87676543',
                
            ],

             [
                'usuario_id' => 16,
                'dni' => '0801200000100', 
                'rtn' => '08012000000100', 
                'telefono' => '97975665',
                
            ],

             [
                'usuario_id' => 17,
                'dni' => '0801200100101', 
                'rtn' => '08012001000101', 
                'telefono' => '98765432',
                
            ],

             [
                'usuario_id' => 18,
                'dni' => '0801200300102', 
                'rtn' => '08012003000102', 
                'telefono' => '97654321',
                
            ],

             [
                'usuario_id' => 19,
                'dni' => '0801200000110', 
                'rtn' => '08012000000110', 
                'telefono' => '99879978',
                
            ],

             [
                'usuario_id' => 20,
                'dni' => '0801200400113', 
                'rtn' => '08012004000113', 
                'telefono' => '98765431',
                
            ],

             [
                'usuario_id' => 21,
                'dni' => '0801199901000', 
                'rtn' => '08011999001000', 
                'telefono' => '84567654',
                
            ],

             [
                'usuario_id' => 22,
                'dni' => '0801200501001', 
                'rtn' => '08012005001001', 
                'telefono' => '89812345',
                
            ],

             [
                'usuario_id' => 23,
                'dni' => '0801200201010', 
                'rtn' => '08012002001010', 
                'telefono' => '89891010',
                
            ],

             [
                'usuario_id' => 24,
                'dni' => '0801199801015', 
                'rtn' => '08011998001015', 
                'telefono' => '84356789',
                
            ],

             [
                'usuario_id' => 25,
                'dni' => '0801199901025', 
                'rtn' => '08011999001025', 
                'telefono' => '84567654',
                
            ],
           
        ]);
    }
}
