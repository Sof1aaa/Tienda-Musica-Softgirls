@extends('layouts.app')

@section('title', $producto->nombreProducto . ' | Harmony Music Store')

@section('content')
<div class="container py-5">
    
    {{-- Navegación rápida (Breadcrumb) --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: #B8860B; text-decoration: none;">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalogo.index') }}" style="color: #B8860B; text-decoration: none;">Catálogo</a></li>
            <li class="breadcrumb-item active" aria-current="page" style="color: #999;">{{ $producto->nombreProducto }}</li>
        </ol>
    </nav>

    <div class="row align-items-center">
        
        {{-- COLUMNA IZQUIERDA: Imagen del Producto --}}
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="card shadow-lg border-0" style="background-color: transparent;">
                @if($producto->ruta_imagen)
                    {{-- Si hay imagen subida --}}
                    <img src="{{ asset('storage/' . $producto->ruta_imagen) }}" 
                         alt="{{ $producto->nombreProducto }}" 
                         class="img-fluid rounded shadow" 
                         style="border: 1px solid #333; width: 100%; max-height: 500px; object-fit: cover;">
                @else
                    {{-- Imagen por defecto elegante si no hay foto --}}
                    <div class="d-flex align-items-center justify-content-center rounded" 
                         style="background-color: #1A1A1A; height: 500px; border: 1px solid #333;">
                        <span style="color: #333; font-size: 3rem;">NO IMAGEN</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- COLUMNA DERECHA: Información y Compra --}}
        <div class="col-md-6 ps-md-5">
            {{-- Artista --}}
            <h3 class="text-uppercase mb-2" style="font-family: 'Montserrat', sans-serif; color: #999; letter-spacing: 2px;">
                {{ $producto->artista->nombreArtistico ?? 'Artista Desconocido' }}
            </h3>

            {{-- Título del Producto --}}
            <h1 class="display-4 fw-bold mb-3" style="color: #FFD700; font-family: 'Playfair Display', serif;">
                {{ $producto->nombreProducto }}
            </h1>

            {{-- Precio --}}
            <p class="display-5 mb-4" style="color: #E0E0E0;">
                ${{ number_format($producto->precio, 2) }}
            </p>

            {{-- Detalles Técnicos (Grid) --}}
            <div class="row mb-4" style="background-color: #1A1A1A; padding: 20px; border-radius: 8px; border: 1px solid #333;">
                <div class="col-6 mb-3">
                    <span class="d-block text-light text-uppercase" style="font-size: 0.8rem;">Formato</span>
                    <span style="color: #FFF; font-weight: 500;">{{ $producto->formato }}</span>
                </div>
                <div class="col-6 mb-3">
                    <span class="d-block text-light text-uppercase" style="font-size: 0.8rem;">Género</span>
                    <span style="color: #FFF; font-weight: 500;">{{ $producto->género }}</span>
                </div>
                <div class="col-6">
                    <span class="d-block text-light text-uppercase" style="font-size: 0.8rem;">Tipo</span>
                    <span style="color: #FFF; font-weight: 500;">{{ $producto->tipo }}</span>
                </div>
                <div class="col-6">
                    <span class="d-block text-light text-uppercase" style="font-size: 0.8rem;">Disponibilidad</span>
                    @if($producto->stock > 0)
                        <span class="text-success fw-bold">En Stock ({{ $producto->stock }})</span>
                    @else
                        <span class="text-danger fw-bold">Agotado</span>
                    @endif
                </div>
            </div>

            {{-- Botón de Añadir al Carrito --}}
            @if($producto->stock > 0)
                <form action="{{ route('carrito.agregar', $producto->idProducto) }}" method="POST">
                    @csrf
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg py-3 text-uppercase" style="letter-spacing: 1px;">
                            Añadir al Carrito
                        </button>
                    </div>
                </form>
            @else
                <button class="btn btn-secondary btn-lg w-100 py-3 text-uppercase" disabled>
                    Producto No Disponible
                </button>
@endif

            <div class="mt-4" style="font-size: 0.9rem; color: #E0E0E0;">
                {{-- Usamos el color dorado #B8860B solo para los checkmarks ✓ --}}
                <p class="mb-1"><span style="color: #B8860B;">✓</span> Envío seguro garantizado.</p>
                <p class="mb-1"><span style="color: #B8860B;">✓</span> Devoluciones hasta 30 días.</p>
                <p><span style="color: #B8860B;">✓</span> Producto oficial de {{ $producto->artista->nombreArtistico ?? 'la tienda' }}.</p>
            </div>
        </div>
    </div>
</div>
@endsection