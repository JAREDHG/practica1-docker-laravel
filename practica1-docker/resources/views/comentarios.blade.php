<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba CSRF y XSS</title>
</head>
<body>
    <h1>Dejar un comentario</h1>
    
    <form method="POST" action="{{ secure_url('/comentarios') }}">
        @csrf
        <label>Comentario:</label><br>
        <textarea name="comentario" rows="4" cols="50"></textarea><br>
        <button type="submit">Guardar Comentario</button>
    </form>

    <hr>
    
    <form method="POST" action="/comentarios">
        <button type="submit">Probar envío sin CSRF (Genera Error 419)</button>
    </form>

    <hr>

    <h2>Comentarios Recientes:</h2>
    <ul>
        @foreach($comentarios as $comentario)
            <li>
                <strong>Seguro (Blade escapado):</strong> 
                {{ $comentario }} 
                <br>
                <strong>Vulnerable (Sin escapar):</strong> 
                {!! $comentario !!}
            </li>
        @endforeach
    </ul>
</body>
</html>