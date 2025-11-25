@extends('layouts.app')

@section('title', 'Contacto | Harmony Music Store')

@section('content')
<div class="container py-5">
    
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color: #FFD700; font-family: 'Playfair Display', serif;">CONTÁCTANOS</h1>
        <p class="text-light fs-5">Estamos aquí para ayudarte a encontrar el sonido perfecto.</p>
    </div>

    <div class="row g-5">
        
        {{-- Columna Izquierda: Información --}}
        <div class="col-lg-5">
            <div class="p-4 h-100 rounded shadow-sm" style="background-color: #1A1A1A; border: 1px solid #333;">
                <h3 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Información de la Tienda</h3>
                
                <div class="mb-4">
                    <h5 class="text-uppercase" style="color: #B8860B; letter-spacing: 1px;">Ubicación</h5>
                    <p class="text-light mb-0">Calle de la Música 123, Distrito Sonoro</p>
                    <p class="text-light">Ciudad Melodía, CP 10101</p>
                </div>

                <div class="mb-4">
                    <h5 class="text-uppercase" style="color: #B8860B; letter-spacing: 1px;">Horario de Atención</h5>
                    <p class="text-light mb-0">Lunes a Viernes: 10:00 AM - 8:00 PM</p>
                    <p class="text-light">Sábados: 11:00 AM - 6:00 PM</p>
                </div>

                <div class="mb-4">
                    <h5 class="text-uppercase" style="color: #B8860B; letter-spacing: 1px;">Contacto Directo</h5>
                    <p class="text-light mb-0">Email: <a href="mailto:contacto@harmony.com" class="text-decoration-none text-white">contacto@harmony.com</a></p>
                    <p class="text-light">Teléfono: +1 (555) 123-4567</p>
                </div>

                {{-- Redes Sociales (Iconos simulados con texto) --}}
                <div class="mt-5">
                    <a href="#" class="text-white me-3 text-decoration-none">INSTAGRAM</a>
                    <a href="#" class="text-white me-3 text-decoration-none">FACEBOOK</a>
                    <a href="#" class="text-white text-decoration-none">TWITTER</a>
                </div>
            </div>
        </div>

        {{-- Columna Derecha: Formulario --}}
        <div class="col-lg-7">
            <div class="p-4 h-100 rounded shadow-sm" style="background-color: #1A1A1A; border: 1px solid #333;">
                <h3 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Envíanos un Mensaje</h3>
                
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-light">Nombre</label>
                            <input type="text" class="form-control custom-input" placeholder="Tu nombre">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-light">Email</label>
                            <input type="email" class="form-control custom-input" placeholder="tucorreo@ejemplo.com">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-light">Asunto</label>
                            <select class="form-select custom-input">
                                <option selected>Consulta General</option>
                                <option>Sobre un Pedido</option>
                                <option>Solicitud de Disco</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-light">Mensaje</label>
                            <textarea class="form-control custom-input" rows="5" placeholder="¿En qué podemos ayudarte?"></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="button" class="btn btn-primary w-100 py-3 fw-bold" onclick="alert('Mensaje enviado (Simulación)')">ENVIAR MENSAJE</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-input {
        background-color: #000 !important;
        border: 1px solid #444 !important;
        color: #FFF !important;
    }
    .custom-input:focus {
        border-color: #B8860B !important;
        box-shadow: 0 0 5px rgba(184, 134, 11, 0.5) !important;
    }
</style>
@endsection