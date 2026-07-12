<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Desafío 2FA</title>
</head>
<body>
    <h2>Autenticación de Dos Factores</h2>
    <p>Ingresa el código de 6 dígitos de tu aplicación autenticadora.</p>

    <form method="POST" action="/two-factor-challenge">
        @csrf
        <div>
            <label>Código de autenticación:</label>
            <input type="text" name="code" inputmode="numeric"
                   pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code">
        </div>
        <button type="submit">Verificar</button>

        {{-- Opción para usar código de recuperación --}}
        <br><br>
        <a href="#" onclick="document.getElementById('recovery').style.display='block'">
            Usar código de recuperación
        </a>
        <div id="recovery" style="display:none; margin-top:10px;">
            <label>Código de emergencia:</label>
            <input type="text" name="recovery_code">
        </div>
    </form>
</body>
</html>