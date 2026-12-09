
@extends('layouts.dashboard')

@section('content')

<div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">📬 Solicitudes de Inscripciónes</h1>
            <p class="text-gray-500 text-sm">Gestión de solicitudes pendientes de aprobación</p>
        </div>
    </div>

    <!-- MENSAJES DEL SISTEMA -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- BUSCADOR -->
    <div class="bg-white p-4 rounded-xl shadow mb-8">
        <form method="GET" action="{{ route('academica.solicitudes.index') }}">
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="🔎 Buscar solicitud..."
                       class="w-full border rounded-lg px-4 py-2">

                <button type="submit"
                        class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-2 rounded-lg w-full sm:w-auto">
                    Buscar
                </button>
            </div>
        </form>
    </div>


    <!-- ================================================== -->
    <!-- SOLICITUDES DE ALUMNOS -->
    <!-- ================================================== -->

    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-800">🎓 Solicitudes de Alumnos</h2>
        <p class="text-gray-500 text-sm">Inscripciones de alumnos pendientes de aprobación</p>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="min-w-full text-sm">
            <thead class="bg-blue-600 text-white uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nombre</th>
                    <th class="px-6 py-3 text-left">Apellido</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Curso</th>
                    <th class="px-6 py-3 text-left">Estado</th>
                    <th class="px-6 py-3 text-right">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse($solicitudes as $s)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4">{{ $s->nombre }}</td>
                        <td class="px-6 py-4">{{ $s->apellido }}</td>
                        <td class="px-6 py-4">{{ $s->email }}</td>

                        <td class="px-6 py-4">
                            {{ optional($s->curso)->division ?? '-' }}
                            -
                            {{ optional(optional($s->curso)->nivel)->nombre ?? '-' }}
                            -
                            {{ optional($s->curso)->turno ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Pendiente
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex flex-col sm:flex-row justify-end gap-2 items-end sm:items-center">

                                <!-- APROBAR ALUMNO -->
                                <form action="{{ route('academica.solicitudes.aprobar', $s->id) }}" method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-xs w-full sm:w-auto">
                                        Aprobar
                                    </button>
                                </form>

                                <!-- RECHAZAR ALUMNO -->
                                <form action="{{ route('academica.solicitudes.rechazar', $s->id) }}"
                                      method="POST"
                                      class="flex flex-col sm:flex-row items-stretch sm:items-center gap-1 w-full sm:w-auto">
                                    @csrf

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-xs w-full sm:w-auto">
                                        Rechazar
                                    </button>

                                    <!--<input type="text"
                                           name="motivo_rechazo"
                                           placeholder="Motivo (opcional)"
                                           class="border px-2 py-1 rounded text-xs w-full sm:w-auto">-->
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-400">
                            No hay solicitudes de alumnos pendientes.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>

    <div class="mt-4 mb-10 flex justify-center">
        {{ $solicitudes->links() }}
    </div>


    <!-- ================================================== -->
    <!-- SOLICITUDES DE PROFESORES -->
    <!-- ================================================== -->

    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-800">👨‍🏫 Solicitudes de Profesores</h2>
        <p class="text-gray-500 text-sm">Inscripciones de profesores pendientes de aprobación</p>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="min-w-full text-sm">
            <thead class="bg-purple-600 text-white uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nombre</th>
                    <th class="px-6 py-3 text-left">Apellido</th>
                    <th class="px-6 py-3 text-left">DNI</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Materia</th>
                    <th class="px-6 py-3 text-left">Curso</th>
                    <th class="px-6 py-3 text-left">Turno</th>
                    <th class="px-6 py-3 text-left">Año</th>
                    <th class="px-6 py-3 text-right">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse($solicitudesProfesores as $sp)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4">{{ $sp->nombre }}</td>
                        <td class="px-6 py-4">{{ $sp->apellido }}</td>
                        <td class="px-6 py-4">{{ $sp->dni }}</td>
                        <td class="px-6 py-4">{{ $sp->email ?? '-' }}</td>

                        <td class="px-6 py-4">
                            {{ optional(optional($sp->cursoMateria)->materia)->nombre ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ optional(optional($sp->cursoMateria)->curso)->division ?? '-' }}
                            -
                            {{ optional(optional(optional($sp->cursoMateria)->curso)->nivel)->nombre ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ optional(optional($sp->cursoMateria)->curso)->turno ?? '-' }}
                        </td>

                        <td class="px-6 py-4">{{ $sp->anio }}</td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex flex-col sm:flex-row justify-end gap-2 items-end sm:items-center">

                                <!-- APROBAR PROFESOR -->
                                <form action="{{ route('academica.solicitudes.profesores.aprobar', $sp->id) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-xs w-full sm:w-auto">
                                        Aprobar
                                    </button>
                                </form>

                                <!-- RECHAZAR PROFESOR -->
                                <form action="{{ route('academica.solicitudes.profesores.rechazar', $sp->id) }}"
                                      method="POST"
                                      class="flex flex-col gap-1 w-full sm:w-auto">
                                    @csrf

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-xs w-full sm:w-auto">
                                        Rechazar
                                    </button>

                                    <!--<input type="text"
                                           name="motivo_rechazo"
                                           placeholder="Motivo (opcional)"
                                           class="border px-2 py-1 rounded text-xs w-full sm:w-auto">-->
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-8 text-gray-400">
                            No hay solicitudes de profesores pendientes.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>

    <div class="mt-4 mb-8 flex justify-center">
        {{ $solicitudesProfesores->links() }}
    </div>

</div>

@endsection
