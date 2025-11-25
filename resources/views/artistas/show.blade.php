@extends('layouts.app')

@section('title', $artista->nombreArtistico . ' | Harmony Music Store')

@section('content')
<div class="container py-5">
    
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: #B8860B; text-decoration: none;">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: #999;">Artistas</li>
            <li class="breadcrumb-item active" aria-current="page" style="color: #FFF;">{{ $artista->nombreArtistico }}</li>
        </ol>
    </nav>

    {{-- Encabezado del Artista --}}
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="p-5 rounded shadow-lg text-center position-relative overflow-hidden" style="background-color: #1A1A1A; border: 1px solid #333;">
                {{-- Decoración de fondo sutil --}}
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle, rgba(184,134,11,0.1) 0%, rgba(0,0,0,0) 70%); pointer-events: none;"></div>
                
                <h1 class="display-3 fw-bold mb-3" style="color: #FFD700; font-family: 'Playfair Display', serif; position: relative;">
                    {{ $artista->nombreArtistico }}
                </h1>
                
                <div class="d-flex justify-content-center gap-3 mb-4 position-relative">
                    <span class="badge bg-dark border border-secondary text-light px-3 py-2">{{ $artista->géneroPrincipal }}</span>
                    <span class="badge bg-dark border border-secondary text-light px-3 py-2">📍 {{ $artista->paísOrigen }}</span>
                </div>

                <div class="row justify-content-center position-relative">
                    <div class="col-lg-8">
                        <p class="lead" style="color: #E0E0E0; font-size: 1.1rem; line-height: 1.8;">
                            {{ $artista->descripción ?? 'No hay biografía disponible para este artista.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sección Discografía --}}
    <div class="row">
        <div class="col-12 mb-4">
            <h2 class="text-uppercase" style="color: #FFF; border-left: 5px solid #B8860B; padding-left: 15px;">
                Discografía y Merch
            </h2>
        </div>

        {{-- Grid de Productos del Artista --}}
        @forelse($artista->productos as $producto)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm" style="background-color: #1A1A1A; border: 1px solid #333; transition: transform 0.3s;">
                    
                    {{-- Imagen --}}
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

                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title mb-2">
                            <a href="{{ route('producto.show', $producto->idProducto) }}" class="text-decoration-none text-white">
                                {{ $producto->nombreProducto }}
                            </a>
                        </h5>
                        <p class="text-light small mb-3">{{ $producto->tipo }} • {{ $producto->formato }}</p>

                        <div class="mt-auto">
                            <span class="d-block fs-5 fw-bold text-warning mb-3">
                                ${{ number_format($producto->precio, 2) }}
                            </span>
                            <a href="{{ route('producto.show', $producto->idProducto) }}" class="btn btn-outline-light w-100 btn-sm">
                                Ver Detalle
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <p class="text-light fs-5">Este artista aún no tiene productos registrados en la tienda.</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
        border-color: #B8860B !important;
    }
</style>
@endsection