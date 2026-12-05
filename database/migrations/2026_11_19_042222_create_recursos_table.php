<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
       /*  Schema::create('recursos', function (Blueprint $table){
            $table->enum('formato', ['pdf', 'documento', 'video', 'enlace', 'ejercicio']);
            $table->text('descripcion');
            $table->string('url');
            $table->unsignedSmallInteger('duracion_min');
            $table->string('nombre_original');
            $table->string('nombre_almacenado');
            $table->string('extension', 20);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('tamano_bytes');
            $table->string('ruta');
        }); */

        Schema::create('recursos', function (Blueprint $table) {
            $table->enum('formato', ['pdf', 'documento', 'video', 'enlace', 'ejercicio'])
                ->default('documento');
            $table->text('descripcion')->nullable();
            $table->string('url')->nullable();
            $table->unsignedSmallInteger('duracion_min')->nullable();
            $table->string('nombre_original')->nullable()->change();
            $table->string('nombre_almacenado')->nullable()->change();
            $table->string('extension', 20)->nullable()->change();
            $table->string('mime_type', 100)->nullable()->change();
            $table->unsignedBigInteger('tamano_bytes')->nullable()->change();
            $table->string('ruta')->nullable()->change();
        });

        //DB::table('recursos')->where('extension', 'pdf')->update(['formato' => 'pdf']);
    }

    public function down(): void
    {
        Schema::table('recursos', function (Blueprint $table) {
            $table->dropColumn(['formato', 'descripcion', 'url', 'duracion_min']);
        });
    }
};