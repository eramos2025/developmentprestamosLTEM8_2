<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Nota: La tabla pagos YA tiene usuario_registro_id y usuario_modifico_id
// en su migración original y en el modelo/controller.
// Solo agregamos sede_id aquí (no renombramos los campos existentes).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pagos', function (Blueprint $table) {

            $table->unsignedBigInteger('sede_id')
                  ->nullable()
                  ->after('prestamo_id')
                  ->comment('Sede donde se registró el pago (se hereda del préstamo)');

            $table->foreign('sede_id')
                  ->references('id')->on('sedes')
                  ->onUpdate('cascade')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropForeign(['sede_id']);
            $table->dropColumn('sede_id');
        });
    }
};
