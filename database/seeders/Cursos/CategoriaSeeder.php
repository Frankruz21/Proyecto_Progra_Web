<?php

namespace Database\Seeders\Cursos;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categorias')->insert(
            [
                [
                    'id' => 1,
                    'nombre' => 'Programación',
                    'slug' => 'programacion',
                    'descripcion' => 'Cursos de programación y desarrollo de software',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 2,
                    'nombre' => 'Bases de datos',
                    'slug' => 'bases-de-datos',
                    'descripcion' => 'Diseño, administración y consulta de datos',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 3,
                    'nombre' => 'Desarrollo web',
                    'slug' => 'desarrollo-web',
                    'descripcion' => 'Tecnologías para crear aplicaciones web',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 4,
                    'nombre' => 'Desarrollo móvil',
                    'slug' => 'desarrollo-movil',
                    'descripcion' => 'Aplicaciones para dispositivos móviles',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 5,
                    'nombre' => 'Ciencia de datos',
                    'slug' => 'ciencia-de-datos',
                    'descripcion' => 'Análisis, procesamiento y visualización de datos',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 6,
                    'nombre' => 'Inteligencia artificial',
                    'slug' => 'inteligencia-artificial',
                    'descripcion' => 'Modelos y soluciones inteligentes',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 7,
                    'nombre' => 'Ciberseguridad',
                    'slug' => 'ciberseguridad',
                    'descripcion' => 'Protección de sistemas y datos',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 8,
                    'nombre' => 'Redes',
                    'slug' => 'redes',
                    'descripcion' => 'Infraestructura y comunicación de redes',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 9,
                    'nombre' => 'Sistemas operativos',
                    'slug' => 'sistemas-operativos',
                    'descripcion' => 'Administración y fundamentos de sistemas',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 10,
                    'nombre' => 'Diseño UX UI',
                    'slug' => 'diseno-ux-ui',
                    'descripcion' => 'Experiencia e interfaces de usuario',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 11,
                    'nombre' => 'Diseño gráfico',
                    'slug' => 'diseno-grafico',
                    'descripcion' => 'Comunicación visual y herramientas gráficas',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 12,
                    'nombre' => 'Ofimática',
                    'slug' => 'ofimatica',
                    'descripcion' => 'Herramientas de productividad',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 13,
                    'nombre' => 'Gestión de proyectos',
                    'slug' => 'gestion-de-proyectos',
                    'descripcion' => 'Planificación y dirección de proyectos',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 14,
                    'nombre' => 'Marketing digital',
                    'slug' => 'marketing-digital',
                    'descripcion' => 'Estrategias de marketing en línea',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 15,
                    'nombre' => 'Finanzas',
                    'slug' => 'finanzas',
                    'descripcion' => 'Fundamentos financieros',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 16,
                    'nombre' => 'Emprendimiento',
                    'slug' => 'emprendimiento',
                    'descripcion' => 'Creación y gestión de negocios',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 17,
                    'nombre' => 'Computación en la nube',
                    'slug' => 'computacion-en-la-nube',
                    'descripcion' => 'Servicios e infraestructura cloud',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 18,
                    'nombre' => 'DevOps',
                    'slug' => 'devops',
                    'descripcion' => 'Integración y despliegue continuo',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 19,
                    'nombre' => 'Pruebas de software',
                    'slug' => 'pruebas-de-software',
                    'descripcion' => 'Calidad y pruebas de aplicaciones',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
                [
                    'id' => 20,
                    'nombre' => 'Videojuegos',
                    'slug' => 'videojuegos',
                    'descripcion' => 'Diseño y desarrollo de videojuegos',
                    'activo' => true,
                    'created_at' => '2026-12-01 09:00:00',
                    'updated_at' => '2026-12-01 09:00:00',
                ],
            ]
        );
    }
}