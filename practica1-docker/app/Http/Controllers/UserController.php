<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // Muestra la vista del formulario
    public function index()
    {
        return view('busqueda', ['resultados' => null]);
    }

    // Procesa la búsqueda de forma segura
    public function buscarSeguro(Request $request)
    {
        $email = $request->input('email');

        /* * SOLUCIÓN SEGURA: Query Builder con Bindings
         * El framework escapa automáticamente el valor de $email
         */
        $resultados = DB::select("SELECT * FROM users WHERE email = ?", [$email]);

        return view('busqueda', [
            'resultados' => $resultados,
            'busqueda' => $email
        ]);
    }
}