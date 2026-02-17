<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index()
    {
        $animales = Animal::with('dueno')->get();
        return response()->json($animales, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:100',
            'tipo'        => 'required|in:perro,gato,hamster,conejo',
            'peso'        => 'nullable|numeric|decimal:0,2',
            'enfermedad'  => 'nullable|string|max:255',
            'comentarios' => 'nullable|string',
            'dueno_id'    => 'required|exists:duenos,id',
        ]);

        $animal = Animal::create($request->all());
        return response()->json($animal, 201);
    }

    public function show(string $id)
    {
        $animal = Animal::with('dueno')->find($id);

        if (!$animal) {
            return response()->json([
                'mensaje' => 'Animal no encontrado'
            ], 404);
        }

        return response()->json($animal, 200);
    }

    public function update(Request $request, string $id)
    {
        $animal = Animal::find($id);

        if (!$animal) {
            return response()->json([
                'mensaje' => 'Animal no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre'      => 'required|string|max:100',
            'tipo'        => 'required|in:perro,gato,hamster,conejo',
            'peso'        => 'nullable|numeric|decimal:0,2',
            'enfermedad'  => 'nullable|string|max:255',
            'comentarios' => 'nullable|string',
            'dueno_id'    => 'required|exists:duenos,id',
        ]);

        $animal->update($request->all());
        return response()->json($animal, 200);
    }

    public function destroy(string $id)
    {
        $animal = Animal::find($id);

        if (!$animal) {
            return response()->json([
                'mensaje' => 'Animal no encontrado'
            ], 404);
        }

        $animal->delete();
        return response()->json([
            'mensaje' => 'Animal eliminado correctamente'
        ], 200);
    }
}