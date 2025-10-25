@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <h1>Bienvenidos</h1>
    <p>Este es el sitio oficial. Explora nuestros <a href="{{ route('servicios') }}">servicios</a> o
        <a href="{{ route('contacto') }}">contáctanos</a>.</p>
@endsection