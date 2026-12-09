<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $materias = Materia::query()
            ->when($search, function ($query) use ($search) {
                $query->where('nombre', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('academica.materias.index', compact('materias'));
    }

    public function create()
    {
        return view('academica.materias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:materias,nombre',
        ]);

        Materia::create([
            'nombre' => $request->nombre,
            'activo' => true,
        ]);

        return redirect()
            ->route('academica.materias.index')
            ->with('success', 'Materia creada correctamente.');
    }

    public function show(Materia $materia)
    {
        return view('academica.materias.show', compact('materia'));
    }

    public function edit(Materia $materia)
    {
        return view('academica.materias.edit', compact('materia'));
    }

    public function update(Request $request, Materia $materia)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:materias,nombre,' . $materia->id,
        ]);

        $materia->update([
            'nombre' => $request->nombre,
        ]);

        return redirect()
            ->route('academica.materias.index')
            ->with('success', 'Materia actualizada correctamente.');
    }

    public function destroy(Materia $materia)
    {
        $materia->activo = !$materia->activo;
        $materia->save();

        return redirect()
            ->route('academica.materias.index')
            ->with('success', 'Estado de la materia actualizado.');
    }
}
