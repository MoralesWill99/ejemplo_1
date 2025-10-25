<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SitioController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function servicios()
    {
        // Array estático
        $servicios = [
            ['nombre' => 'Diseño web',      'descripcion' => 'Creamos sitios modernos y responsivos.'],
            ['nombre' => 'Consultoría SEO', 'descripcion' => 'Mejoramos tu posicionamiento en Google.'],
            ['nombre' => 'Hosting',         'descripcion' => 'Alojamiento rápido y seguro.'],
        ];

        return view('servicios', compact('servicios'));
    }

    public function contacto()
    {
        return view('contacto');
    }

    public function enviarContacto(Request $r)
    {
        // Validación básica
        $r->validate([
            'nombre'  => 'required|string|max:255',
            'correo'  => 'required|email',
            'mensaje' => 'required|string',
        ]);

        // Aquí podrías enviar un mail; por ahora solo redirigimos con flash
        return back()->with('mensaje', 'Gracias por escribirnos. Te responderemos pronto.');
    }
}