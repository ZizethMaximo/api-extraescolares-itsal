<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validamos que el celular envíe email y password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Buscamos al coordinador en la tabla users por su correo
        $user = User::where('email', $request->email)->first();

        // 3. Si no existe o la contraseña encriptada no coincide, respondemos error 401
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'ok' => false,
                'message' => 'Credenciales incorrectas.',
            ], 401);
        }

        // 4. Creamos el token de acceso para el dispositivo móvil
        $token = $user->createToken('mobile-token')->plainTextToken;

        // 5. Devolvemos la respuesta con el mismo formato estándar { ok, data }
        return response()->json([
            'ok' => true,
            'message' => 'Inicio de sesión exitoso',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ],
        ]);
    }

    public function logout(Request $request)
    {
        // Borra únicamente el token del celular que cerró sesión
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Sesión cerrada correctamente',
        ]);
    }
}
