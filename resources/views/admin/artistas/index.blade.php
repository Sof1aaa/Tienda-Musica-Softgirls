@extends('layouts.app')

@section('title', 'Admin | Gestión de Artistas')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 style="color: #FFD700; margin-bottom: 0;">ARTISTAS</h1>
            <p class="text-light" style="font-family: 'Playfair Display', serif; font-style: italic;">Gestión del talento</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-light">
                VOLVER A PRODUCTOS
            </a>
            <a href="{{ route('admin.artistas.create') }}" class="btn btn-primary">
                + NUEVO ARTISTA
            </a>
        </div>
    </div>

    {{-- Mensajes de Éxito/Error --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card p-3 shadow-lg" style="background-color: #1A1A1A; border: 1px solid #333;">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        {{-- 1. Se eliminó la columna ID de aquí --}}
                        <th style="color: #B8860B;">FOTO</th>
                        <th style="color: #B8860B;">NOMBRE</th>
                        <th style="color: #B8860B;">GÉNERO</th>
                        <th style="color: #B8860B;">PAÍS</th>
                        <th style="color: #B8860B;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($artistas as $artista)
                        <tr>
                            {{-- 2. Se eliminó la celda del ID de aquí --}}
                            <td>
                                {{-- Mostrar Foto o Icono --}}
                                @if($artista->ruta_imagen)
                                    <img src="{{ asset('storage/' . $artista->ruta_imagen) }}" alt="Foto" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 1px solid #B8860B;">
                                @else
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <span>🎤</span>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-bold fs-5">{{ $artista->nombreArtistico }}</td>
                            <td><span class="badge bg-secondary">{{ $artista->géneroPrincipal }}</span></td>
                            <td>{{ $artista->paísOrigen }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    {{-- Botón Editar --}}
                                    <a href="{{ route('admin.artistas.edit', $artista->idArtista) }}" class="btn btn-sm btn-outline-light">
                                        Editar
                                    </a>

                                    {{-- Botón Borrar (FORMULARIO) --}}
                                    <form action="{{ route('admin.artistas.destroy', $artista->idArtista) }}" method="POST" onsubmit="return confirm('¡ALERTA! 🗑️\n\n¿Estás seguro de borrar a {{ $artista->nombreArtistico }}?\n\nEsto eliminará también TODOS sus productos y fotos asociadas permanentemente.');">
                                        @csrf
                                        @method('DELETE')
                                        
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Borrar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            {{-- 3. Cambiamos colspan a 5 porque hay una columna menos --}}
                            <td colspan="5" class="text-center py-5 text-light">
                                No hay artistas registrados. <br>
                                <a href="{{ route('admin.artistas.create') }}" class="text-decoration-none" style="color: #B8860B;">¡Registra al primero aquí!</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection