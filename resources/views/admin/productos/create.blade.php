@extends('layouts.app')

@section('title', 'Admin | Nuevo Producto')

@section('content')
<div class="container py-5">
    
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 style="color: #FFD700; margin-bottom: 0;">NUEVO PRODUCTO</h1>
            <p class="text-light" style="font-family: 'Playfair Display', serif; font-style: italic;">Agrega un nuevo ítem al catálogo</p>
        </div>
        <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-light">
            VOLVER AL LISTADO
        </a>
    </div>

    {{-- Tarjeta del Formulario --}}
    <div class="card shadow-lg" style="background-color: #1A1A1A; border: 1px solid #333;">
        <div class="card-body p-5">

            {{-- IMPORTANTE: enctype="multipart/form-data" es obligatorio para subir imágenes --}}
            <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 

                {{-- Fila 1: Nombre y Artista --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="nombreProducto" class="form-label fw-bold" style="color: #B8860B;">NOMBRE DEL PRODUCTO</label>
                        <input type="text" name="nombreProducto" class="form-control custom-input" value="{{ old('nombreProducto') }}" placeholder="Ej: A Night at the Opera" required>
                        @error('nombreProducto') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="idArtista" class="form-label fw-bold" style="color: #B8860B;">ARTISTA</label>
                        <select name="idArtista" class="form-select custom-input" required>
                            <option value="" selected disabled>Selecciona un Artista...</option>
                            @foreach($artistas as $artista)
                                <option value="{{ $artista->idArtista }}" {{ old('idArtista') == $artista->idArtista ? 'selected' : '' }}>
                                    {{ $artista->nombreArtistico }}
                                </option>
                            @endforeach
                        </select>
                        @error('idArtista') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                {{-- Fila 2: Tipo, Formato y Género --}}
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label for="tipo" class="form-label fw-bold" style="color: #B8860B;">TIPO</label>
                        <select name="tipo" class="form-select custom-input" required>
                            <option value="Álbum">Álbum</option>
                            <option value="Sencillo">Sencillo</option>
                            <option value="EP">EP</option>
                            <option value="Merch">Merch / Ropa</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="formato" class="form-label fw-bold" style="color: #B8860B;">FORMATO</label>
                        <select name="formato" class="form-select custom-input" required>
                            <option value="Vinilo">Vinilo (Físico)</option>
                            <option value="CD">CD (Físico)</option>
                            <option value="Digital">Digital</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="género" class="form-label fw-bold" style="color: #B8860B;">GÉNERO</label>
                        <input type="text" name="género" class="form-control custom-input" value="{{ old('género') }}" placeholder="Ej: Rock, Pop, Jazz" required>
                    </div>
                </div>

                {{-- Fila 3: Precio y Stock --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="precio" class="form-label fw-bold" style="color: #B8860B;">PRECIO ($)</label>
                        <input type="number" step="0.01" name="precio" class="form-control custom-input" value="{{ old('precio') }}" placeholder="0.00" required>
                        @error('precio') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="stock" class="form-label fw-bold" style="color: #B8860B;">STOCK DISPONIBLE</label>
                        <input type="number" name="stock" class="form-control custom-input" value="{{ old('stock') }}" placeholder="0" required>
                    </div>
                </div>

                {{-- Fila 4: Carga de Imagen --}}
                <div class="mb-5">
                    <label for="imagen" class="form-label fw-bold" style="color: #B8860B;">IMAGEN DE PORTADA</label>
                    <div class="p-4 text-center" style="border: 2px dashed #444; border-radius: 6px; background-color: #000;">
                        <input type="file" name="imagen" class="form-control custom-input mb-2" accept="image/*">
                        <small class="text-light">Formatos permitidos: JPG, PNG, WEBP. Máx 2MB.</small>
                    </div>
                    @error('imagen') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Botones de Acción --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg" style="letter-spacing: 2px;">GUARDAR PRODUCTO</button>
                    <a href="{{ route('admin.productos.index') }}" class="btn btn-link text-decoration-none text-light">CANCELAR</a>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- Estilos CSS locales para forzar el modo oscuro en los inputs --}}
<style>
    .custom-input {
        background-color: #000000 !important;
        border: 1px solid #333 !important;
        color: #E0E0E0 !important;
        padding: 12px;
    }
    .custom-input:focus {
        background-color: #111 !important;
        border-color: #B8860B !important; /* Borde dorado al hacer click */
        color: #FFF !important;
        box-shadow: 0 0 5px rgba(184, 134, 11, 0.5) !important;
    }
    /* Arreglo para el select */
    select.custom-input option {
        background-color: #000;
        color: #FFF;
    }
    /* Placeholder color */
    ::placeholder {
        color: #555 !important;
    }
</style>
@endsection