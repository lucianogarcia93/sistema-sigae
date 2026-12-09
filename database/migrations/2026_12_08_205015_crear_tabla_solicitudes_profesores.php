<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CrearTablaSolicitudesProfesores extends Migration
{
    public function up()
    {
        Schema::create('solicitudes_profesores', function (Blueprint $table) {

            $table->id();

            // Materia y curso al que desea inscribirse
            $table->foreignId('curso_materia_id')
                  ->constrained('curso_materia')
                  ->cascadeOnDelete();

            // Año escolar
            $table->year('anio');

            // Datos personales del profesor
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('dni', 20);
            $table->string('email')->nullable();

            // Estado de la solicitud
            $table->enum('estado', [
                'pendiente',
                'aprobado',
                'rechazado'
            ])->default('pendiente');

            // Identificador para consultar el estado
            $table->string('token')->unique();

            // Motivo opcional de rechazo
            $table->text('motivo_rechazo')->nullable();

            // Evitar solicitudes duplicadas para la misma materia, curso y año
            $table->unique(
                ['dni', 'curso_materia_id', 'anio'],
                'solicitud_profesor_dni_curso_anio_unique'
            );

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('solicitudes_profesores');
    }
}
