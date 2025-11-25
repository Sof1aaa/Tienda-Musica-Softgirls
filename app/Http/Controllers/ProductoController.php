<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Artista;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // ==========================================
    // PARTE PÚBLICA (CATÁLOGO)
    // ==========================================

    public function index()
    {
        $productos = Producto::with('artista')->get();
        return view('catalogo.index', compact('productos'));
    }

    public function show($id)
    {
        $producto = Producto::with('artista')->findOrFail($id);
        return view('catalogo.show', compact('producto'));
    }

    public function buscar(Request $request)
    {
        $query = $request->input('q');
        $productos = Producto::with('artista')
            ->where('nombreProducto', 'LIKE', "%{$query}%")
            ->orWhere('género', 'LIKE', "%{$query}%")
            ->get();

        return view('catalogo.index', [
            'productos' => $productos,
            'busqueda' => $query
        ]);
    }

    // ==========================================
    // PARTE PRIVADA (ADMINISTRADOR)
    // ==========================================

    /**
     * Muestra el listado de productos en el panel de admin.
     * ESTE ES EL MÉTODO QUE FALTABA.
     */
    public function adminIndex()
    {
        $productos = Producto::with('artista')->orderBy('idProducto', 'desc')->get();
        return view('admin.productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create()
    {
        $artistas = Artista::all(); 
        return view('admin.productos.create', compact('artistas'));
    }

    /**
     * Guarda el nuevo producto en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validación
        $request->validate([
            'nombreProducto' => 'required|string|max:150',
            'tipo' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'género' => 'required|string|max:50', // Ojo con la tilde en 'género' si tu DB la tiene
            'formato' => 'required|string', 
            'idArtista' => 'required|exists:artistas,idArtista',
            'imagen' => 'nullable|image|max:2048' // Opcional
        ]);
        
        // 2. Manejo de Imagen (Si se sube)
        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('productos', 'public');
        }

        // 3. Crear Producto
        Producto::create([
            'nombreProducto' => $request->nombreProducto,
            'tipo' => $request->tipo,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'género' => $request->género, // Asegúrate que coincida con el nombre de columna en DB
            'formato' => $request->formato,
            'idArtista' => $request->idArtista,
            'ruta_imagen' => $rutaImagen, // Descomentar si agregaste columna imagen a la tabla productos
        ]);

        return redirect()->route('admin.productos.index')
                         ->with('success', 'Producto creado correctamente.');
    }

    /**
     * Muestra el formulario de edición con los datos del producto.
     */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $artistas = Artista::all(); // Necesitamos la lista para el select
        return view('admin.productos.edit', compact('producto', 'artistas'));
    }

    /**
     * Actualiza el producto en la base de datos.
     */
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombreProducto' => 'required|string|max:150',
            'tipo' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'género' => 'required|string|max:50',
            'formato' => 'required|string',
            'idArtista' => 'required|exists:artistas,idArtista',
            'imagen' => 'nullable|image|max:2048'
        ]);

        $datos = $request->except(['imagen', '_token', '_method']);

        // Si suben nueva imagen, borramos la anterior y guardamos la nueva
        if ($request->hasFile('imagen')) {
            // Aquí podrías agregar lógica para borrar la imagen vieja del storage si quisieras
            $rutaImagen = $request->file('imagen')->store('productos', 'public');
            $datos['ruta_imagen'] = $rutaImagen;
        }

        $producto->update($datos);

        return redirect()->route('admin.productos.index')
                         ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Elimina el producto.
     */
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('admin.productos.index')
                         ->with('success', 'Producto eliminado.');
    }
}