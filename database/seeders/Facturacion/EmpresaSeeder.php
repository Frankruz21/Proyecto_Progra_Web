<?php

namespace Database\Seeders\Facturacion;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmpresaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('empresa')->insert(
            [
                [
                    'id' => 1,
                    'razon_social' => 'UniLearning Honduras - Empresa de demostración',
                    'rtn' => '08011999000000',
                    'direccion' => 'Tegucigalpa, Francisco Morazán, Honduras',
                    'telefono' => '+504 2200-0000',
                    'correo' => 'facturacion@unilearning.lat',
                    'logo' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
            ]
        );
    }
}
