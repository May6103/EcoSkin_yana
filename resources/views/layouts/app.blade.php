<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Page-specific styles -->
    @stack('styles')
    <style>
        :root {
            --brand-green: #58624A;
            --brand-green-light: #7C8B6A;
            --brand-tan: #BA9B72;
            --light-bg: #f9fbfa;
            --glass-bg: rgba(255, 255, 255, 0.85);
        }
        body { 
            background-color: var(--light-bg); 
            font-family: 'Outfit', sans-serif;
            color: #333;
        }
        h1, h2, h3, h4, .navbar-brand {
            font-family: 'Playfair Display', serif;
        }
        .top-bar { letter-spacing: 0.5px; font-weight: 500; }
        
        /* Glassmorphism Header */
        header.sticky-top { 
            top: 0; 
            z-index: 1020; 
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0,0,0,0.05) !important;
            padding: 0.8rem 0 !important;
            transition: all 0.3s ease;
        }

        .search-group { 
            background: rgba(243, 245, 242, 0.8); 
            border: 1px solid rgba(88, 98, 74, 0.1) !important; 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            height: 48px;
        }
        .search-group:focus-within { 
            background: #fff; 
            box-shadow: 0 10px 30px rgba(88, 98, 74, 0.12); 
            border-color: var(--brand-green) !important; 
            transform: translateY(-1px);
        }
        .focus-none:focus { box-shadow: none; background: transparent; }
        
        /* Action Icons Styling */
        .action-link {
            transition: all 0.3s ease;
            padding: 8px;
            border-radius: 12px;
            position: relative;
        }
        .action-link:hover {
            background-color: rgba(88, 98, 74, 0.05);
            transform: translateY(-2px);
        }
        .action-icon-wrapper {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
            margin-bottom: 2px;
        }
        .action-link:hover .action-icon-wrapper {
            background-color: var(--brand-green);
            color: #fff !important;
        }
        .action-link:hover i {
            color: #fff !important;
        }
        
        .nav-link { transition: all 0.2s ease; position: relative; }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--brand-green);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        .nav-link:hover::after { width: 60%; }
        .hover-green:hover { color: var(--brand-green) !important; }

        .badge { font-weight: 600; letter-spacing: 0.5px; }
        .text-shadow { text-shadow: 0 4px 12px rgba(0,0,0,0.2); }
        .shadow-hover { transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); }
        .shadow-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.08) !important; }
        
        .btn-brand-green { background-color: var(--brand-green); color: white; border: none; transition: all 0.3s ease; }
        .btn-brand-green:hover { background-color: #4a533e; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(88, 98, 74, 0.3); }
        
        .btn-outline-brand-green { border: 2px solid var(--brand-green); color: var(--brand-green); background: transparent; transition: all 0.3s ease; }
        .btn-outline-brand-green:hover { background-color: var(--brand-green); color: white; }
        
        .x-small { font-size: 0.65rem; letter-spacing: 1.5px; }
        
        .cat-item { 
            cursor: pointer; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            background: #fff;
            border: 1px solid rgba(0,0,0,0.03);
        }
        .cat-item:hover { transform: scale(1.1) translateY(-5px); background-color: var(--brand-green) !important; box-shadow: 0 15px 30px rgba(88, 98, 74, 0.2); }
        .cat-item:hover i { color: #fff !important; transform: scale(1.1); }
        
        .footer-main { background-color: #2D3325; color: #fff; padding: 80px 0; }
        .footer-main h5 { font-family: 'Outfit', sans-serif; letter-spacing: 1px; text-transform: uppercase; font-size: 0.9rem; margin-bottom: 1.5rem; opacity: 0.7; }
        .footer-main a { color: rgba(255,255,255,0.6); text-decoration: none; transition: all 0.3s ease; }
        .footer-main a:hover { color: #fff; transform: translateX(5px); }
        
        .shadow-2xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15); }
        
        .text-brand-green { color: #58624A !important; }
        .bg-brand-green { background-color: #58624A !important; }
        
        .animate-fade-in { animation: fadeIn 0.8s forwards; }

        /* Component Overrides */
        .page-item.active .page-link { background-color: var(--brand-green); border-color: var(--brand-green); color: #fff; }
        .page-link { color: var(--brand-green); border-radius: 8px !important; margin: 0 3px; border: 1px solid rgba(0,0,0,0.05); }
        .page-link:hover { background-color: var(--brand-green); color: #fff; }
        .form-control:focus { border-color: var(--brand-green); box-shadow: 0 0 0 0.25rem rgba(88, 98, 74, 0.25); }
        
        /* App Badges */
        .app-badge { height: 35px; transition: transform 0.3s ease; }
        .app-badge:hover { transform: translateY(-3px); }
    </style>
</head>
<body>
    <div id="app">
        <!-- Top Bar -->
        <div class="top-bar text-white py-1 text-center" style="background-color: #58624A; font-size: 0.85rem;">
            <div class="container d-flex justify-content-between">
                <div><i class="bi bi-clock me-1"></i> Envío gratis en tu primer pedido</div>
                <div class="d-none d-md-block">¿Necesitas ayuda? <i class="bi bi-whatsapp ms-1"></i></div>
            </div>
        </div>

        <!-- Main Header -->
        <header class="bg-white shadow-sm py-3 border-bottom sticky-top">
            <div class="container mt-2">
                <div class="row align-items-center">
                    <!-- Logo -->
                    <div class="col-6 col-md-3 mb-3 mb-md-0">
                        <a class="navbar-brand py-0 d-flex align-items-center text-decoration-none" href="{{ url('/') }}">
                            <span class="fw-bold fs-3 text-brand-green" style="letter-spacing: 1px; font-family: 'Outfit', sans-serif;">EcoSkin <span class="fw-light text-muted opacity-75" style="font-size: 0.55em; letter-spacing: 2px; margin-left: 2px;">COSMETICS</span></span>
                        </a>
                    </div>

                    <!-- Search Bar Center -->
                    <div class="col-12 col-md-5 order-3 order-md-2">
                        <form action="{{ Auth::check() ? route('home') : url('/') }}" method="GET">
                            <div class="input-group search-group rounded-pill overflow-hidden">
                                <span class="input-group-text border-0 ps-3" style="background: transparent;">
                                    <i class="bi bi-search text-muted opacity-75"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-0 py-2 focus-none bg-transparent" 
                                    placeholder="¿Qué buscas hoy?" value="{{ request('search') }}" style="font-size: 0.95rem;">
                            </div>
                        </form>
                    </div>

                    <!-- Actions Right -->
                    <div class="col-6 col-md-4 order-2 order-md-3 text-end d-flex justify-content-end align-items-center gap-1">
                        @guest
                            <a href="{{ route('login') }}" class="text-decoration-none text-dark action-link d-flex flex-column align-items-center">
                                <div class="action-icon-wrapper">
                                    <i class="bi bi-person fs-4"></i>
                                </div>
                                <span class="x-small fw-bold d-none d-lg-block text-uppercase">Entrar</span>
                            </a>
                            <a href="{{ route('register') }}" class="text-decoration-none text-dark action-link d-flex flex-column align-items-center">
                                <div class="action-icon-wrapper">
                                    <i class="bi bi-person-plus fs-4"></i>
                                </div>
                                <span class="x-small fw-bold d-none d-lg-block text-uppercase">Unirse</span>
                            </a>
                        @else
                            <div class="dropdown">
                                <a id="userDropdown" class="text-decoration-none text-dark action-link d-flex flex-column align-items-center dropdown-toggle" 
                                   href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div class="action-icon-wrapper">
                                        <i class="bi bi-person fs-4"></i>
                                    </div>
                                    <span class="x-small fw-bold d-none d-lg-block text-uppercase">{{ explode(' ', Auth::user()->name)[0] }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 animate-fade-in" aria-labelledby="userDropdown" style="border-radius: 15px;">
                                    @role('admin')
                                        <a class="dropdown-item py-2 px-4" href="{{ route('admin.orders.index') }}">
                                            <i class="bi bi-box-seam me-2"></i> Administrar Pedidos
                                        </a>
                                        <hr class="dropdown-divider mx-3">
                                    @endrole
                                    <a class="dropdown-item py-2 px-4" href="#">
                                        <i class="bi bi-person-gear me-2"></i> Mi Perfil
                                    </a>
                                    <a class="dropdown-item py-2 px-4 text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </div>
                        @endguest

                        <a href="{{ route('orders.index') }}" class="text-decoration-none text-dark action-link d-flex flex-column align-items-center">
                            <div class="action-icon-wrapper">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                            <span class="x-small fw-bold d-none d-lg-block text-uppercase">Pedidos</span>
                        </a>

                        <a href="{{ route('cart.index') }}" class="text-decoration-none text-dark action-link d-flex flex-column align-items-center position-relative">
                            <div class="action-icon-wrapper">
                                <i class="bi bi-cart3 fs-4"></i>
                            </div>
                            <span class="x-small fw-bold d-none d-lg-block text-uppercase">Carrito</span>
                            @php $cartCount = auth()->check() ? \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity') : 0; @endphp
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm border border-white" style="font-size: 10px; margin-left: -5px; margin-top: 5px;">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Categories Nav -->
        <nav class="bg-white border-bottom d-none d-md-block">
            <div class="container">
                <ul class="nav nav-fill py-1 justify-content-center">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium small hover-green" href="{{ url('/') }}">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium small hover-green" href="{{ route('companies.index') }}">Nuestras Marcas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium small hover-green" href="#">Cosmética</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium small hover-green" href="#">Higiene</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium small hover-green" href="#">Promociones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium small hover-green" href="{{ route('nosotros') }}">Nosotros</a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

        <!-- Newsletter Section (Premium Redesign) -->
        <section class="newsletter-section py-5" style="background-color: #f1f3f1;">
            <div class="container py-4 text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <span class="badge bg-brand-green text-white px-3 py-2 rounded-pill mb-3 fw-bold x-small text-uppercase tracking-widest">Nuestra Comunidad</span>
                        <h2 class="display-5 fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Únete a la Esencia EcoSkin</h2>
                        <p class="text-muted mb-5 mx-auto" style="max-width: 600px;">
                            Suscríbete para recibir consejos exclusivos de cuidado consciente, acceso anticipado a nuevas colecciones y <strong>50 puntos de bienvenida</strong>.
                        </p>
                        <form class="newsletter-form d-flex flex-column flex-md-row gap-3 justify-content-center">
                            <input type="email" class="form-control form-control-lg rounded-pill border-0 px-4 shadow-sm" 
                                   placeholder="Tu correo electrónico..." required style="min-width: 350px;">
                            <button type="submit" class="btn btn-brand-green btn-lg rounded-pill px-5 fw-bold shadow-sm">
                                Suscribirme <i class="bi bi-send ms-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Footer (Premium Redesign) -->
        <footer class="footer-main" style="background-color: #2d3325; color: #e9ecef; padding: 100px 0 60px;">
            <div class="container">
                <div class="row g-5">
                    <!-- Brand Column -->
                    <div class="col-lg-4">
                        <a class="navbar-brand d-block mb-4 text-decoration-none" href="{{ url('/') }}">
                            <span class="fw-bold fs-3 text-white" style="letter-spacing: 1px; font-family: 'Outfit', sans-serif;">EcoSkin <small class="fw-normal opacity-75" style="font-size: 0.6em;">Cosmetics</small></span>
                        </a>
                        <p class="opacity-75 mb-4" style="line-height: 1.8; max-width: 320px;">
                            Dedicados a la belleza consciente y el bienestar natural. Utilizamos ingredientes puros para cuidar de ti y del planeta.
                        </p>
                        <div class="social-icons d-flex gap-3">
                            <a href="#" class="btn btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="btn btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="btn btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-tiktok"></i></a>
                            <a href="#" class="btn btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-youtube"></i></a>
                        </div>
                    </div>

                    <!-- Help Links -->
                    <div class="col-6 col-lg-2">
                        <h5 class="text-white fw-bold mb-4" style="font-size: 0.8rem; letter-spacing: 2px;">AYUDA</h5>
                        <ul class="list-unstyled opacity-75 small">
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Preguntas frecuentes</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Envíos y devoluciones</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Formulario de contacto</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Política de privacidad</a></li>
                        </ul>
                    </div>

                    <!-- Explore Links -->
                    <div class="col-6 col-lg-2">
                        <h5 class="text-white fw-bold mb-4" style="font-size: 0.8rem; letter-spacing: 2px;">EXPLORAR</h5>
                        <ul class="list-unstyled opacity-75 small">
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Cuidado Facial</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Cuidado Corporal</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Sostenibilidad</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Puntos EcoSkin</a></li>
                        </ul>
                    </div>

                    <!-- App Download -->
                    <div class="col-lg-4">
                        <h5 class="text-white fw-bold mb-4" style="font-size: 0.8rem; letter-spacing: 2px;">NUESTRA APP</h5>
                        <p class="opacity-75 small mb-4">Lleva el cuidado natural en tu bolsillo. Disponible en todas las tiendas.</p>
                        <div class="d-flex flex-wrap gap-3 mb-5">
                            <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store" class="app-badge"></a>
                            <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" class="app-badge"></a>
                        </div>
                        <div class="trust-icons d-flex align-items-center gap-4 opacity-50">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/B_Corp_Logo.png" alt="B Corp" style="height: 35px; filter: brightness(0) invert(1);">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/e/e3/Trusted_Shops_logo.svg" alt="Trusted Shops" style="height: 25px; filter: brightness(0) invert(1);">
                        </div>
                    </div>
                </div>

                <div class="border-top border-white border-opacity-10 mt-5 pt-4 text-center text-md-start">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <span class="small opacity-50">© {{ date('Y') }} EcoSkin Cosmetics. Belleza Responsable.</span>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="payment-icons d-flex justify-content-center justify-content-md-end gap-3 opacity-50">
                                <i class="bi bi-credit-card fs-4"></i>
                                <i class="bi bi-paypal fs-4"></i>
                                <i class="bi bi-wallet2 fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    @stack('scripts')

    <script>
        $(document).ready(function() {
            @guest
                // Redirect if cached page accessed without authentication
                $(window).on('pageshow', function(event) {
                    if (event.originalEvent && event.originalEvent.persisted) {
                        window.location.replace('/');
                    }
                });
            @endguest

            @auth
                // usuarios autentificados, redireccionarlos a su home
                if (window.location.pathname.includes('login') || window.location.pathname.includes('register')) {
                    window.location.replace('/home');
                }
            @endauth
        });
    </script>
</body>
</html>
