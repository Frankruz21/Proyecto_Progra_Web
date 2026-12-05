<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facturas', function (Blueprint $table) {
            // El correlativo SAR (000-001-01-00000001) mide 19 caracteres; la columna original era de 16.
            $table->string('correlativo', 19)->change();

            // Una factura anulada nunca se borra: se conserva con su motivo (y su número no se reutiliza).
            $table->text('motivo_anulacion')->nullable()->after('estado');
            $table->dateTime('anulada_at')->nullable()->after('motivo_anulacion');
            $table->foreignId('anulada_por')->nullable()->after('anulada_at')
                ->constrained('users')->nullOnDelete();

            // Una orden se factura una sola vez (varios NULL siguen permitidos).
            $table->unique('orden_id');
            $table->foreign('orden_id')->references('id')->on('ordenes')->restrictOnDelete();

            // Los reportes del SAR filtran por rango de fechas.
            $table->index('fecha_emision');
        });
    }

    public function down(): void
    {
        Schema::table('facturas', function (Blueprint $table) {
            $table->dropIndex(['fecha_emision']);
            $table->dropForeign(['orden_id']);
            $table->dropUnique(['orden_id']);
            $table->dropConstrainedForeignId('anulada_por');
            $table->dropColumn(['motivo_anulacion', 'anulada_at']);
            $table->string('correlativo', 16)->change();
        });
    }
};
