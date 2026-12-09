<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignacionProfesor extends Model
{
    use HasFactory;

    protected $table = 'asignaciones_profesores';

    protected $fillable = [
        'profesor_id',
        'curso_materia_id',
        'anio',
    ];

    public function profesor()
    {
        return $this->belongsTo(Profesor::class);
    }

    public function cursoMateria()
    {
        return $this->belongsTo(CursoMateria::class, 'curso_materia_id');
    }
}