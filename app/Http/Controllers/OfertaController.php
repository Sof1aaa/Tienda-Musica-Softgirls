<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class OfertaController extends Controller
{

    public function index()
    {
       
        $productosOferta = Producto::with('artista')->orderBy('precio', 'desc')->take(6)->get();

        return view('catalogo.ofertas', compact('productosOferta'));
    }
}