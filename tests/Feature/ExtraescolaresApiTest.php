<?php

namespace Tests\Feature;

use App\Models\Alumno;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ExtraescolaresApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_bloquea_acceso_a_rutas_protegidas_sin_token(): void
    {
        $response = $this->getJson('/api/alumnos');

        $response->assertStatus(401);
    }

    public function test_coordinador_puede_iniciar_sesion_y_obtener_token(): void
    {
        $user = User::factory()->create([
            'email' => 'coord@itsal.edu.mx',
            'password' => bcrypt('12345678'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'coord@itsal.edu.mx',
            'password' => '12345678',
            'device_name' => 'phpunit',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => ['token', 'user'],
                 ]);
    }

    public function test_respeta_relacion_uno_a_uno_en_constancias(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $alumno = Alumno::create([
            'numero_control' => '231020999',
            'nombre' => 'Alumno Prueba',
            'carrera' => 'Ingeniería en TIC',
            'semestre' => 6,
        ]);

        // Primera constancia: debe crearse correctamente (201)
        $primera = $this->postJson('/api/constancias', [
            'folio' => 'ITSAL-TEST-001',
            'fecha_emision' => '2026-11-22',
            'desempeno' => 'Excelente',
            'alumno_id' => $alumno->id,
        ]);
        $primera->assertStatus(201);

        // Segunda constancia para el mismo alumno: debe bloquearse (422) por ser relación 1:1
        $segunda = $this->postJson('/api/constancias', [
            'folio' => 'ITSAL-TEST-002',
            'fecha_emision' => '2026-11-22',
            'desempeno' => 'Notable',
            'alumno_id' => $alumno->id,
        ]);
        $segunda->assertStatus(422);
    }

    public function test_aviso_se_asocia_automaticamente_al_usuario_autenticado(): void
    {
        $coordinador = User::factory()->create();
        Sanctum::actingAs($coordinador);

        $response = $this->postJson('/api/avisos', [
            'titulo' => 'Aviso de prueba',
            'mensaje' => 'Contenido de prueba automatizada',
            'importante' => true,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('avisos', [
            'titulo' => 'Aviso de prueba',
            'user_id' => $coordinador->id,
        ]);
    }
}
