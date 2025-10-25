@extends('layouts.app')

@section('title', 'Contacto')

@section('content')
    <h1>Contacto</h1>

    @if(session('mensaje'))
        <p style="color:green">{{ session('mensaje') }}</p>
    @endif

    <form action="{{ route('contacto.enviar') }}" method="POST">
        @csrf
        <label>Nombre:
            <input name="nombre" required>
        </label><br>

        <label>Correo:
            <input type="email" name="correo" required>
        </label><br>

        <label>Mensaje:<br>
            <textarea name="mensaje" required></textarea>
        </label><br>

        <button type="submit">Enviar</button>
    </form>
@endsection