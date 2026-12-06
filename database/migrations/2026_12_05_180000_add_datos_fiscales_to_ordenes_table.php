<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes', function (Blueprint $table) {
            $table->string('fiscal_nombre', 255)->nullable()->after('fecha');
            $table->string('fiscal_rtn', 14)->nullable()->after('fiscal_nombre');
            $table->string('fiscal_direccion', 255)->nullable()->after('fiscal_rtn');
            $table->string('fiscal_correo', 255)->nullable()->after('fiscal_direccion');
            $table->string('fiscal_telefono', 20)->nullable()->after('fiscal_correo');
        });
    }

    public function down(): void
    {
        Schema::table('ordenes', function (Blueprint $table) {
            $table->dropColumn([
                'fiscal_nombre',
                'fiscal_rtn',
                'fiscal_direccion',
                'fiscal_correo',
                'fiscal_telefono',
            ]);
        });
    }
};
