<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    // 1. Configuración de Eloquent
    protected $table = 'pedidos';
    protected $primaryKey = 'idPedido';
    public $timestamps = false; 

    // 2. Campos para Asignación Masiva
    protected $fillable = [
        'fechaPedido',
        'total',
        'métodoPago',
        'estado',
        'idCliente',
    ];

    // 3. Relaciones (UML: Pedido * ← 1 Cliente y Pedido 1 → * DetallePedido)
    
    /**
     * Un Pedido pertenece a un Cliente.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'idCliente', 'idCliente');
    }

    /**
     * Un Pedido tiene muchos DetallePedidos.
     */
    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'idPedido', 'idPedido');
    }

    // 4. Métodos de Negocio (UML)

    /**
     * Calcula el total sumando los subtotales de todos los detalles del pedido.
     */
    public function calcularTotal()
    {
        // Suma el campo 'subtotal' de todos los detalles relacionados
        $this->total = $this->detalles()->sum('subtotal');
        $this->save();
        return $this->total;
    }

    public function confirmarPedido()
    {
        $this->estado = 'completado';
        $this->save();
    }

    public function cancelarPedido()
    {
        $this->estado = 'cancelado';
        $this->save();
    }
}