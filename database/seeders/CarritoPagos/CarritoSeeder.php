<?php

namespace Database\Seeders\CarritoPagos;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarritoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('carritos')->insert(
            [
                [
                    'id' => 1,
                    'estado' => 'Ordenado',
                    'user_id' => 2,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 2,
                    'estado' => 'Ordenado',
                    'user_id' => 10,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 3,
                    'estado' => 'Ordenado',
                    'user_id' => 11,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 4,
                    'estado' => 'Ordenado',
                    'user_id' => 12,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 5,
                    'estado' => 'Ordenado',
                    'user_id' => 13,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 6,
                    'estado' => 'Ordenado',
                    'user_id' => 14,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 7,
                    'estado' => 'Ordenado',
                    'user_id' => 15,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 8,
                    'estado' => 'Ordenado',
                    'user_id' => 16,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 9,
                    'estado' => 'Ordenado',
                    'user_id' => 17,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 10,
                    'estado' => 'Ordenado',
                    'user_id' => 18,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 11,
                    'estado' => 'Ordenado',
                    'user_id' => 19,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 12,
                    'estado' => 'Ordenado',
                    'user_id' => 22,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 13,
                    'estado' => 'Ordenado',
                    'user_id' => 6,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 14,
                    'estado' => 'Ordenado',
                    'user_id' => 7,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 15,
                    'estado' => 'Ordenado',
                    'user_id' => 8,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 16,
                    'estado' => 'Ordenado',
                    'user_id' => 9,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 17,
                    'estado' => 'Ordenado',
                    'user_id' => 21,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 18,
                    'estado' => 'Ordenado',
                    'user_id' => 23,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 19,
                    'estado' => 'Ordenado',
                    'user_id' => 24,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 20,
                    'estado' => 'Ordenado',
                    'user_id' => 25,
                    'cupon_id' => null,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
            ]
        );
    }
}
