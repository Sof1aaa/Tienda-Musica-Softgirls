@extends('layouts.app') 

@section('title', 'Harmony Music Store | Home')

@section('content')
    
    <!-- BANNER PRINCIPAL -->
    <section class="hero-banner p-5 mb-5 text-center" style="background-color: #222222; border-radius: 10px;">
        <h1 class="display-4 mb-3" style="color: #FFD700;">DONDE LA MÚSICA NUNCA SE DETIENE</h1>
        <p class="lead" style="color: #E0E0E0;">CDs, Vinilos y Merch oficial.</p>
        <a href="{{ route('catalogo.index') }}" class="btn btn-primary btn-lg mt-4">VER CATÁLOGO COMPLETO</a>
    </section>

    <!-- CARRUSEL DE ARTISTAS -->
<section class="slider-artistas mb-5">
        <h2 class="text-center mb-4" style="color: #FFD700; border-bottom: 2px solid #333; padding-bottom: 10px;">ARTISTAS EN TENDENCIA</h2>
        
        <div id="artistaCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @php $slideCount = 0; @endphp
                @foreach ($artistasCarrusel->chunk(3) as $slide)
                    <div class="carousel-item {{ $slideCount == 0 ? 'active' : '' }}">
                        <div class="row justify-content-center">
                            @foreach ($slide as $artista)
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100 shadow-sm text-center" style="background-color: #1A1A1A; border: 1px solid #333; transition: transform 0.3s;">
                                        
                                        <div class="card-body d-flex flex-column align-items-center p-4">
                                            
                                            <div class="rounded-circle mb-3 d-flex align-items-center justify-content-center" 
                                                 style="width: 120px; height: 120px; background-color: #000; border: 2px solid #B8860B; overflow: hidden;">
                                                
                                                @if($artista->ruta_imagen)
                                                    <img src="{{ asset('storage/' . $artista->ruta_imagen) }}" 
                                                         alt="{{ $artista->nombreArtistico }}" 
                                                         style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <span style="font-size: 3rem; color: #666;">🎤</span>
                                                @endif
                                            </div>

                                            <h3 class="card-title h4 text-white mb-1">{{ $artista->nombreArtistico }}</h3>
                                            <p class="card-text small text-uppercase mb-3" style="color: #B8860B; letter-spacing: 1px;">
                                                {{ $artista->géneroPrincipal }}
                                            </p>
                                            
                                            <div class="mt-auto w-100">
                                                <a href="{{ route('artistas.show', $artista->idArtista) }}" class="btn btn-outline-light btn-sm w-75">
                                                    Ver Colección
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @php $slideCount++; @endphp
                @endforeach
                
                @empty($artistasCarrusel)
                    <div class="carousel-item active p-5">
                        <p class="text-center text-light">Aún no hay artistas destacados disponibles.</p>
                    </div>
                @endempty
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#artistaCarousel" data-bs-slide="prev" style="width: 5%;">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#artistaCarousel" data-bs-slide="next" style="width: 5%;">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </section>

    <!-- BANNER OFERTAS -->
    <section class="banner-ofertas my-5 p-5 text-center" style="background-color: #B8860B; color: #000000; border-radius: 10px;">
        <h2 class="display-5" style="color: #000000;">OFERTAS DE LA SEMANA</h2>
        <p class="fs-5">Artículos con descuento de hasta 40%. La música que amas, al mejor precio.</p>
        <a href="{{ route('ofertas.index') }}" class="btn btn-light btn-lg mt-3" style="font-weight: 700;">EXPLORAR OFERTAS</a>
    </section>

    <!-- SECCIÓN LO MÁS VENDIDO (MODIFICADA CON IMÁGENES) -->
    <section class="mas-vendido py-5">
        <h2 class="text-center mb-4" style="color: #FFD700; border-bottom: 2px solid #333; padding-bottom: 10px;">LO MÁS VENDIDO</h2>
        
        <div class="row g-4">
            @forelse ($masVendido as $producto)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm" style="background-color: #1A1A1A; border: 1px solid #333; overflow: hidden; transition: transform 0.3s;">
                        
                        <div style="height: 300px; overflow: hidden; border-bottom: 1px solid #333; position: relative;">
                            @if($producto->ruta_imagen)
                                <img src="{{ asset('storage/' . $producto->ruta_imagen) }}" 
                                     alt="{{ $producto->nombreProducto }}" 
                                     class="card-img-top" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 bg-dark text-light">
                                    <span style="color: #666;">Sin Imagen</span>
                                </div>
                            @endif
                            
                            <span class="position-absolute top-0 end-0 bg-warning text-dark fw-bold px-3 py-1 m-2 rounded-pill">
                                ${{ number_format($producto->precio, 2) }}
                            </span>
                        </div>

                        <div class="card-body text-center d-flex flex-column p-4">
                            <h5 class="card-title text-white mb-1" style="font-family: 'Playfair Display', serif; font-size: 1.3rem;">
                                {{ $producto->nombreProducto }}
                            </h5>
                            <p class="card-text small text-uppercase mb-3" style="color: #B8860B; letter-spacing: 1px;">
                                {{ $producto->artista->nombreArtistico ?? 'Sin Artista' }}
                            </p>
                            
                            <div class="mt-auto">
                                <a href="{{ route('producto.show', $producto->idProducto) }}" class="btn btn-outline-light w-100 text-uppercase" style="border-color: #444;">
                                    Ver Detalle
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-light w-100 py-5">Aún no hay productos destacados.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- GALERÍA DE ARTISTAS -->
    <section class="galeria-artistas py-5">
        <h2 class="text-center mb-4" style="color: #FFD700; border-bottom: 2px solid #333; padding-bottom: 10px;">EXPLORA POR ARTISTA</h2>
        <div class="productos-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            @forelse ($artistasGaleria as $artista)
                <div class="card p-3 text-center h-100" style="background-color: #000000; border: 1px solid #444; transition: transform 0.2s;">
                    <a href="{{ route('catalogo.index', ['artista_id' => $artista->idArtista]) }}" style="text-decoration: none; color: #E0E0E0; display: block; height: 100%;">
                        <h4 class="card-title" style="color: #FFD700; margin: 0;">{{ $artista->nombreArtistico }}</h4>
                        <p class="card-text text-light" style="font-size: 0.8em; margin-top: 5px;">VER COLECCIÓN</p>
                    </a>
                </div>
            @empty
                <p class="text-center text-light">No hay artistas para mostrar.</p>
            @endforelse
        </div>
    </section>

    <!-- OPINIONES -->
    <section class="carrusel-opiniones py-5 mb-5" style="background-color: #222222; border-radius: 10px;">
        <h2 class="text-center mb-4" style="color: #FFD700;">LO QUE DICEN NUESTROS CLIENTES</h2>
        
        <div id="opinionCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($opiniones->chunk(1) as $slide)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <div class="d-flex justify-content-center">
                            <div class="card p-4 w-75 w-md-50 text-center" style="background-color: #1A1A1A; border: none;">
                                @foreach ($slide as $opinion)
                                    <div class="text-center">
                                        <p class="fw-bold" style="color: gold; font-size: 1.1em; margin-bottom: 10px;">VALORACIÓN: {{ $opinion->estrellas }}/5</p>
                                        <p class="fs-5 fst-italic" style="color: #E0E0E0;">"{{ $opinion->reseña }}"</p>
                                        <p class="text-end fw-bold" style="color: #B8860B;">- {{ $opinion->autor }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#opinionCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#opinionCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </section>

@endsection