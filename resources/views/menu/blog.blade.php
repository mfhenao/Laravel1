@extends('menu.layout')
@section('title', 'Blog')
@section('content')
<h1>Blog</h1>
<ul>
@foreach($posts as $p)
<li>
<a href="{{ route('blog.show', ['post' => $p['slug']]) }}">
{{ $p['title'] }}
</a>
<small>- <code>/blog/{{ $p['slug'] }}</code></small>
</li>
@endforeach
</ul>
@endsection