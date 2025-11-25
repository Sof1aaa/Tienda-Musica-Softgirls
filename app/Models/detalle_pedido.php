<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedidos';
    protected $primaryKey = 'idDetalle';
    public $timestamps = false; 

    protected $fillable = [
        'cantidad',
        'subtotal',
        'idPedido',
        'idProducto',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'idPedido', 'idPedido');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'idProducto', 'idProducto');
    }

    public function calcularSubtotal()
    {
        // Se debe cargar la información del producto antes de calcular
        $producto = $this->producto;
        
        if ($producto) {
            $this->subtotal = $producto->precio * $this->cantidad;
            $this->save();
            return $this->subtotal;
        }
        return 0.0;
    }
}