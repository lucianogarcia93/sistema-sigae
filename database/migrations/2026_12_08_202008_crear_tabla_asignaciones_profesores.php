<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CrearTablaAsignacionesProfesores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asignaciones_profesores', function (Blueprint $table) {

            $table->id();

            $table->foreignId('profesor_id')
                  ->constrained('profesores')
                  ->cascadeOnDelete();

            $table->foreignId('curso_materia_id')
                  ->constrained('curso_materia')
                  ->cascadeOnDelete();

            $table->year('anio');

            $table->timestamps();

            $table->unique(
                ['profesor_id', 'curso_materia_id', 'anio'],
                'asignacion_profesor_curso_materia_anio_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('asignaciones_profesores');
    }
}
