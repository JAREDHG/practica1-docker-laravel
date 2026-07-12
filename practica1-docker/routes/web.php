<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\AuthController; 
use App\Models\User; 
use Illuminate\Support\Facades\Auth;

// ==========================================
// RUTAS DE PRÁCTICAS ANTERIORES
// ==========================================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/comentarios', function () {
    $comentarios = session('comentarios', []);
    return view('comentarios', compact('comentarios'));
});

Route::post('/comentarios', function (Request $request) {
    $comentarios = session('comentarios', []);
    $comentarios[] = $request->input('comentario');
    session(['comentarios' => $comentarios]);
    
    return redirect('/comentarios');
});

Route::get('/buscar', [UserController::class, 'index']);
Route::post('/buscar', [UserController::class, 'buscarSeguro']);


// ==========================================
// RUTAS NUEVAS PARA PRÁCTICA 6 (MFA/2FA)
// ==========================================

// Fortify redirige aquí tras un login exitoso
Route::get('/home', function () {
    return redirect('/login-test');
});

Route::get('/login-test', function () {
    // Aseguramos que el usuario exista en la BD
    \App\Models\User::firstOrCreate(
        ['email' => 'jared@test.com'],
        ['name' => 'Jared', 'password' => bcrypt('password')]
    );

    // Si el usuario ya pasó todos los filtros de seguridad (incluyendo 2FA), ve su panel
    if (Auth::check()) {
        return "<h1>Panel Principal (Seguro)</h1> 
                <form method='POST' action='/enable-2fa'>".csrf_field()."<button type='submit' style='margin-bottom:10px; padding:10px;'>1. Activar 2FA (Generar QR)</button></form>
                <form method='POST' action='/disable-2fa'>".csrf_field()."<button type='submit' style='margin-bottom:10px; padding:10px;'>2. Desactivar 2FA</button></form>
                <hr>
                <form method='POST' action='/logout'>".csrf_field()."<button type='submit' style='padding:10px;'>Cerrar Sesión</button></form>";
    }

    // Si no está logueado, pasa por la puerta principal de Fortify (/login)
    return "<h1>Iniciar Sesión</h1>
            <form method='POST' action='/login'>
                ".csrf_field()."
                <label>Email:</label><br>
                <input type='email' name='email' value='jared@test.com' readonly><br><br>
                <label>Password:</label><br>
                <input type='password' name='password' value='password' readonly><br><br>
                <button type='submit' style='padding: 10px;'>Entrar Seguro</button>
            </form>";
});

// Rutas protegidas del 2FA (solo accesibles si iniciaste sesión)
Route::middleware('auth')->group(function () {
    Route::post('/enable-2fa', [TwoFactorController::class, 'enable']);
    Route::post('/disable-2fa', [TwoFactorController::class, 'disable']);
    Route::get('/qr', [TwoFactorController::class, 'qr']);
});


// ==========================================
// PRÁCTICA 7 y 8: RUTAS API Y AUDITORÍA
// ==========================================
Route::prefix('api')->group(function () {
    
    // 1, 2 y 3. Ruta de Login (Genera LOGIN_EXITOSO, LOGIN_FALLIDO y ACCESO_DENEGADO)
    Route::middleware('throttle:login')->any('/login', [AuthController::class, 'login']);

    // 4. EVENTO: Producto Eliminado 
    Route::middleware('throttle:api')->any('/productos/{id}', function($id) {
        \App\Services\AuditoriaService::log('PRODUCTO_ELIMINADO', [
            'producto_id'   => $id,
            'producto_nombre' => 'Laptop Gamer Simulada',
        ]);
        return response()->json(['mensaje' => 'Producto eliminado correctamente']);
    });

    // 5. EVENTO: Cambio de Contraseña 
    Route::middleware('throttle:sensible')->any('/password/reset', function() {
        \App\Services\AuditoriaService::security('CAMBIO_CONTRASEÑA', 'info', ['usuario' => 'jared@test.com']);
        return response()->json(['mensaje' => 'Contraseña actualizada y registrada en logs']);
    });
    
});