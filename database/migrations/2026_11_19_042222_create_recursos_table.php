<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recursos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('curso_id')
                ->constrained('cursos')
                ->cascadeOnDelete();

            $table->foreignId('leccion_id')
                ->constrained('lecciones')
                ->cascadeOnDelete();

            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('tipo', 50)->default('guia');

            $table->enum('formato', ['pdf', 'documento', 'video', 'enlace', 'ejercicio'])
                ->default('documento');

            $table->string('nombre_original')->nullable();
            $table->string('nombre_almacenado')->nullable();
            $table->string('extension', 20)->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('tamano_bytes')->nullable();
            $table->string('ruta')->nullable();
            $table->string('url')->nullable();
            $table->unsignedSmallInteger('duracion_min')->nullable();

            $table->foreignId('subido_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['curso_id', 'leccion_id']);
        });
    }

    public function down(): void
    {
        Schema::table('recursos', function (Blueprint $table) {
            $table->dropColumn(['formato', 'descripcion', 'url', 'duracion_min']);
        });
    }
};