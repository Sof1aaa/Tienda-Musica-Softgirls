<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'idCliente';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'contraseña', // En un entorno real, solo almacenarías el hash
        'dirección',
        'teléfono',
        'fechaRegistro',
    ];

    // Ocultar la contraseña al obtener el modelo (por seguridad)
    protected $hidden = [
        'contraseña',
    ];

    // 3. Relaciones (UML: Cliente 1 → * Pedido)
    
    /**
     * Un Cliente puede tener muchos Pedidos (verHistorialPedidos()).
     */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'idCliente', 'idCliente');
    }

    // 4. Métodos de Negocio (UML)

    public function registrar()
    {
        // Lógica de registro (Ej: guardar en DB)
    }

    public function iniciarSesion(string $correo, string $contraseña)
    {
        // Lógica de autenticación (Ej: verificar hash de contraseña)
    }

    public function realizarPedido(array $productos)
    {
        // Lógica para crear un nuevo pedido y detalles
    }


}