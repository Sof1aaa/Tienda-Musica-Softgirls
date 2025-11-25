<?php

namespace App\Http\Controllers;

use App\Models\Artista;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtistaController extends Controller
{
    // ==========================================
    // PARTE PÚBLICA
    // ==========================================
    
    public function show($id)
    {
        $artista = Artista::with('productos')->findOrFail($id);
        return view('artistas.show', compact('artista'));
    }

    // ==========================================
    // PARTE PRIVADA (ADMINISTRADOR)
    // ==========================================

    public function index()
    {
        $artistas = Artista::orderBy('nombreArtistico', 'asc')->get();
        return view('admin.artistas.index', compact('artistas'));
    }

    public function create()
    {
        return view('admin.artistas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombreArtistico' => 'required|string|max:100|unique:artistas',
            'paísOrigen' => 'required|string|max:50',
            'géneroPrincipal' => 'required|string|max:50',
            'descripción' => 'nullable|string',
            'imagen' => 'nullable|image|max:2048'
        ]);

        $datos = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            $datos['ruta_imagen'] = $request->file('imagen')->store('artistas', 'public');
        }
        Artista::create($datos);

        return redirect()->route('admin.artistas.index')
                         ->with('success', 'Artista registrado correctamente.');
                         
    }

    public function edit($id)
    {
        $artista = Artista::findOrFail($id);
        return view('admin.artistas.edit', compact('artista'));
    }

    public function update(Request $request, $id)
    {
        $artista = Artista::findOrFail($id);
        
        $request->validate([
            'nombreArtistico' => 'required|string|max:100',
            'paísOrigen' => 'required|string|max:50',
            'géneroPrincipal' => 'required|string|max:50',
            'descripción' => 'nullable|string',
            'imagen' => 'nullable|image|max:2048'
        ]);

        $datos = $request->except(['imagen', '_token', '_method']);

        if ($request->hasFile('imagen')) {
            // Borrar foto vieja si existe
            if ($artista->ruta_imagen) {
                Storage::disk('public')->delete($artista->ruta_imagen);
            }
            $datos['ruta_imagen'] = $request->file('imagen')->store('artistas', 'public');
        }

        $artista->update($datos);

        return redirect()->route('admin.artistas.index')
                         ->with('success', 'Artista actualizado correctamente.');
    }

   public function destroy($id)
    {
        $artista = Artista::with('productos')->findOrFail($id);
        
        // 1. Borrar foto del artista
        if ($artista->ruta_imagen) {
            Storage::disk('public')->delete($artista->ruta_imagen);
        }

        // 2. Borrar productos del artista y sus fotos
        foreach ($artista->productos as $producto) {
            if ($producto->ruta_imagen) {
                Storage::disk('public')->delete($producto->ruta_imagen);
            }
            $producto->delete();
        }

        // 3. Borrar artista
        $artista->delete();
        
        return redirect()->route('admin.artistas.index')->with('success', 'Artista y sus productos eliminados.');
    }
}