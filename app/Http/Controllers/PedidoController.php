<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Importante para transacciones

class PedidoController extends Controller
{

    public function verCarrito()
    {
        $carrito = session()->get('carrito', []);
        return view('catalogo.carrito', compact('carrito'));
    }

    public function agregarAlCarrito(Request $request, $idProducto)
    {
        $producto = Producto::findOrFail($idProducto);
        $carrito = session()->get('carrito', []);

        // Si el producto ya está, aumentamos cantidad
        if(isset($carrito[$idProducto])) {
            $carrito[$idProducto]['cantidad']++;
        } else {
            // Si no, lo agregamos
            $carrito[$idProducto] = [
                'nombre' => $producto->nombreProducto,
                'precio' => $producto->precio,
                'cantidad' => 1,
                'idProducto' => $idProducto
            ];
        }

        session()->put('carrito', $carrito);
        return redirect()->back()->with('success', 'Producto agregado al carrito');
    }

    public function finalizarPedido(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login.form');
        }

        $carrito = session()->get('carrito');
        
        if (!$carrito) {
            return redirect()->route('catalogo.index')->with('error', 'Tu carrito está vacío.');
        }

        DB::beginTransaction();

        try {
            $total = 0;
            
            foreach($carrito as $item) {
                $total += $item['precio'] * $item['cantidad'];
            }

            $pedido = Pedido::create([
                'idCliente' => Auth::id(),
                'fechaPedido' => now(),
                'total' => $total,
                'métodoPago' => $request->input('metodo_pago', 'Tarjeta'), // Viene del form
                'estado' => 'Completado', // O 'Pendiente'
            ]);

            foreach($carrito as $id => $item) {
                $producto = Producto::find($id);

                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("No hay suficiente stock para: " . $producto->nombreProducto);
                }

                DetallePedido::create([
                    'idPedido' => $pedido->idPedido,
                    'idProducto' => $id,
                    'cantidad' => $item['cantidad'],
                    'subtotal' => $item['precio'] * $item['cantidad']
                ]);

                $producto->decrement('stock', $item['cantidad']);
            }

            DB::commit();

            session()->forget('carrito');

            return redirect()->route('perfil.pedidos')
                             ->with('success', '¡Compra realizada con éxito! Gracias por tu pedido.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al procesar el pedido: ' . $e->getMessage());
        }
    }
}