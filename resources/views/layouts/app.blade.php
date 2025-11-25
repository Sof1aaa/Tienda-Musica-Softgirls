<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Harmony Music Store')</title>

    {{-- BOOTSTRAP 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Tipografía Serif (Playfair Display) y Sans-Serif (Montserrat) --}}
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style>

        body { 
            font-family: 'Montserrat', sans-serif; 
            margin: 0; 
            padding-top: 80px; 
            background-color: #111111;
            color: #E0E0E0;
            
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content {
            flex: 1;
        }

        h1, h2, h3, .navbar-brand {
            font-family: 'Playfair Display', serif;
            color: #FFD700; /* Dorado para el contraste en títulos */
        }
        
        .container-fluid { padding: 0; } 
        .container { max-width: 1400px; }
        
        .navbar { background-color: #000000 !important; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.6); }
        .navbar-brand { font-size: 1.8rem; color: #E0E0E0 !important; }
        .nav-link { 
            color: #E0E0E0 !important; 
            font-weight: 500; 
            text-transform: uppercase;
            transition: color 0.3s; 
        }
        .nav-link:hover { color: #B8860B !important; } /* Acento Cobre/Dorado Sutil en Hover */
        
        .btn-primary { 
            background-color: #B8860B; /* Dorado Oscuro/Cobre */
            border-color: #B8860B; 
            color: #000000; 
            font-weight: 700; 
            transition: background-color 0.3s;
        }
        .btn-primary:hover { 
            background-color: #FFD700; /* Dorado Brillante al pasar el mouse */
            border-color: #FFD700; 
            color: #000000; 
        }
        
        .card { 
            background: #1A1A1A; 
            color: #E0E0E0; 
            border: 1px solid #333; 
            border-radius: 6px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.3); 
            transition: transform 0.3s;
        }
        .card:hover { transform: translateY(-3px); }
        
        footer { 
            background: #000000; 
            color: #999; 
            padding: 40px 5%; 
            text-align: center; 
            margin-top: auto; /* Asegura que se quede abajo si sobra espacio */
            border-top: 1px solid #222; 
        }

        .alert { border: none; }
        .alert-success { background-color: #B8860B; color: #000000; } 
        .alert-danger { background-color: #8B0000; color: white; } 

        .productos-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 30px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">HARMONY MUSIC STORE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalogo.index') }}">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('ofertas.index') }}">Ofertas</a></li>
                    
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('perfil.pedidos') }}">PERFIL</a></li>
                        @if (auth()->user()->is_admin)
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.productos.index') }}" style="color: #FFD700;">ADMIN</a></li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link" style="color: #E0E0E0 !important; border: none;">SALIR</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login.form') }}">LOGIN</a></li>
                    @endauth
                    
                    <li class="nav-item"><a class="nav-link" href="{{ route('carrito.ver') }}">CARRITO</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-content" style="padding-top: 20px; padding-bottom: 50px;">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="text-center py-4">
        <p>&copy; {{ date('Y') }} Harmony Music Store. | Diseño Premium. | Todos los derechos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts') 

</body>
</html>