@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <!-- Breadcrumb / Minimal Header for Subpage -->
    <div class="bg-light py-4 border-bottom mb-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 x-small text-uppercase tracking-widest">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">Inicio</a></li>
                    <li class="breadcrumb-item active text-brand-green fw-bold" aria-current="page">Nosotros</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Premium "Nosotros" Section: Nuestra Esencia -->
    <section class="py-5 mb-5 overflow-hidden">
        <div class="container pb-lg-5">
            <div class="row align-items-center g-5">
                <!-- Text Column -->
                <div class="col-lg-6 animate-fade-in">
                    <div class="pe-lg-4">
                        <span class="text-uppercase tracking-widest fw-bold opacity-50 mb-3 d-block" style="font-size: 0.7rem;">NUESTRA ESENCIA</span>
                        <h2 class="display-4 fw-bold mb-4" style="font-family: 'Playfair Display', serif; color: var(--brand-green);">Belleza Consciente, <br> Resultados Reales.</h2>
                        <p class="lead text-muted mb-4" style="line-height: 1.8; font-size: 1.1rem;">
                            EcoSkin Cosmetics nace de la unión entre la ciencia dermatológica y la pureza de la naturaleza. Creemos que el cuidado de la piel no debería comprometer ni tu salud ni el planeta.
                        </p>
                        <p class="text-muted mb-5" style="line-height: 1.8;">
                            Cada uno de nuestros productos es una promesa de ingredientes éticos, envases sostenibles y fórmulas que realmente funcionan. Nos dedicamos a simplificar tu rutina para que redescubras la salud natural de tu piel, sin aditivos innecesarios.
                        </p>
                        
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center" style="min-width: 50px; height: 50px;">
                                        <i class="bi bi-heart-fill text-brand-green"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">100% Ético</h6>
                                        <span class="small text-muted">Cruelty-free & Vegano</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center" style="min-width: 50px; height: 50px;">
                                        <i class="bi bi-recycle text-brand-green"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Sostenible</h6>
                                        <span class="small text-muted">Envases Reciclables</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Image Column with Glass Effect -->
                <div class="col-lg-6 position-relative">
                    <div class="nosotros-image-container position-relative">
                        <img src="{{ asset('images/promo_image.png') }}" alt="EcoSkin Story" class="img-fluid rounded-5 shadow-lg w-100" style="object-fit: cover; height: 100%; min-height: 550px;">
                        
                        <!-- Floating Glass Info Card -->
                        <div class="position-absolute top-0 end-0 p-4 w-75 m-4 glass-card rounded-4 shadow-xl d-none d-xl-block" 
                             style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.4);">
                            <div class="p-2">
                                <h5 class="fw-bold mb-2">Compromiso Real</h5>
                                <p class="small text-muted mb-0">Cada fórmula es probada dermatológicamente para asegurar la máxima afinidad con tu piel.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Section with dedicated background -->
    <section class="py-5" style="background-color: #f8faf8;">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h2 class="display-6 fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Conecta con nosotros</h2>
                    <p class="text-muted">¿Tienes alguna pregunta o simplemente quieres saludar? Déjanos un mensaje.</p>
                </div>
                <div class="col-lg-7">
                    <div class="card border-0 rounded-5 shadow-sm p-4 p-md-5" style="background: white;">
                        <form id="nosotros-form" action="#" method="POST">
                            @csrf
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-floating mb-0">
                                        <input type="text" class="form-control rounded-pill border-0 shadow-none bg-light px-4" id="floatingName" placeholder="Nombre" style="height: 60px;">
                                        <label for="floatingName" class="px-4 text-muted small px-5">Nombre Completo</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-0">
                                        <input type="email" class="form-control rounded-pill border-0 shadow-none bg-light px-4" id="floatingEmail" placeholder="Correo" style="height: 60px;">
                                        <label for="floatingEmail" class="px-4 text-muted small px-5">Correo Electrónico</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating mb-0">
                                        <input type="text" class="form-control rounded-pill border-0 shadow-none bg-light px-4" id="floatingSubject" placeholder="Asunto" style="height: 60px;">
                                        <label for="floatingSubject" class="px-4 text-muted small px-5">Asunto</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating mb-0">
                                        <textarea class="form-control border-0 shadow-none bg-light px-4" placeholder="Mensaje" id="floatingMessage" style="height: 150px; border-radius: 30px; padding-top: 2rem;"></textarea>
                                        <label for="floatingMessage" class="px-4 text-muted small px-5">¿Cómo podemos ayudarte?</label>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-brand-green w-100 py-3 rounded-pill fw-bold text-white shadow d-flex align-items-center justify-content-center btn-lg">
                                        Enviar Mensaje <i class="bi bi-send ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
