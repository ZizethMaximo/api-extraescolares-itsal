<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Taller;
use Illuminate\Http\Request;

class TallerController extends Controller
{
    // Listar todos los talleres con su instructor (1:N) y sus alumnos inscritos (N:M)
    public function index()
    {
        $talleres = Taller::with(['instructor', 'alumnos'])->orderBy('id', 'desc')->get();

        return response()->json([
            'ok' => true,
            'data' => $talleres,
        ]);
    }

    // Crear un nuevo taller asignándole un instructor_id (Relación 1:N)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|in:Deportivo,Cultural,Civico',
            'horario' => 'required|string|max:100',
            'cupo_maximo' => 'required|integer|min:1|max:100',
            'instructor_id' => 'required|exists:instructores,id',
        ]);

        $taller = Taller::create($validated);
        $taller->load(['instructor', 'alumnos']);

        return response()->json([
            'ok' => true,
            'message' => 'Taller creado correctamente',
            'data' => $taller,
        ], 201);
    }

    // Inscribir un alumno en un taller (Relación N:M -> inserta en tabla pivote alumno_taller)
    public function inscribirAlumno(Request $request, Taller $taller)
    {
        $validated = $request->validate([
            'alumno_id' => 'required|exists:alumnos,id',
            'periodo' => 'nullable|string|max:20',
        ]);

        if ($taller->alumnos()->count() >= $taller->cupo_maximo) {
            return response()->json([
                'ok'      => false,
                'message' => 'El taller ha alcanzado su cupo máximo de alumnos.',
            ], 422);
        }

        // Evitamos duplicados: verificamos si el alumno ya estaba inscrito en este taller
        if ($taller->alumnos()->where('alumno_id', $validated['alumno_id'])->exists()) {
            return response()->json([
                'ok' => false,
                'message' => 'El alumno ya está inscrito en este taller.',
            ], 422);
        }

        // attach() escribe la fila en la tabla intermedia alumno_taller
        $taller->alumnos()->attach($validated['alumno_id'], [
            'periodo' => $validated['periodo'] ?? '2026-2',
        ]);

        $taller->load(['instructor', 'alumnos']);

        return response()->json([
            'ok' => true,
            'message' => 'Alumno inscrito al taller',
            'data' => $taller,
        ]);
    }

    // Dar de baja a un alumno de un taller (Relación N:M -> borra fila en tabla pivote)
    public function bajaAlumno(Taller $taller, int $alumnoId)
    {
        // detach() elimina la relación de la tabla intermedia alumno_taller sin borrar al alumno ni al taller
        $taller->alumnos()->detach($alumnoId);
        $taller->load(['instructor', 'alumnos']);

        return response()->json([
            'ok' => true,
            'message' => 'Alumno dado de baja del taller',
            'data' => $taller,
        ]);
    }

        // Eliminar un taller (borra también sus inscripciones en la tabla pivote por cascadeOnDelete)
    public function destroy(Taller $taller)
    {
        $taller->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Taller eliminado correctamente.',
        ]);
    }


    public function update(Request $request, Taller $taller)
    {
        $datos = $request->validate([
            'nombre'        => ['required', 'string', 'max:120'],
            'categoria'     => ['required', 'string', 'max:60'],
            'horario'       => ['required', 'string', 'max:100'],
            'cupo_maximo'   => ['required', 'integer', 'min:1', 'max:200'],
            'instructor_id' => ['required', 'exists:instructores,id'],
        ]);

        $taller->update($datos);

        return response()->json([
            'ok'      => true,
            'message' => 'Taller actualizado correctamente.',
            'data'    => $taller->load('instructor'),
        ]);
    }
}
