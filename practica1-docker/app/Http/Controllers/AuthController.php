<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use App\Services\AuditoriaService;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $key = 'login.' . $request->ip() . '.' . $request->email;

        // Si ya superó los 5 intentos, lo bloqueamos
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            
            // 1. EVENTO: Bloqueo por Fuerza Bruta (Acceso Denegado)
            AuditoriaService::security('ACCESO_DENEGADO', 'critical', ['motivo' => 'Fuerza bruta detectada', 'email' => $request->email]);
            
            return response()->json([
                'error' => "Acceso bloqueado. Intenta en $seconds segundos."
            ], 429);
        }

        // Simulamos un intento de login fallido
        if ($request->email !== 'test@test.com' || $request->password !== 'secreta') {
            RateLimiter::hit($key, 300); 
            
            // 2. EVENTO: Login Fallido
            AuditoriaService::security('LOGIN_FALLIDO', 'warning', ['email_intento' => $request->email]);
            
            return response()->json(['error' => 'Credenciales incorrectas'], 401);
        }

        // Si la contraseña fuera correcta, limpiamos el historial de intentos
        RateLimiter::clear($key); 
        
        // 3. EVENTO: Login Exitoso
        AuditoriaService::log('LOGIN_EXITOSO', ['email' => $request->email]);
        
        return response()->json(['mensaje' => 'Login exitoso', 'token' => 'simulacion-token-123']);
    }
}