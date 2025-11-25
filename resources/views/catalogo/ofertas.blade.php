@extends('layouts.app')

@section('title', 'Ofertas Especiales | Harmony Music Store')

@section('content')
<div class="container py-5">

    {{-- Encabezado de Ofertas --}}
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color: #FFD700; font-family: 'Playfair Display', serif;">OFERTAS EXCLUSIVAS</h1>
        <p class="text-light fs-5">Aprovecha descuentos por tiempo limitado en vinilos seleccionados.</p>
    </div>

    {{-- Grid de Ofertas --}}
    <div class="row g-4">
        @forelse($productosOferta as $producto)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm position-relative" style="background-color: #1A1A1A; border: 1px solid #B8860B; overflow: hidden;">
                    
                    {{-- Etiqueta de Descuento (Simulada) --}}
                    <div class="position-absolute top-0 end-0 bg-danger text-white px-3 py-1 fw-bold" style="z-index: 10; border-bottom-left-radius: 8px;">
                        OFERTA
                    </div>

                    {{-- Imagen --}}
                    <div style="height: 300px; overflow: hidden; border-bottom: 1px solid #333;">
                        <a href="{{ route('producto.show', $producto->idProducto) }}">
                            @if($producto->ruta_imagen)
                                <img src="{{ asset('storage/' . $producto->ruta_imagen) }}" 
                                     alt="{{ $producto->nombreProducto }}" 
                                     class="card-img-top" 
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-dark text-light">
                                    <span>Sin Imagen</span>
                                </div>
                            @endif
                        </a>
                    </div>

                    <div class="card-body text-center p-4">
                        {{-- Artista --}}
                        <p class="text-uppercase mb-2" style="color: #999; font-size: 0.8rem; letter-spacing: 1px;">
                            {{ $producto->artista->nombreArtistico ?? 'Varios' }}
                        </p>

                        {{-- Título --}}
                        <h3 class="card-title text-white mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.5rem;">
                            <a href="{{ route('producto.show', $producto->idProducto) }}" class="text-decoration-none text-white">
                                {{ $producto->nombreProducto }}
                            </a>
                        </h3>

                        {{-- Precios (Anterior y Nuevo) --}}
                        <div class="mb-4">
                            {{-- Simulamos un precio anterior tachado (Solo visual, +20%) --}}
                            <span class="text-decoration-line-through me-2" style="color: #666; font-size: 1rem;">
                                ${{ number_format($producto->precio * 1.2, 2) }}
                            </span>
                            <span class="fw-bold fs-3" style="color: #FFD700;">
                                ${{ number_format($producto->precio, 2) }}
                            </span>
                        </div>

                        <a href="{{ route('producto.show', $producto->idProducto) }}" class="btn btn-outline-light w-100 text-uppercase">
                            Comprar Ahora
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h3 class="text-light">No hay ofertas disponibles en este momento.</h3>
                <a href="{{ route('catalogo.index') }}" class="btn btn-primary mt-3">Volver al Catálogo</a>
            </div>
        @endforelse
    </div>
</div>

<style>
    .card:hover img {
        transform: scale(1.05);
    }
    .card:hover {
        box-shadow: 0 0 15px rgba(184, 134, 11, 0.3) !important;
    }
</style>
@endsection