<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\OfertaController;
use App\Http\Controllers\ArtistaController;

// ==========================================
// 1. RUTAS PÚBLICAS (ACCESO LIBRE)
// ==========================================

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autenticación
Route::get('/login', [ClienteController::class, 'mostrarFormularioLogin'])->name('login.form');
Route::post('/login', [ClienteController::class, 'iniciarSesion'])->name('login.submit');
Route::get('/registro', [ClienteController::class, 'mostrarFormularioRegistro'])->name('registro.form');
Route::post('/registro', [ClienteController::class, 'registrarCliente'])->name('registro.submit');
Route::post('/logout', [ClienteController::class, 'logout'])->name('logout');

// Catálogo
Route::get('/catalogo', [ProductoController::class, 'index'])->name('catalogo.index');
Route::get('/producto/{id}', [ProductoController::class, 'show'])->name('producto.show');
Route::get('/catalogo/buscar', [ProductoController::class, 'buscar'])->name('catalogo.buscar');
Route::get('/ofertas', [OfertaController::class, 'index'])->name('ofertas.index');

// Carrito (Público para ver y agregar)
Route::get('/carrito', [PedidoController::class, 'verCarrito'])->name('carrito.ver');
Route::post('/carrito/agregar/{idProducto}', [PedidoController::class, 'agregarAlCarrito'])->name('carrito.agregar');
Route::get('/catalogo', [ProductoController::class, 'index'])->name('catalogo.index');
Route::get('/artista/{id}', [ArtistaController::class, 'show'])->name('artistas.show');
// ==========================================
// 2. RUTAS PROTEGIDAS (SOLO CLIENTES LOGUEADOS)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Ver historial de pedidos
    Route::get('/perfil/pedidos', [ClienteController::class, 'verPedidos'])->name('perfil.pedidos');
    
    // 👇 ESTA ES LA RUTA CRÍTICA QUE FALTABA 👇
    Route::post('/pedido/finalizar', [PedidoController::class, 'finalizarPedido'])->name('pedido.finalizar');
});


// ==========================================
// 3. RUTAS DE ADMINISTRADOR
// ==========================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        // Gestión de Productos
        Route::get('/productos', [ProductoController::class, 'adminIndex'])->name('productos.index');
        Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create');
        Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
        Route::get('/productos/{id}/editar', [ProductoController::class, 'edit'])->name('productos.edit');
        Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
        Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');

        // Gestión de Artistas
        Route::resource('artistas', ArtistaController::class)->except(['show']);
}); 