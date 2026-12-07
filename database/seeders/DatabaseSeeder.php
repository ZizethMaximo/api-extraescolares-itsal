<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\Aviso;
use App\Models\ConstanciaCredito;
use App\Models\Instructor;
use App\Models\Taller;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuario coordinador para iniciar sesión desde la app
        $coordinador = User::create([
            'name' => 'Coordinador Extraescolares',
            'email' => 'admin@itsal.edu.mx',
            'password' => Hash::make('12345678'),
        ]);

        // 2. Instructores
        $inst1 = Instructor::create([
            'nombre' => 'Profr. Carlos Méndez',
            'especialidad' => 'Deportes de Conjunto',
            'telefono' => '9711002233',
        ]);

        $inst2 = Instructor::create([
            'nombre' => 'Mtra. Elena Ríos',
            'especialidad' => 'Danza y Música Regional',
            'telefono' => '9711445566',
        ]);

        // 3. Talleres (Relación 1:N con Instructor)
        $tallerFutbol = Taller::create([
            'nombre' => 'Fútbol Varonil y Femenil',
            'categoria' => 'Deportivo',
            'horario' => 'Lunes y Miércoles 16:00 - 18:00',
            'cupo_maximo' => 25,
            'instructor_id' => $inst1->id,
        ]);

        $tallerDanza = Taller::create([
            'nombre' => 'Danza Folklórica Istmeña',
            'categoria' => 'Cultural',
            'horario' => 'Martes y Jueves 17:00 - 19:00',
            'cupo_maximo' => 20,
            'instructor_id' => $inst2->id,
        ]);

        // 4. Alumnos
        $alumno1 = Alumno::create([
            'numero_control' => '231020045',
            'nombre' => 'Zizeth Martínez Máximo',
            'carrera' => 'Ingeniería en TIC',
            'semestre' => 7,
        ]);

        $alumno2 = Alumno::create([
            'numero_control' => '231020089',
            'nombre' => 'Sebastián Chávez Guzmán',
            'carrera' => 'Ingeniería en TIC',
            'semestre' => 7,
        ]);

        // 5. Relación N:M (Inscribir alumnos en talleres mediante la tabla pivote)
        $alumno1->talleres()->attach($tallerDanza->id, ['periodo' => '2026-2']);
        $alumno1->talleres()->attach($tallerFutbol->id, ['periodo' => '2026-2']);
        $alumno2->talleres()->attach($tallerFutbol->id, ['periodo' => '2026-2']);

        // 6. Relación 1:1 (Constancia única de liberación de crédito para alumno1)
        ConstanciaCredito::create([
            'folio' => 'ITSAL-EXT-2026-001',
            'fecha_emision' => '2026-11-18',
            'desempeno' => 'Excelente',
            'alumno_id' => $alumno1->id,
        ]);

        // 7. Relación 1:N (Aviso publicado por el coordinador autenticado)
        Aviso::create([
            'titulo' => 'Inicio de inscripciones a talleres 2026-2',
            'mensaje' => 'Todos los alumnos deben inscribirse a al menos un taller cultural o deportivo antes del viernes.',
            'importante' => true,
            'user_id' => $coordinador->id,
        ]);
    }
}
