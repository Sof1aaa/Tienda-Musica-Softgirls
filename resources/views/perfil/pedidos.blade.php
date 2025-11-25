@extends('layouts.app')

@section('title', 'Mis Pedidos | Harmony Music Store')

@section('content')
<div class="container py-5">
    
    <div class="row mb-5 align-items-end">
        <div class="col-md-8">
            <h1 style="color: #FFD700; font-family: 'Playfair Display', serif; margin-bottom: 0;">MI PERFIL</h1>
            <p class="text-light mt-2 mb-0" style="font-size: 1.1rem;">
                Hola, <span class="text-white fw-bold">{{ Auth::user()->name }}</span>. Aquí está tu historial de compras.
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger">CERRAR SESIÓN</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-5" style="background-color: #B8860B; border: none; color: #000;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Lista de Pedidos --}}
    @forelse($pedidos as $pedido)
        <div class="card mb-4 shadow-sm" style="background-color: #1A1A1A; border: 1px solid #333;">
            
            {{-- Encabezado del Pedido --}}
            <div class="card-header p-4 d-flex flex-wrap justify-content-between align-items-center" 
                 style="background-color: #000; border-bottom: 1px solid #333;">
                
                <div class="mb-2 mb-md-0">
                    <span class="d-block text-light text-uppercase" style="font-size: 0.8rem;">Fecha del Pedido</span>
                    <span class="text-white fw-bold">{{ \Carbon\Carbon::parse($pedido->fechaPedido)->format('d M, Y') }}</span>
                </div>
                
                <div class="mb-2 mb-md-0">
                    <span class="d-block text-light text-uppercase" style="font-size: 0.8rem;">Total</span>
                    <span class="text-warning fw-bold">${{ number_format($pedido->total, 2) }}</span>
                </div>
                
                <div class="mb-2 mb-md-0">
                    <span class="d-block text-light text-uppercase" style="font-size: 0.8rem;">Método de Pago</span>
                    <span class="text-white">{{ $pedido->métodoPago }}</span>
                </div>

                <div>
                    <span class="badge {{ $pedido->estado == 'Completado' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2">
                        {{ $pedido->estado }}
                    </span>
                </div>
            </div>

            {{-- Cuerpo con los detalles (Productos) --}}
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <tbody>
                            @foreach($pedido->detalles as $detalle)
                                <tr>
                                    <td class="ps-4" style="width: 80px;">
                                        {{-- Miniatura del producto --}}
                                        @if($detalle->producto && $detalle->producto->ruta_imagen)
                                            <img src="{{ asset('storage/' . $detalle->producto->ruta_imagen) }}" 
                                                 alt="Cover" 
                                                 class="rounded"
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <small>N/A</small>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($detalle->producto)
                                            <span class="d-block text-white fw-bold">{{ $detalle->producto->nombreProducto }}</span>
                                            <span class="text-light small">{{ $detalle->producto->artista->nombreArtistico ?? 'Artista' }}</span>
                                        @else
                                            <span class="text-light fst-italic">Producto Eliminado</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="text-light">x{{ $detalle->cantidad }}</span>
                                    </td>
                                    <td class="text-end pe-4 text-light">
                                        ${{ number_format($detalle->subtotal, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5" style="border: 1px dashed #333; border-radius: 8px;">
            <h3 class="text-light mb-3">Aún no has realizado ningún pedido.</h3>
            <p class="text-light mb-4">¡Nuestros productos te están esperando!</p>
            <a href="{{ route('catalogo.index') }}" class="btn btn-primary btn-lg">
                IR AL CATÁLOGO
            </a>
        </div>
    @endforelse

</div>
@endsection