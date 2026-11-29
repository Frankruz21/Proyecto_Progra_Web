<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recursos', function (Blueprint $table) {
            $table->enum('formato', ['pdf', 'documento', 'video', 'enlace', 'ejercicio'])
                ->default('documento')->after('tipo');
            $table->text('descripcion')->nullable()->after('titulo');
            $table->string('url')->nullable()->after('ruta');
            $table->unsignedSmallInteger('duracion_min')->nullable()->after('url');
            $table->string('nombre_original')->nullable()->change();
            $table->string('nombre_almacenado')->nullable()->change();
            $table->string('extension', 20)->nullable()->change();
            $table->string('mime_type', 100)->nullable()->change();
            $table->unsignedBigInteger('tamano_bytes')->nullable()->change();
            $table->string('ruta')->nullable()->change();
        });

        DB::table('recursos')->where('extension', 'pdf')->update(['formato' => 'pdf']);
    }

    public function down(): void
    {
        Schema::table('recursos', function (Blueprint $table) {
            $table->dropColumn(['formato', 'descripcion', 'url', 'duracion_min']);
        });
    }
};