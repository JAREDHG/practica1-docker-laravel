<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba de Inyección SQL</title>
</head>
<body>
    <h1>Buscador de Usuarios Seguro</h1>
    
    <form method="POST" action="{{ secure_url('/buscar') }}">
        @csrf
        <label>Buscar por Email:</label><br>
        <input type="text" name="email" style="width: 300px;" placeholder="Ej: admin@test.com o ' OR '1'='1">
        <button type="submit">Buscar</button>
    </form>

    <hr>

    @if($resultados !== null)
        <h3>Resultados para: {{ $busqueda }}</h3>
        @if(count($resultados) > 0)
            <ul>
                @foreach($resultados as $user)
                    <li>{{ $user->name }} - {{ $user->email }}</li>
                @endforeach
            </ul>
        @else
            <p style="color: green;"><strong>Búsqueda segura:</strong> 0 resultados encontrados. (El payload de inyección fue neutralizado).</p>
        @endif
    @endif
</body>
</html>