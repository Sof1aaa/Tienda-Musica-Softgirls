<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artista extends Model
{
    // 1. Configuración de Eloquent
    protected $table = 'artistas';
    protected $primaryKey = 'idArtista';
    public $timestamps = false; 

    // 2. Campos para Asignación Masiva
    protected $fillable = [
        'nombreArtistico',
        'paísOrigen',
        'descripción',
        'géneroPrincipal',
        'ruta_imagen',
    ];

    // 3. Relaciones (UML: Artista 1 → * Producto)
    
    /**
     * Un Artista puede tener muchos Productos.
     */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'idArtista', 'idArtista');
    }

    // 4. Métodos de Negocio (UML)

    public function mostrarInfo()
    {
        // Lógica para formatear y retornar la información del artista
        return [
            'nombre' => $this->nombreArtistico,
            'origen' => $this->paísOrigen,
            'género' => $this->géneroPrincipal,
            'descripción' => $this->descripción
        ];
    }
}