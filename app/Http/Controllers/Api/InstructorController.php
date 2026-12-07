<?php

namespace App\Http\Controllers\Api;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function index()
    {
        $instructores = Instructor::with('talleres')->orderBy('nombre')->get();

        return response()->json([
            'ok' => true,
            'data' => $instructores,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:120',
            'especialidad' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
        ]);

        $instructor = Instructor::create($validated);

        return response()->json([
            'ok' => true,
            'message' => 'Instructor registrado correctamente',
            'data' => $instructor,
        ], 201);
    }

        public function destroy(Instructor $instructor)
    {
        if ($instructor->talleres()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el instructor tiene talleres asignados.',
            ], 422);
        }

        $instructor->delete();

        return response()->json([
            'message' => 'Instructor eliminado correctamente.',
        ]);
    }

    public function update(Request $request, Instructor $instructor)
    {
        $datos = $request->validate([
            'nombre'       => ['required', 'string', 'max:120'],
            'especialidad' => ['required', 'string', 'max:100'],
            'telefono'     => ['nullable', 'string', 'max:20'],
            //'email'        => ['nullable', 'email', 'max:120', Rule::unique('instructores', 'email')->ignore($instructor->id)],
        ]);

        $instructor->update($datos);

        return response()->json([
            'ok'      => true,
            'message' => 'Instructor actualizado correctamente.',
            'data'    => $instructor,
        ]);
    }
}
