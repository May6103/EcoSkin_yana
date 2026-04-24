<!doctype html>
<html lang="en">

<head>
    <title>Yana's page</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS v5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.css">

    @yield('css')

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
        
        /* Glassmorphism Header */
        header.sticky-top { 
            top: 0; 
            z-index: 1020; 
            background: var(--glass-bg) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.3) !important;
        }

        .search-group { 
            background: rgba(241, 243, 241, 0.6); 
            border: 1px solid rgba(0,0,0,0.05) !important; 
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); 
        }
        .search-group:focus-within { 
            background: #fff; 
            box-shadow: 0 10px 30px rgba(88, 98, 74, 0.1); 
            border-color: var(--brand-green) !important; 
            transform: translateY(-1px);
        }
        .focus-none:focus { box-shadow: none; background: transparent; }
        
        .nav-link { transition: all 0.2s ease; position: relative; }
        .nav-link:hover { color: var(--brand-green) !important; }
        
        .btn-brand-green { background-color: var(--brand-green); color: white; border: none; transition: all 0.3s ease; }
        .btn-brand-green:hover { background-color: #4a533e; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(88, 98, 74, 0.3); }
        
        .footer-main { background-color: #2D3325; color: #fff; padding: 100px 0 60px; }
        .footer-main h5 { font-family: 'Outfit', sans-serif; letter-spacing: 2px; text-transform: uppercase; font-size: 0.8rem; margin-bottom: 1.5rem; }
        .footer-main a { color: rgba(255,255,255,0.6); text-decoration: none; transition: all 0.3s ease; }
        .footer-main a:hover { color: #fff; transform: translateX(5px); }
        
        .text-brand-green { color: #58624A !important; }
        .bg-brand-green { background-color: #58624A !important; }
        .x-small { font-size: 0.65rem; letter-spacing: 1.5px; }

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
                            <span class="fw-bold fs-3 text-brand-green" style="letter-spacing: 1px; font-family: 'Outfit', sans-serif;">EcoSkin <small class="fw-normal text-muted" style="font-size: 0.6em;">Cosmetics</small></span>
                        </a>
                    </div>

                    <!-- Search Bar Center -->
                    <div class="col-12 col-md-5 order-3 order-md-2">
                        <form action="{{ Auth::check() ? route('home') : url('/') }}" method="GET">
                            <div class="input-group search-group rounded-pill overflow-hidden border">
                                <span class="input-group-text bg-white border-0 ps-3">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-0 py-2 focus-none" 
                                    placeholder="¿Qué buscas hoy?" value="{{ request('search') }}">
                            </div>
                        </form>
                    </div>

                    <!-- Actions Right -->
                    <div class="col-6 col-md-4 order-2 order-md-3 text-end d-flex justify-content-end align-items-center gap-3">
                        @guest
                            <div class="text-center">
                                <a href="{{ route('login') }}" class="text-decoration-none text-dark d-flex flex-column align-items-center">
                                    <i class="bi bi-person fs-4"></i>
                                    <span class="small d-none d-lg-block">Iniciar sesión</span>
                                </a>
                            </div>
                        @else
                            <div class="dropdown">
                                <a id="userDropdown" class="text-decoration-none text-dark d-flex flex-column align-items-center dropdown-toggle" 
                                   href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="bi bi-person fs-4"></i>
                                    <span class="small d-none d-lg-block">{{ Auth::user()->name }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end shadow border-0 mt-3" aria-labelledby="userDropdown">
                                    <a class="dropdown-item py-2" href="#">
                                        <i class="bi bi-person-gear me-2"></i> Editar Perfil
                                    </a>
                                     <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                         <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                                     </a>
                                     <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </div>
                        @endguest

                        <div class="text-center position-relative">
                            <a href="{{ route('orders.index') }}" class="text-decoration-none text-dark d-flex flex-column align-items-center">
                                <i class="bi bi-box-seam fs-4"></i>
                                <span class="small d-none d-lg-block">Mis pedidos</span>
                            </a>
                        </div>

                        <div class="text-center">
                            <a href="{{ route('cart.index') }}" class="text-decoration-none text-dark d-flex flex-column align-items-center position-relative">
                                <i class="bi bi-cart3 fs-4"></i>
                                <span class="small d-none d-lg-block">Carrito</span>
                                @php $cartCount = auth()->check() ? \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity') : 0; @endphp
                                @if($cartCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-badge" style="font-size: 10px;">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="py-5">
            {{ $slot }}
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
                        <h5 class="text-white fw-bold mb-4">AYUDA</h5>
                        <ul class="list-unstyled opacity-75 small">
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Preguntas frecuentes</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Envíos y devoluciones</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Formulario de contacto</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Política de privacidad</a></li>
                        </ul>
                    </div>

                    <!-- Explore Links -->
                    <div class="col-6 col-lg-2">
                        <h5 class="text-white fw-bold mb-4">EXPLORAR</h5>
                        <ul class="list-unstyled opacity-75 small">
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Cuidado Facial</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Cuidado Corporal</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Sostenibilidad</a></li>
                            <li class="mb-3"><a href="#" class="text-white text-decoration-none">Puntos EcoSkin</a></li>
                        </ul>
                    </div>

                    <!-- App Download -->
                    <div class="col-lg-4">
                        <h5 class="text-white fw-bold mb-4">NUESTRA APP</h5>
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
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('js')
</body>
</html>
</body>

</html>
