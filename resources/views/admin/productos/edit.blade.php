@extends('layouts.app')

@section('title', 'Admin | Editar Producto')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h1 style="color: #FFD700;">EDITAR PRODUCTO</h1>
        <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-light">VOLVER</a>
    </div>

    <div class="card shadow-lg" style="background-color: #1A1A1A; border: 1px solid #333;">
        <div class="card-body p-5">
            {{-- EL MÉTODO DEBE SER POST, PERO AGREGAMOS @method('PUT') --}}
            <form action="{{ route('admin.productos.update', $producto->idProducto) }}" method="POST" enctype="multipart/form-data">
                @csrf 
                @method('PUT')

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold" style="color: #B8860B;">NOMBRE DEL PRODUCTO</label>
                        <input type="text" name="nombreProducto" class="form-control custom-input" value="{{ $producto->nombreProducto }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold" style="color: #B8860B;">ARTISTA</label>
                        <select name="idArtista" class="form-select custom-input" required>
                            @foreach($artistas as $artista)
                                <option value="{{ $artista->idArtista }}" {{ $producto->idArtista == $artista->idArtista ? 'selected' : '' }}>
                                    {{ $artista->nombreArtistico }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold" style="color: #B8860B;">TIPO</label>
                        <select name="tipo" class="form-select custom-input" required>
                            <option value="Álbum" {{ $producto->tipo == 'Álbum' ? 'selected' : '' }}>Álbum</option>
                            <option value="Sencillo" {{ $producto->tipo == 'Sencillo' ? 'selected' : '' }}>Sencillo</option>
                            <option value="EP" {{ $producto->tipo == 'EP' ? 'selected' : '' }}>EP</option>
                            <option value="Merch" {{ $producto->tipo == 'Merch' ? 'selected' : '' }}>Merch</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold" style="color: #B8860B;">FORMATO</label>
                        <select name="formato" class="form-select custom-input" required>
                            <option value="Vinilo" {{ $producto->formato == 'Vinilo' ? 'selected' : '' }}>Vinilo</option>
                            <option value="CD" {{ $producto->formato == 'CD' ? 'selected' : '' }}>CD</option>
                            <option value="Digital" {{ $producto->formato == 'Digital' ? 'selected' : '' }}>Digital</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold" style="color: #B8860B;">GÉNERO</label>
                        <input type="text" name="género" class="form-control custom-input" value="{{ $producto->género }}" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold" style="color: #B8860B;">PRECIO ($)</label>
                        <input type="number" step="0.01" name="precio" class="form-control custom-input" value="{{ $producto->precio }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold" style="color: #B8860B;">STOCK</label>
                        <input type="number" name="stock" class="form-control custom-input" value="{{ $producto->stock }}" required>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label fw-bold" style="color: #B8860B;">CAMBIAR IMAGEN (Opcional)</label>
                    <input type="file" name="imagen" class="form-control custom-input mb-2">
                    @if($producto->ruta_imagen)
                        <small class="text-light">Imagen actual guardada.</small>
                    @endif
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">ACTUALIZAR PRODUCTO</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .custom-input { background-color: #000 !important; border: 1px solid #333 !important; color: #E0E0E0 !important; padding: 12px; }
    .custom-input:focus { border-color: #B8860B !important; color: #FFF !important; }
    select.custom-input option { background-color: #000; }
</style>
@endsection