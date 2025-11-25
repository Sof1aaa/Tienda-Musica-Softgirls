@extends('layouts.app')

@section('title', 'Admin | Nuevo Artista')

@section('content')
<div class="container py-5">
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 style="color: #FFD700;">NUEVO ARTISTA</h1>
                <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-light">
                    VOLVER A PRODUCTOS
                </a>
            </div>

            <div class="card shadow-lg" style="background-color: #1A1A1A; border: 1px solid #333;">
                <div class="card-body p-5">
                    
                    {{-- 👇👇👇 ¡AQUÍ ESTÁ LA SOLUCIÓN! 👇👇👇 --}}
                    {{-- Fíjate que agregué: enctype="multipart/form-data" --}}
                    <form action="{{ route('admin.artistas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf 

                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #B8860B;">NOMBRE ARTÍSTICO</label>
                            <input type="text" name="nombreArtistico" class="form-control custom-input" placeholder="Ej: Queen" required>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #B8860B;">GÉNERO PRINCIPAL</label>
                                <input type="text" name="géneroPrincipal" class="form-control custom-input" placeholder="Ej: Rock" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #B8860B;">PAÍS DE ORIGEN</label>
                                <input type="text" name="paísOrigen" class="form-control custom-input" placeholder="Ej: Reino Unido" required>
                            </div>
                        </div>

                        {{-- CAMPO DE IMAGEN --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #B8860B;">FOTO DEL ARTISTA</label>
                            <input type="file" name="imagen" class="form-control custom-input" accept="image/*">
                            <small class="text-light d-block mt-1" style="color: #999 !important;">Se recomienda una imagen cuadrada o vertical.</small>
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-bold" style="color: #B8860B;">BIOGRAFÍA</label>
                            <textarea name="descripción" class="form-control custom-input" rows="4" placeholder="Breve descripción..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">GUARDAR ARTISTA</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-input {
        background-color: #000000 !important;
        border: 1px solid #333 !important;
        color: #E0E0E0 !important;
        padding: 12px;
    }
    .custom-input:focus {
        border-color: #B8860B !important;
        color: #FFF !important;
    }
</style>
@endsection