<?php

namespace Database\Seeders\Catalogo;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NivelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('niveles')->insert(
            [
                [
                    'id' => 1,
                    'nombre' => 'Principiante',
                    'orden' => 1,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 2,
                    'nombre' => 'Básico',
                    'orden' => 2,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 3,
                    'nombre' => 'Intermedio',
                    'orden' => 3,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 4,
                    'nombre' => 'Avanzado',
                    'orden' => 4,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
            ]
        );
    }
}