@extends('menu.layout')

@section('title', 'Detalle Post')
@section('content')
<h1>{{ $title }}</h1>
<p>Slug capturado en la URL: <code>{{ $slug }}</code></p>
@endsection