<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\SolicitudProfesor;
use App\Models\Profesor;
use App\Models\AsignacionProfesor;
use App\Models\Materia;
use App\Models\CursoMateria;

class InscripcionProfesorController extends Controller
{
    /**
     * Mostrar los códigos QR de inscripción de profesores.
     */
    public function qrMateria(Request $request, Materia $materia)
    {
        $anio = date('Y');

        $cursoMaterias = CursoMateria::with('curso.nivel', 'materia')
            ->where('materia_id', $materia->id)
            ->get();

        return view()->file(
            resource_path('views/academica/materias/codigo.profesores.blade.php'),
            compact('materia', 'anio', 'cursoMaterias')
        );
    }

    /**
     * Consultar el estado de una solicitud.
     */
    public function verEstado($token)
    {
        $solicitud = SolicitudProfesor::with([
            'cursoMateria.materia',
            'cursoMateria.curso.nivel'
        ])
        ->where('token', $token)
        ->firstOrFail();

        return view()->file(
            resource_path('views/solicitudes/estado.profesor.blade.php'),
            compact('solicitud')
        );
    }

    /**
     * Mostrar el formulario público de inscripción.
     */
    public function form(CursoMateria $cursoMateria, $anio)
    {
        $cursoMateria->load('materia', 'curso.nivel');

        return view()->file(
            resource_path('views/inscripciones/formulario.profesores.blade.php'),
            compact('cursoMateria', 'anio')
        );
    }

    /**
     * Guardar la solicitud de inscripción.
     */
    public function store(Request $request, CursoMateria $cursoMateria, $anio)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'dni' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $duplicada = DB::table('solicitudes_profesores')
            ->where('dni', $request->dni)
            ->where('curso_materia_id', $cursoMateria->id)
            ->where('anio', $anio)
            ->exists();

        if ($duplicada) {
            return back()
                ->withInput()
                ->with('error', 'Ya existe una solicitud de inscripción para este DNI, materia, curso y año escolar.');
        }

        $token = Str::random(40);

        DB::table('solicitudes_profesores')->insert([
            'curso_materia_id' => $cursoMateria->id,
            'anio' => $anio,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'dni' => $request->dni,
            'email' => $request->email,
            'estado' => 'pendiente',
            'token' => $token,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('academica.profesores.inscripcion.form', [
                $cursoMateria->id,
                $anio
            ])
            ->with('success', 'Tu solicitud de inscripción fue enviada correctamente.')
            ->with('token', $token);
    }

    /**
     * Aprobar solicitud y registrar la asignación.
     */
    public function aprobar($id)
    {
        $resultado = DB::transaction(function () use ($id) {

            $solicitud = SolicitudProfesor::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->estado != 'pendiente') {
                return 'procesada';
            }

            // Buscar profesor existente por DNI.
            $profesor = Profesor::where('dni', $solicitud->dni)
                ->first();

            // Comprobar que el email no pertenezca a otro DNI.
            if ($solicitud->email) {

                $emailExiste = Profesor::where('email', $solicitud->email)
                    ->where('dni', '!=', $solicitud->dni)
                    ->exists();

                if ($emailExiste) {
                    return 'email_existente';
                }
            }

            // Crear profesor si todavía no existe.
            if (!$profesor) {

                $profesor = Profesor::create([
                    'nombre' => $solicitud->nombre,
                    'apellido' => $solicitud->apellido,
                    'dni' => $solicitud->dni,
                    'email' => $solicitud->email,
                    'activo' => true
                ]);

            } else {

                // Reutilizar y reactivar profesor existente.
                $profesor->activo = true;

                if (!$profesor->email && $solicitud->email) {
                    $profesor->email = $solicitud->email;
                }

                $profesor->save();
            }

            // Crear asignación sin duplicar registros.
            AsignacionProfesor::firstOrCreate([
                'profesor_id' => $profesor->id,
                'curso_materia_id' => $solicitud->curso_materia_id,
                'anio' => $solicitud->anio
            ]);

            // Marcar solicitud como aprobada.
            $solicitud->estado = 'aprobado';
            $solicitud->save();

            return 'ok';
        });

        if ($resultado == 'email_existente') {
            return back()->with(
                'error',
                'El correo electrónico ya pertenece a otro profesor. Revisá los datos antes de aprobar.'
            );
        }

        if ($resultado == 'procesada') {
            return back()->with(
                'error',
                'Esta solicitud ya fue procesada anteriormente.'
            );
        }

        return back()->with(
            'success',
            'Solicitud aprobada. El profesor fue registrado y asignado correctamente.'
        );
    }

    /**
     * Rechazar solicitud.
     */
    public function rechazar(Request $request, $id)
    {
        $request->validate([
            'motivo_rechazo' => 'nullable|string|max:1000'
        ]);

        $solicitud = SolicitudProfesor::findOrFail($id);

        if ($solicitud->estado != 'pendiente') {
            return back()->with(
                'error',
                'Esta solicitud ya fue procesada anteriormente.'
            );
        }

        $solicitud->estado = 'rechazado';
        $solicitud->motivo_rechazo = $request->motivo_rechazo;
        $solicitud->save();

        return back()->with(
            'success',
            'La solicitud del profesor fue rechazada correctamente.'
        );
    }
}
