<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aviso;
use Illuminate\Http\Request;

class AvisoController extends Controller
{
    public function index()
    {
        $avisos = Aviso::with('coordinador:id,name,email')->orderBy('id', 'desc')->get();

        return response()->json([
            'ok' => true,
            'data' => $avisos,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:150',
            'mensaje' => 'required|string',
            'importante' => 'boolean',
        ]);

        $aviso = Aviso::create([
            'titulo' => $validated['titulo'],
            'mensaje' => $validated['mensaje'],
            'importante' => $validated['importante'] ?? false,
            'user_id' => $request->user()->id, // Captura automática del usuario autenticado
        ]);

        $aviso->load('coordinador:id,name,email');

        return response()->json([
            'ok' => true,
            'message' => 'Aviso publicado correctamente',
            'data' => $aviso,
        ], 201);
    }

        // Eliminar un aviso publicado
    public function destroy(Aviso $aviso)
    {
        $aviso->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Aviso eliminado correctamente.',
        ]);
    }

    public function update(Request $request, Aviso $aviso)
    {
        $datos = $request->validate([
            'titulo'     => ['required', 'string', 'max:150'],
            'mensaje'    => ['required', 'string'],
            'importante' => ['required', 'boolean'],
        ]);

        $aviso->update($datos);

        return response()->json([
            'ok'      => true,
            'message' => 'Aviso actualizado correctamente.',
            'data'    => $aviso->load('coordinador'),
        ]);
    }
}
