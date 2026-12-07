<?php

namespace App\Http\Controllers\Api;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index()
    {
        // Traemos a cada alumno con su constancia (1:1) y sus talleres inscritos (N:M)
        $alumnos = Alumno::with(['constanciaCredito', 'talleres'])->orderBy('nombre')->get();

        return response()->json([
            'ok' => true,
            'data' => $alumnos,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_control' => 'required|string|max:20|unique:alumnos,numero_control',
            'nombre' => 'required|string|max:120',
            'carrera' => 'required|string|max:100',
            'semestre' => 'required|integer|min:1|max:13',
        ]);

        $alumno = Alumno::create($validated);

        return response()->json([
            'ok' => true,
            'message' => 'Alumno registrado correctamente',
            'data' => $alumno,
        ], 201);
    }

        public function destroy(Alumno $alumno)
    {
        $alumno->delete();

        return response()->json([
            'message' => 'Alumno eliminado correctamente.',
        ]);
    }


    public function update(Request $request, Alumno $alumno)
    {
        $datos = $request->validate([
        'numero_control' => ['required', 'string', 'max:20', Rule::unique('alumnos', 'numero_control')->ignore($alumno->id)],
        'nombre'         => ['required', 'string', 'max:120'],
        'carrera'        => ['required', 'string', 'max:100'],
        'semestre'       => ['required', 'integer', 'min:1', 'max:14'],
        ]);

        $alumno->update($datos);

        return response()->json([
        'ok'      => true,
        'message' => 'Datos del alumno actualizados correctamente.',
        'data'    => $alumno,
        ]);
    }
}
