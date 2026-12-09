<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudProfesor extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_profesores';

    protected $fillable = [
        'curso_materia_id',
        'anio',
        'nombre',
        'apellido',
        'dni',
        'email',
        'estado',
        'token',
        'motivo_rechazo',
    ];

    /**
     * Relación con el curso y la materia.
     */
    public function cursoMateria()
    {
        return $this->belongsTo(CursoMateria::class, 'curso_materia_id');
    }
}
