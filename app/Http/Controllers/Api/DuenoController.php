<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dueno;
use Illuminate\Http\Request;

class DuenoController extends Controller
{
    public function index()
    {
        $duenos = Dueno::with('animales')->get();
        return response()->json($duenos, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
        ]);

        $dueno = Dueno::create($request->all());
        return response()->json($dueno, 201);
    }

    public function show(string $id)
    {
        $dueno = Dueno::with('animales')->find($id);

        if (!$dueno) {
            return response()->json([
                'mensaje' => 'Dueño no encontrado'
            ], 404);
        }

        return response()->json($dueno, 200);
    }

    public function update(Request $request, string $id)
    {
        $dueno = Dueno::find($id);

        if (!$dueno) {
            return response()->json([
                'mensaje' => 'Dueño no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre'   => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
        ]);

        $dueno->update($request->all());
        return response()->json($dueno, 200);
    }

    public function destroy(string $id)
    {
        $dueno = Dueno::find($id);

        if (!$dueno) {
            return response()->json([
                'mensaje' => 'Dueño no encontrado'
            ], 404);
        }

        $dueno->delete();
        return response()->json([
            'mensaje' => 'Dueño y sus animales eliminados correctamente'
        ], 200);
    }
}