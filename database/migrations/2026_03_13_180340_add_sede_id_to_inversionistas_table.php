<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inversionistas', function (Blueprint $table) {

            $table->unsignedBigInteger('sede_id')
                  ->nullable()
                  ->after('id');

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
        Schema::table('inversionistas', function (Blueprint $table) {
            $table->dropForeign(['sede_id']);
            $table->dropForeign(['created_by_id']);
            $table->dropForeign(['updated_by_id']);
            $table->dropColumn(['sede_id', 'created_by_id', 'updated_by_id']);
        });
    }
};
