@extends('layouts.app')

@section('title', 'Servicios')

@section('content')
    <h1>Nuestros servicios</h1>
    <ul>
        @foreach($servicios as $s)
            <li>
                <strong>{{ $s['nombre'] }}</strong> - {{ $s['descripcion'] }}
            </li>
        @endforeach
    </ul>
@endsection