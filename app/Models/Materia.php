<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;

    protected $table = 'materias';

    protected $fillable = [
        'nombre',
        'activo'
    ];

    // Relación con las asignaciones de profesores
    public function asignaciones()
    {
        return $this->hasManyThrough(
            AsignacionProfesor::class,
            CursoMateria::class,
            'materia_id',
            'curso_materia_id',
            'id',
            'id'
        );
    }
}
