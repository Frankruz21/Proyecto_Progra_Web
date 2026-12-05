<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('lecciones', 'es_final')) {
            Schema::table('lecciones', function (Blueprint $table) {
                $table->boolean('es_final')->default(false)->after('es_preview');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('lecciones', 'es_final')) {
            Schema::table('lecciones', function (Blueprint $table) {
                $table->dropColumn('es_final');
            });
        }
    }
};