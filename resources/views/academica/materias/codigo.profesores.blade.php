
@extends('layouts.dashboard')

@section('content')

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- ENCABEZADO -->
    <div class="max-w-xl mx-auto text-center">
        <h1 class="text-2xl font-bold text-gray-800">
            Código QR de inscripción de profesores
        </h1>

        <p class="text-gray-500 mt-1">
            Materia: {{ $materia->nombre }}
        </p>

        <p class="text-gray-500 mt-1 mb-4">
            Año escolar: {{ $anio }}
        </p>
    </div>

    <!-- RESULTADOS -->
    @if($cursoMaterias->isEmpty())

        <div class="bg-yellow-100 border border-yellow-300 text-yellow-800 rounded-lg p-5 text-center">
            Esta materia no tiene ningún curso, año escolar y turno asociado.
        </div>

    @else

        <div class="flex flex-wrap justify-center gap-6">

            @foreach($cursoMaterias as $cursoMateria)

                <div class="bg-white rounded-xl shadow p-6 text-center">

                    <h3 class="font-bold text-gray-800 text-lg mb-2">
                        {{ $cursoMateria->curso->nivel->nombre }}
                        {{ $cursoMateria->curso->division }}
                    </h3>

                    <p class="text-gray-600 text-sm mb-1">
                        Materia: {{ $materia->nombre }}
                    </p>

                    <p class="text-gray-600 text-sm mb-1">
                        Turno: {{ ucfirst($cursoMateria->curso->turno) }}
                    </p>

                    <p class="text-gray-600 text-sm mb-4">
                        Año escolar: {{ $anio }}
                    </p>

                    <div class="flex justify-center">
                        {!! QrCode::size(220)->generate(
                            route('academica.profesores.inscripcion.form', [
                                $cursoMateria->id,
                                $anio
                            ])
                        ) !!}
                    </div>

                    <p class="text-gray-500 text-xs mt-4">
                        Escaneá para solicitar la inscripción como profesor.
                    </p>

                </div>

            @endforeach

        </div>

    @endif

    <!-- VOLVER -->
    <div class="flex justify-end mt-8">

        <a href="{{ route('academica.materias.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg">
            Volver atrás
        </a>

    </div>

</div>

@endsection
