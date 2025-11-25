@extends('layouts.app')

@section('title', 'Mi Carrito | Harmony Music Store')

@section('content')
<div class="container py-5">
    <h1 class="mb-5" style="color: #FFD700; font-family: 'Playfair Display', serif;">MI CARRITO</h1>

    @if(session('success'))
        <div class="alert alert-success mb-4" style="background-color: #B8860B; border: none; color: #000;">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($carrito) || count($carrito) == 0)
        <div class="text-center py-5" style="border: 1px dashed #333; border-radius: 8px;">
            <h3 class="text-light mb-3">Tu carrito está vacío.</h3>
            <a href="{{ route('catalogo.index') }}" class="btn btn-outline-light btn-lg">
                EXPLORAR CATÁLOGO
            </a>
        </div>
    @else
        <div class="row">
            {{-- Columna Izquierda: Lista de Productos --}}
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm" style="background-color: #1A1A1A; border: 1px solid #333;">
                    <div class="card-body p-0">
                        <table class="table table-dark table-hover mb-0 align-middle">
                            <thead style="background-color: #000;">
                                <tr>
                                    <th class="py-3 ps-4" style="color: #B8860B;">PRODUCTO</th>
                                    <th class="py-3" style="color: #B8860B;">PRECIO</th>
                                    <th class="py-3" style="color: #B8860B;">CANTIDAD</th>
                                    <th class="py-3 text-end pe-4" style="color: #B8860B;">SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($carrito as $id => $item)
                                    @php 
                                        $subtotal = $item['precio'] * $item['cantidad']; 
                                        $total += $subtotal;
                                    @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                {{-- Si tuviéramos la imagen en la sesión, la pondríamos aquí. Por ahora solo nombre --}}
                                                <div class="ms-2">
                                                    <h5 class="mb-0 text-white" style="font-size: 1rem;">{{ $item['nombre'] }}</h5>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-light">${{ number_format($item['precio'], 2) }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $item['cantidad'] }}</span>
                                        </td>
                                        <td class="text-end pe-4 fw-bold text-warning">
                                            ${{ number_format($subtotal, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Columna Derecha: Resumen y Checkout --}}
            <div class="col-lg-4">
                <div class="card shadow-lg" style="background-color: #1A1A1A; border: 1px solid #B8860B;">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-4" style="color: #FFF; border-bottom: 1px solid #333; padding-bottom: 15px;">RESUMEN DEL PEDIDO</h4>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-light">Subtotal</span>
                            <span class="text-light fw-bold">${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-light">Envío</span>
                            <span class="text-success">Gratis</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4 pt-3" style="border-top: 1px solid #333;">
                            <span class="h4 text-white">TOTAL</span>
                            <span class="h4" style="color: #FFD700;">${{ number_format($total, 2) }}</span>
                        </div>

                        @auth
                            <form action="{{ route('pedido.finalizar') }}" method="POST">
                                @csrf
                                
                                <div class="mb-3">
                                    <label class="form-label text-light" style="font-size: 0.9rem;">MÉTODO DE PAGO</label>
                                    <select name="metodo_pago" class="form-select custom-input" required>
                                        <option value="Tarjeta de Crédito">Tarjeta de Crédito</option>
                                        <option value="PayPal">PayPal</option>
                                        <option value="Transferencia">Transferencia Bancaria</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="letter-spacing: 1px;">
                                    CONFIRMAR COMPRA
                                </button>
                            </form>
                        @else
                            <div class="alert alert-warning text-center" role="alert" style="background-color: #333; border-color: #B8860B; color: #FFF;">
                                <small>Debes iniciar sesión para completar tu compra.</small>
                            </div>
                            <a href="{{ route('login.form') }}" class="btn btn-outline-light w-100">INICIAR SESIÓN</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .custom-input {
        background-color: #000 !important;
        border: 1px solid #333 !important;
        color: #FFF !important;
    }
</style>
@endsection