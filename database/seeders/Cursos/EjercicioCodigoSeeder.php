<?php

namespace Database\Seeders\Cursos;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EjercicioCodigoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ejercicios_codigo')->insert(
            [
                [
                    'id' => 1,
                    'leccion_id' => 2,
                    'enunciado' => 'Realiza una solución básica relacionada con introducción a la programación.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 2,
                    'leccion_id' => 4,
                    'enunciado' => 'Realiza una solución básica relacionada con fundamentos de bases de datos.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 3,
                    'leccion_id' => 6,
                    'enunciado' => 'Realiza una solución básica relacionada con html y css desde cero.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 4,
                    'leccion_id' => 8,
                    'enunciado' => 'Realiza una solución básica relacionada con programación móvil básica.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 5,
                    'leccion_id' => 10,
                    'enunciado' => 'Realiza una solución básica relacionada con introducción a ciencia de datos.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 6,
                    'leccion_id' => 12,
                    'enunciado' => 'Realiza una solución básica relacionada con fundamentos de inteligencia artificial.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 7,
                    'leccion_id' => 14,
                    'enunciado' => 'Realiza una solución básica relacionada con principios de ciberseguridad.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 8,
                    'leccion_id' => 16,
                    'enunciado' => 'Realiza una solución básica relacionada con redes de computadoras.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 9,
                    'leccion_id' => 18,
                    'enunciado' => 'Realiza una solución básica relacionada con administración de linux.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 10,
                    'leccion_id' => 20,
                    'enunciado' => 'Realiza una solución básica relacionada con diseño ux/ui esencial.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 11,
                    'leccion_id' => 22,
                    'enunciado' => 'Realiza una solución básica relacionada con diseño gráfico digital.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 12,
                    'leccion_id' => 24,
                    'enunciado' => 'Realiza una solución básica relacionada con productividad con herramientas ofimáticas.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 13,
                    'leccion_id' => 26,
                    'enunciado' => 'Realiza una solución básica relacionada con gestión ágil de proyectos.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 14,
                    'leccion_id' => 28,
                    'enunciado' => 'Realiza una solución básica relacionada con marketing digital básico.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 15,
                    'leccion_id' => 30,
                    'enunciado' => 'Realiza una solución básica relacionada con finanzas personales y empresariales.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 16,
                    'leccion_id' => 32,
                    'enunciado' => 'Realiza una solución básica relacionada con emprendimiento desde cero.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 17,
                    'leccion_id' => 34,
                    'enunciado' => 'Realiza una solución básica relacionada con introducción a cloud computing.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 18,
                    'leccion_id' => 36,
                    'enunciado' => 'Realiza una solución básica relacionada con fundamentos de devops.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 19,
                    'leccion_id' => 38,
                    'enunciado' => 'Realiza una solución básica relacionada con pruebas de software con buenas prácticas.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 20,
                    'leccion_id' => 40,
                    'enunciado' => 'Realiza una solución básica relacionada con introducción al desarrollo de videojuegos.',
                    'lenguaje' => 'PHP',
                    'codigo_inicial' => '<?php\n// Escribe tu solución aquí',
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
            ]
        );
    }
}