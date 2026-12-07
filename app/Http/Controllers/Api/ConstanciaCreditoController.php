<?php

namespace App\Http\Controllers\Api;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\ConstanciaCredito;
use Illuminate\Http\Request;

class ConstanciaCreditoController extends Controller
{
    public function index()
    {
        // Traemos cada constancia junto con los datos de su único alumno (1:1)
        $constancias = ConstanciaCredito::with('alumno')->orderBy('id', 'desc')->get();

        return response()->json([
            'ok' => true,
            'data' => $constancias,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'folio' => 'required|string|max:30|unique:constancias_creditos,folio',
            'fecha_emision' => 'required|date',
            'desempeno' => 'required|in:Excelente,Notable,Bueno,Suficiente',
            // unique:constancias_creditos,alumno_id refuerza la relación 1:1 antes de tocar MySQL
            'alumno_id' => 'required|exists:alumnos,id|unique:constancias_creditos,alumno_id',
        ], [
            'alumno_id.unique' => 'Este alumno ya cuenta con su constancia única de liberación de crédito.',
        ]);

        $constancia = ConstanciaCredito::create($validated);
        $constancia->load('alumno');

        return response()->json([
            'ok' => true,
            'message' => 'Constancia de crédito emitida correctamente',
            'data' => $constancia,
        ], 201);
    }

    // Eliminar / revocar una constancia (libera el espacio 1:1 del alumno)
    public function destroy(ConstanciaCredito $constancia)
    {
        $constancia->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Constancia eliminada correctamente.',
        ]);
    }

    public function update(Request $request, ConstanciaCredito $constancia)
    {
        $datos = $request->validate([
            'folio'         => ['required', 'string', 'max:50', Rule::unique('constancias_creditos', 'folio')->ignore($constancia->id)],
            'fecha_emision' => ['required', 'date'],
            'desempeno'     => ['required', 'string', 'max:60'],
        ]);

        $constancia->update($datos);

        return response()->json([
            'ok'      => true,
            'message' => 'Constancia actualizada correctamente.',
            'data'    => $constancia->load('alumno'),
        ]);
    }

}
