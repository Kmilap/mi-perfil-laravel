<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Nicole Camila Niño Ariza</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

<header class="header">
    <div class="header-content">
        <h1>Nicole Camila Niño Ariza</h1>
        <p>Estudiante de Ingeniería de Sistemas | Desarrollo Backend</p>
    </div>
</header>

<nav class="nav">
    <a href="/">Inicio</a>
    <a href="/perfil">Perfil</a>
    <a href="/perfil/intereses">Intereses</a>
    <a href="/perfil/habilidades">Habilidades</a>
    <a href="/perfil/metas">Metas</a>
</nav>

<main class="container">
    @yield('content')
</main>

<footer class="footer">
    <p>Universidad Autónoma de Bucaramanga · Desarrollo Backend · 2026</p>
</footer>

</body>
</html>