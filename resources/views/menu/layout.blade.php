<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>@yield('title', 'Mini Menu')</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body { font-family: system-ui, Arial; margin: 24px; }
nav a { margin-right: 12px; }
.card { padding: 16px; border: 1px solid #ddd; border-radius: 10px;
margin-top: 16px; }
code { background: #f6f6f6; padding: 2px 6px; border-radius: 6px; }
</style>
</head>
<body>
<nav>
<a href="{{ route('home') }}">Inicio</a>
<a href="{{ route('blog.index') }}">Blog</a>
<a href="{{ route('blog.create') }}">Crear</a>
<a href="{{ route('blog.category') }}">Categorias</a>
<a href="{{ route('blog.show', ['post' => 'laravel']) }}">Ejemplo
Post (laravel)</a>
</nav>
<div class="card">
@yield('content')
</div>
</body>
</html>