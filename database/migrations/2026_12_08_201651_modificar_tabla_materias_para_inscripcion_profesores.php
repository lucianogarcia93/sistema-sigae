<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModificarTablaMateriasParaInscripcionProfesores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->dropForeign(['profesor_id']);
            $table->dropUnique(['codigo']);
            $table->dropColumn(['codigo', 'profesor_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->string('codigo')->nullable()->unique();

            $table->foreignId('profesor_id')
                  ->nullable()
                  ->constrained('profesores')
                  ->restrictOnDelete();
        });
    }
}
