@extends('menu.layout')
@section('title', 'Categorias')
@section('content')
<h1>Categorias</h1>
@if($category)
<p>Filtrando por categoria: <code>{{ $category }}</code></p>
@else
<p>No enviaste categoria. Prueba:</p>
<ul>
<li><a href="{{ route('blog.category', ['category' => 'php'])
}}">/blog/category/php</a></li>
<li><a href="{{ route('blog.category', ['category' => 'laravel'])
}}">/blog/category/laravel</a></li>
</ul>
@endif
@endsection