<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\SolicitudProfesor;
use App\Models\Alumno;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SolicitudController extends Controller
{
    // Mostrar solicitudes de alumnos y profesores
    public function index(Request $request)
    {
        // SOLICITUDES DE ALUMNOS
        $queryAlumnos = Solicitud::with('curso')
            ->where('estado', 'pendiente');

        if ($request->search) {
            $queryAlumnos->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->search . '%')
                    ->orWhere('apellido', 'like', '%' . $request->search . '%')
                    ->orWhere('dni', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $solicitudes = $queryAlumnos
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'pagina_alumnos')
            ->withQueryString();


        // SOLICITUDES DE PROFESORES
        $queryProfesores = SolicitudProfesor::with([
            'cursoMateria.materia',
            'cursoMateria.curso.nivel'
        ])->where('estado', 'pendiente');

        if ($request->search) {
            $queryProfesores->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->search . '%')
                    ->orWhere('apellido', 'like', '%' . $request->search . '%')
                    ->orWhere('dni', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $solicitudesProfesores = $queryProfesores
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'pagina_profesores')
            ->withQueryString();


        return view('academica.solicitudes.index', compact(
            'solicitudes',
            'solicitudesProfesores'
        ));
    }

    // Consultar estado de solicitud de alumno
    public function verEstado($token)
    {
        $solicitud = Solicitud::where('token', $token)->firstOrFail();

        return view('solicitudes.estado', compact('solicitud'));
    }

    // Aprobar solicitud de alumno
    public function aprobar($id)
    {
        $solicitud = Solicitud::findOrFail($id);

        if ($solicitud->estado !== 'pendiente') {
            return back()->with('error', 'La solicitud ya fue procesada.');
        }

        // Crear alumno
        $alumno = Alumno::create([
            'curso_id' => $solicitud->curso_id,
            'nombre' => $solicitud->nombre,
            'apellido' => $solicitud->apellido,
            'dni' => $solicitud->dni,
            'fecha_nacimiento' => $solicitud->fecha_nacimiento,
            'email' => $solicitud->email,
            'anio' => $solicitud->anio,
            'activo' => true,
            'estado' => 'aprobado',
        ]);

        // Generar contraseña aleatoria
        $passwordPlain = Str::random(8);

        // Crear usuario
        $roleAlumno = Role::where('name', 'alumno')->firstOrFail();

        $user = User::create([
            'name' => $alumno->nombre . ' ' . $alumno->apellido,
            'email' => $alumno->email,
            'dni' => $alumno->dni,
            'password' => Hash::make($passwordPlain),
            'role_id' => $roleAlumno->id
        ]);

        $alumno->user_id = $user->id;
        $alumno->save();

        // Guardar contraseña temporal para el alumno
        $solicitud->password_temporal = $passwordPlain;
        $solicitud->estado = 'aprobado';
        $solicitud->save();

        return back()->with(
            'success',
            'Alumno aprobado. El alumno podrá ver su contraseña en el link de estado.'
        );
    }

    // Rechazar solicitud de alumno
    public function rechazar(Request $request, $id)
    {
        $solicitud = Solicitud::findOrFail($id);

        if ($solicitud->estado !== 'pendiente') {
            return back()->with('error', 'La solicitud ya fue procesada.');
        }

        $solicitud->estado = 'rechazado';
        $solicitud->motivo_rechazo = $request->motivo_rechazo;
        $solicitud->save();

        return back()->with(
            'success',
            'Solicitud rechazada correctamente.'
        );
    }
}
