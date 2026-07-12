<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configurar 2FA</title>
</head>
<body>
    <h2>Escanea tu Código QR</h2>
    <p>Abre Google Authenticator o Authy y escanea el siguiente código:</p>
    
    <div>
        {!! $qrCode !!}
    </div>

    <p>Clave manual: <strong>{{ $secretKey }}</strong></p>

    <hr>
    
    <h3>Códigos de Recuperación</h3>
    <p>Guarda estos códigos, te servirán si pierdes tu celular:</p>
    <ul>
        @foreach((array) $recoveryCodes as $code)
            <li>{{ $code }}</li>
        @endforeach
    </ul>

    <hr>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Cerrar Sesión para probar 2FA</button>
    </form>
</body>
</html>