@extends('layouts.app')

@section('title', 'Catálogo Completo | Harmony Music Store')

@section('content')
<div class="container py-5">

    {{-- Encabezado y Buscador --}}
    <div class="row mb-5 align-items-center">
        <div class="col-md-6">
            <h1 style="color: #FFD700; font-family: 'Playfair Display', serif;">CATÁLOGO</h1>
            <p class="text-light">Explora nuestra colección completa de vinilos y merch.</p>
        </div>
        <div class="col-md-6">
            <form action="{{ route('catalogo.buscar') }}" method="GET" class="d-flex">
                <input type="text" name="q" class="form-control me-2 custom-input" placeholder="Buscar por artista, álbum o género..." value="{{ $busqueda ?? '' }}">
                <button type="submit" class="btn btn-primary">BUSCAR</button>
            </form>
        </div>
    </div>

    {{-- Cuadrícula de Productos --}}
    <div class="row">
        @forelse($productos as $producto)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm" style="background-color: #1A1A1A; border: 1px solid #333; transition: transform 0.3s;">
                    
                    {{-- Imagen del Producto (Linkeada al detalle) --}}
                    <a href="{{ route('producto.show', $producto->idProducto) }}" style="text-decoration: none;">
                        <div style="height: 250px; overflow: hidden; border-bottom: 1px solid #333;">
                            @if($producto->ruta_imagen)
                                <img src="{{ asset('storage/' . $producto->ruta_imagen) }}" alt="{{ $producto->nombreProducto }}" class="card-img-top" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-dark text-light">
                                    <span>Sin Imagen</span>
                                </div>
                            @endif
                        </div>
                    </a>

                    <div class="card-body d-flex flex-column">
                        {{-- Artista (Pequeño y dorado) --}}
                        <small class="text-uppercase fw-bold mb-1" style="color: #B8860B; letter-spacing: 1px;">
                            {{ $producto->artista->nombreArtistico ?? 'Varios' }}
                        </small>

                        {{-- Título del Producto --}}
                        <h5 class="card-title text-white mb-3">
                            <a href="{{ route('producto.show', $producto->idProducto) }}" class="text-decoration-none text-white">
                                {{ $producto->nombreProducto }}
                            </a>
                        </h5>

                        {{-- Precio y Botón (Al fondo) --}}
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fs-5 fw-bold text-light">${{ number_format($producto->precio, 2) }}</span>
                            
                            <a href="{{ route('producto.show', $producto->idProducto) }}" class="btn btn-sm btn-outline-light">
                                Ver Detalle
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h3 class="text-light">No se encontraron productos.</h3>
                <p class="text-light">Intenta con otra búsqueda o revisa más tarde.</p>
                <a href="{{ route('catalogo.index') }}" class="btn btn-outline-warning mt-3">Ver Todo</a>
            </div>
        @endforelse
    </div>
</div>

{{-- Estilo para el hover de las cards --}}
<style>
    .card:hover {
        transform: translateY(-5px);
        border-color: #B8860B !important;
    }
    .custom-input {
        background-color: #000 !important;
        border: 1px solid #333 !important;
        color: #FFF !important;
    }
    .custom-input::placeholder {
        color: #666 !important;
    }
</style>
@endsection