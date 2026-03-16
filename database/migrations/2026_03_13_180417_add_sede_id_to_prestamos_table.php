<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Nota: Prestamo ya tiene usuario_registro_id en su fillable y en el controller.
// Solo agregamos sede_id y los campos estándar created_by_id / updated_by_id.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {

            $table->unsignedBigInteger('sede_id')
                  ->nullable()
                  ->after('id');

            // created_by_id = alias estándar del usuario que creó
            // (el modelo ya tiene usuario_registro_id para el flujo de aprobaciones,
            //  pero created_by_id lo maneja el Trait RegistraUsuario automáticamente)
            $table->unsignedBigInteger('created_by_id')
                  ->nullable()
                  ->after('updated_at');

            $table->unsignedBigInteger('updated_by_id')
                  ->nullable()
                  ->after('created_by_id');

            $table->foreign('sede_id')
                  ->references('id')->on('sedes')
                  ->onUpdate('cascade')->onDelete('set null');

            $table->foreign('created_by_id')
                  ->references('id')->on('users')
                  ->onUpdate('cascade')->onDelete('set null');

            $table->foreign('updated_by_id')
                  ->references('id')->on('users')
                  ->onUpdate('cascade')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            $table->dropForeign(['sede_id']);
            $table->dropForeign(['created_by_id']);
            $table->dropForeign(['updated_by_id']);
            $table->dropColumn(['sede_id', 'created_by_id', 'updated_by_id']);
        });
    }
};
