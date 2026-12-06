<?php

namespace Database\Seeders\Facturacion;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CaiRangoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cai_rangos')->insert(
            [
                [
                    'id' => 1,
                    'cai' => 'CAI-DEMO-UNILEARNING-NO-VALIDO-2026',
                    'establecimiento' => '000',
                    'punto_emision' => '001',
                    'tipo_documento' => '01',
                    'rango_inicial' => '00000001',
                    'rango_final' => '00000020',
                    'correlativo_actual' => '00000020',
                    'fecha_limite_emision' => '2026-12-31',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
            ]
        );
    }
}
