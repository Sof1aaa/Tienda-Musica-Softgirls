@extends('layouts.app')

@section('title', 'Admin | Gestión de Productos')

@section('content')
<div class="container py-4">
    
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 style="color: #FFD700; margin-bottom: 0;">GESTIÓN DE PRODUCTOS</h1>
        
        <div class="d-flex gap-2">
            <a href="{{ route('admin.artistas.index') }}" class="btn btn-outline-light" title="Ver y Crear Artistas">
                ARTISTAS
            </a>
            <a href="{{ route('admin.productos.create') }}" class="btn btn-primary" style="font-weight: bold;">
                + NUEVO PRODUCTO
            </a>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card p-3 shadow-lg" style="background-color: #1A1A1A; border: 1px solid #333;">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        {{-- 1. Se eliminó la columna ID --}}
                        <th style="color: #B8860B;">PRODUCTO</th>
                        <th style="color: #B8860B;">ARTISTA</th>
                        <th style="color: #B8860B;">PRECIO</th>
                        <th style="color: #B8860B;">STOCK</th>
                        <th style="color: #B8860B;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $producto)
                        <tr>
                            {{-- 2. Se eliminó la celda del ID --}}
                            <td class="fw-bold">{{ $producto->nombreProducto }}</td>
                            <td>
                                @if($producto->artista)
                                    <span style="color: #E0E0E0;">{{ $producto->artista->nombreArtistico }}</span>
                                @else
                                    <span class="text-light fst-italic">Sin Artista</span>
                                @endif
                            </td>
                            <td>${{ number_format($producto->precio, 2) }}</td>
                            <td>
                                <span class="badge {{ $producto->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $producto->stock }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    {{-- Editar --}}
                                    <a href="{{ route('admin.productos.edit', $producto->idProducto) }}" class="btn btn-sm btn-outline-light">
                                        Editar
                                    </a>

                                    {{-- Borrar (Formulario DELETE) --}}
                                    <form action="{{ route('admin.productos.destroy', $producto->idProducto) }}" method="POST" onsubmit="return confirm('¿Estás seguro de borrar este producto?');">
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
                            {{-- 3. Ajustado colspan a 5 --}}
                            <td colspan="5" class="text-center py-5 text-light">
                                No hay productos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection