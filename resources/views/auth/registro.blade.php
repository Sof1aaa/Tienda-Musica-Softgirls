@extends('layouts.app')

@section('title', 'Crear Cuenta | Harmony Music Store')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-6">
        <div class="card p-4 shadow-lg" style="background-color: #1A1A1A; border: 1px solid #333;">
            <div class="card-body">
                <h2 class="text-center mb-4" style="color: #FFD700;">CREAR CUENTA</h2>
                <p class="text-center mb-4 text-light">Únete para acceder a ofertas exclusivas.</p>

                <form action="{{ route('registro.submit') }}" method="POST">
                    @csrf

                    {{-- Nombre --}}
                    <div class="mb-3">
                        <label for="name" class="form-label" style="color: #B8860B; font-weight: 500;">NOMBRE COMPLETO</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autofocus
                               style="background-color: #000; border: 1px solid #444; color: #E0E0E0;">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label" style="color: #B8860B; font-weight: 500;">CORREO ELECTRÓNICO</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required
                               style="background-color: #000; border: 1px solid #444; color: #E0E0E0;">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Contraseña y Confirmación (Row) --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label" style="color: #B8860B; font-weight: 500;">CONTRASEÑA</label>
                            <input type="password" class="form-control" id="password" name="password" required
                                   style="background-color: #000; border: 1px solid #444; color: #E0E0E0;">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="password_confirmation" class="form-label" style="color: #B8860B; font-weight: 500;">CONFIRMAR CONTRASEÑA</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required
                                   style="background-color: #000; border: 1px solid #444; color: #E0E0E0;">
                        </div>
                    </div>

                    {{-- Botón Submit --}}
                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-primary btn-lg" style="font-family: 'Montserrat', sans-serif; letter-spacing: 1px;">REGISTRARSE</button>
                    </div>

                    {{-- Enlace Login --}}
                    <div class="text-center mt-3">
                        <p style="color: #999;">¿Ya tienes una cuenta?</p>
                        <a href="{{ route('login.form') }}" style="color: #FFD700; text-decoration: none; font-weight: bold;">INICIA SESIÓN AQUÍ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection