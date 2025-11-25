@extends('layouts.app')

@section('title', 'Iniciar Sesión | Harmony Music Store')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5">
        <div class="card p-4 shadow-lg" style="background-color: #1A1A1A; border: 1px solid #333;">
            <div class="card-body">
                <h2 class="text-center mb-4" style="color: #FFD700;">INICIAR SESIÓN</h2>
                
                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf
                    
                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label" style="color: #B8860B; font-weight: 500;">CORREO ELECTRÓNICO</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus
                               style="background-color: #000; border: 1px solid #444; color: #E0E0E0;">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Contraseña --}}
                    <div class="mb-4">
                        <label for="password" class="form-label" style="color: #B8860B; font-weight: 500;">CONTRASEÑA</label>
                        <input type="password" class="form-control" id="password" name="password" required
                               style="background-color: #000; border: 1px solid #444; color: #E0E0E0;">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Botón Submit --}}
                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-primary btn-lg" style="font-family: 'Montserrat', sans-serif; letter-spacing: 1px;">ENTRAR</button>
                    </div>

                    {{-- Enlace Registro --}}
                    <div class="text-center mt-3">
                        <p style="color: #999;">¿No tienes una cuenta?</p>
                        <a href="{{ route('registro.form') }}" style="color: #FFD700; text-decoration: none; font-weight: bold;">REGÍSTRATE AQUÍ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection