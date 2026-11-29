<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progreso_lecciones', function (Blueprint $table) {
            $table->id();

            // Matrícula del estudiante (de ahí salen el usuario y el curso)
            $table->foreignId('matricula_id')->constrained('matriculas')->cascadeOnDelete();

            // Lección que el estudiante marcó como completada
            $table->foreignId('leccion_id')->constrained('lecciones')->cascadeOnDelete();

            $table->boolean('completada')->default(false);
            $table->dateTime('fecha_completada')->nullable();

            // Una lección solo puede tener un registro por matrícula
            $table->unique(['matricula_id', 'leccion_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progreso_lecciones');
    }
};
