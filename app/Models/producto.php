<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // 1. Configuración de Eloquent
    protected $table = 'productos';
    protected $primaryKey = 'idProducto';
    public $timestamps = false; 

    // 2. Campos para Asignación Masiva
    protected $fillable = [
        'nombreProducto',
        'tipo',
        'precio',
        'stock',
        'género',
        'formato',
        'idArtista',
        'ruta_imagen',
    ];

    // 3. Relaciones (UML: Producto * ← 1 Artista)
    
    /**
     * Un Producto pertenece a un Artista.
     */
    public function artista()
    {
        return $this->belongsTo(Artista::class, 'idArtista', 'idArtista');
    }

    /**
     * Un Producto puede estar en muchos DetallePedidos.
     * (UML: Producto 1 → * DetallePedido)
     */
    public function detallePedidos()
    {
        return $this->hasMany(DetallePedido::class, 'idProducto', 'idProducto');
    }

    // 4. Métodos de Negocio (UML)

    /**
     * Actualiza el stock del producto, útil después de un pedido o devolución.
     */
    public function actualizarStock(int $cantidad)
    {
        $this->stock += $cantidad; // 'cantidad' puede ser positivo (entrada) o negativo (venta)
        $this->save();
        return $this->stock;
    }

    public function obtenerInfo()
    {
        // Lógica para obtener toda la información, incluyendo el artista relacionado
        return $this->load('artista');
    }
}