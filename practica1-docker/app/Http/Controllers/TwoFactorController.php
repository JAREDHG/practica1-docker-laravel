<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;

class TwoFactorController extends Controller
{
    // Activar 2FA usando la acción de Fortify
    public function enable(Request $request, EnableTwoFactorAuthentication $enable)
    {
        // Ejecutamos la acción pasándole el usuario actual
        $enable($request->user()); 
        return redirect('/qr')->with('status', '2FA activado');
    }

    // Desactivar 2FA
    public function disable(Request $request, DisableTwoFactorAuthentication $disable)
    {
        $disable($request->user());
        return redirect('/')->with('status', '2FA desactivado');
    }

    // Obtener el QR para escanear con Google Authenticator
    public function qr(Request $request)
    {
        // Validamos que el usuario tenga el 2FA activado primero
        if (!$request->user()->two_factor_secret) {
            return redirect('/');
        }

        return view('auth.two-factor-qr', [
            'qrCode' => $request->user()->twoFactorQrCodeSvg(),
            'secretKey' => decrypt($request->user()->two_factor_secret),
            'recoveryCodes' => $request->user()->recoveryCodes()
        ]);
    }
}