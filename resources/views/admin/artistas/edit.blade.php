@extends('layouts.app')

@section('title', 'Admin | Editar Artista')

@section('content')
<div class="container py-5">
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Encabezado --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 style="color: #FFD700;">EDITAR ARTISTA</h1>
                
                {{-- Botón VOLVER (Te regresa a la tabla de productos/artistas) --}}
                <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-light">
                    VOLVER A PRODUCTOS
                </a>
            </div>

            <div class="card shadow-lg" style="background-color: #1A1A1A; border: 1px solid #333;">
                <div class="card-body p-5">
                    {{-- Formulario PUT para actualizar --}}
                    <form action="{{ route('admin.artistas.update', $artista->idArtista) }}" method="POST">
                        @csrf 
                        @method('PUT') {{-- ¡Importante para editar! --}}

                        {{-- Nombre --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #B8860B;">NOMBRE ARTÍSTICO</label>
                            <input type="text" name="nombreArtistico" class="form-control custom-input" value="{{ $artista->nombreArtistico }}" required>
                        </div>

                        {{-- Género y País --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #B8860B;">GÉNERO PRINCIPAL</label>
                                <input type="text" name="géneroPrincipal" class="form-control custom-input" value="{{ $artista->géneroPrincipal }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" style="color: #B8860B;">PAÍS DE ORIGEN</label>
                                <input type="text" name="paísOrigen" class="form-control custom-input" value="{{ $artista->paísOrigen }}" required>
                            </div>
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-5">
                            <label class="form-label fw-bold" style="color: #B8860B;">BIOGRAFÍA / DESCRIPCIÓN</label>
                            <textarea name="descripción" class="form-control custom-input" rows="4">{{ $artista->descripción }}</textarea>
                        </div>
                         <div class="mb-4">
                            <label class="form-label fw-bold" style="color: #B8860B;">FOTO DEL ARTISTA</label>
                            <input type="file" name="imagen" class="form-control custom-input" accept="image/*">
                            <small class="text-light d-block mt-1" style="color: #999 !important;">Se recomienda una imagen cuadrada o vertical.</small>
                        </div>
                        {{-- Botón Guardar --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">ACTUALIZAR ARTISTA</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Estilos para inputs oscuros --}}
<style>
    .custom-input {
        background-color: #000000 !important;
        border: 1px solid #333 !important;
        color: #E0E0E0 !important;
        padding: 12px;
    }
    .custom-input:focus {
        border-color: #B8860B !important;
        box-shadow: 0 0 5px rgba(184, 134, 11, 0.5) !important;
        color: #FFF !important;
    }
</style>
@endsection