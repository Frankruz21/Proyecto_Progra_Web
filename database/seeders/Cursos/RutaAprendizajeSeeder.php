<?php

namespace Database\Seeders\Cursos;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RutaAprendizajeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rutas_aprendizaje')->insert(
            [
                [
                    'id' => 1,
                    'nombre' => 'Fundamentos de programación',
                    'descripcion' => 'Ruta para comprender lógica, algoritmos y estructuras básicas.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 2,
                    'nombre' => 'Desarrollo web con PHP',
                    'descripcion' => 'Ruta para crear aplicaciones web usando PHP.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 3,
                    'nombre' => 'Desarrollo con Laravel',
                    'descripcion' => 'Ruta práctica para construir aplicaciones con Laravel.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 4,
                    'nombre' => 'Administración de bases de datos',
                    'descripcion' => 'Ruta para modelar, consultar y administrar bases de datos.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 5,
                    'nombre' => 'Análisis de datos',
                    'descripcion' => 'Ruta de introducción al análisis y visualización.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 6,
                    'nombre' => 'Inteligencia artificial aplicada',
                    'descripcion' => 'Ruta de fundamentos y aplicaciones de inteligencia artificial.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 7,
                    'nombre' => 'Seguridad informática',
                    'descripcion' => 'Ruta de conceptos y prácticas de ciberseguridad.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 8,
                    'nombre' => 'Redes y conectividad',
                    'descripcion' => 'Ruta para comprender redes y servicios.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 9,
                    'nombre' => 'Diseño de interfaces',
                    'descripcion' => 'Ruta para diseñar interfaces centradas en usuarios.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 10,
                    'nombre' => 'Gestión ágil de proyectos',
                    'descripcion' => 'Ruta de planificación y metodologías ágiles.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 11,
                    'nombre' => 'Desarrollo móvil',
                    'descripcion' => 'Ruta para desarrollar aplicaciones móviles.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 12,
                    'nombre' => 'Computación en la nube',
                    'descripcion' => 'Ruta de fundamentos cloud.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 13,
                    'nombre' => 'Automatización DevOps',
                    'descripcion' => 'Ruta de integración y despliegue continuo.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 14,
                    'nombre' => 'Calidad de software',
                    'descripcion' => 'Ruta de pruebas y aseguramiento de calidad.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 15,
                    'nombre' => 'Programación orientada a objetos',
                    'descripcion' => 'Ruta de diseño de software orientado a objetos.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 16,
                    'nombre' => 'SQL práctico',
                    'descripcion' => 'Ruta para consultar y administrar datos con SQL.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 17,
                    'nombre' => 'Diseño gráfico digital',
                    'descripcion' => 'Ruta de comunicación visual.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 18,
                    'nombre' => 'Marketing en línea',
                    'descripcion' => 'Ruta de estrategias de marketing digital.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 19,
                    'nombre' => 'Finanzas para emprendedores',
                    'descripcion' => 'Ruta de administración financiera.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 20,
                    'nombre' => 'Desarrollo de videojuegos',
                    'descripcion' => 'Ruta de fundamentos para crear videojuegos.',
                    'imagen' => null,
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
            ]
        );
    }
}