<?php

namespace App\Http\Controllers;

use App\Models\Artista;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Collection; // ¡CRUCIAL para el método chunk() en Blade!

class HomeController extends Controller
{

    public function index()
    {
        $artistasCarrusel = Artista::inRandomOrder()->take(5)->get(); 

        $masVendido = Producto::with('artista')
            ->orderBy('stock', 'desc') 
            ->take(8)
            ->get();
            
        $artistasGaleria = Artista::select('idArtista', 'nombreArtistico')->get();
        
        $opiniones_array = [
            (object)['reseña' => '¡La mejor selección de vinilos! 5/5 estrellas.', 'autor' => 'Fan de Queen', 'estrellas' => 5],
            (object)['reseña' => 'Encontré el álbum de Sabrina Carpenter que buscaba. ¡Recomendado!', 'autor' => 'Coleccionista Pop', 'estrellas' => 4],
            (object)['reseña' => 'Excelente servicio y envíos rápidos.', 'autor' => 'Amante del Rock', 'estrellas' => 5],
        ];
        
        $opiniones = new Collection($opiniones_array); 

        return view('home.index', [
            'artistasCarrusel' => $artistasCarrusel,
            'masVendido' => $masVendido,
            'artistasGaleria' => $artistasGaleria,
            'opiniones' => $opiniones,
        ]);
    }
}