@extends('layouts.app')

@push('styles')
<style>
    /* Premium Register Styles */
    .auth-container {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        padding: 40px 0;
    }

    .auth-wrapper {
        display: flex;
        width: 100%;
        max-width: 1000px;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }

    .auth-sidebar {
        flex: 1;
        background-image: url('/images/promo_image.png');
        background-size: cover;
        background-position: center;
        position: relative;
        min-height: 600px;
    }

    .auth-sidebar-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 40px;
        background: linear-gradient(to top, rgba(88, 98, 74, 0.8), transparent);
        color: white;
    }

    .auth-form-side {
        flex: 1;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .auth-title {
        font-family: 'Outfit', sans-serif;
        color: #58624A;
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 2rem;
    }

    .auth-subtitle {
        color: #6c757d;
        margin-bottom: 30px;
    }

    .form-control {
        border-radius: 50rem;
        padding: 12px 24px;
        border: none;
        background-color: #f3f5f2;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-family: 'Outfit', sans-serif;
    }

    .form-control:focus {
        background-color: #ffffff;
        box-shadow: 0 10px 25px rgba(88, 98, 74, 0.08), 0 0 0 4px rgba(88, 98, 74, 0.05);
        transform: translateY(-1px);
        outline: none;
    }

    .form-label {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        color: #58624A;
        margin-bottom: 8px;
        margin-left: 12px;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-auth {
        background-color: #58624A;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        width: 100%;
        margin-top: 15px;
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
    }

    .btn-auth:hover {
        background-color: #4a533e;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(88, 98, 74, 0.3);
        color: white;
    }

    .login-prompt {
        margin-top: 25px;
        font-size: 0.9rem;
        text-align: center;
        color: #6c757d;
    }

    .login-prompt a {
        color: #58624A;
        font-weight: 700;
        text-decoration: none;
    }

    @media (max-width: 991.98px) {
        .auth-sidebar {
            display: none;
        }
        .auth-wrapper {
            max-width: 500px;
            margin: 0 20px;
        }
        .auth-form-side {
            padding: 40px 30px;
        }
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-wrapper">
        <!-- Sidebar Image -->
        <div class="auth-sidebar d-none d-lg-block">
            <div class="auth-sidebar-overlay">
                <div class="badge bg-white text-dark mb-3 px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">OFERTA DE BIENVENIDA</div>
                <h2 class="fw-bold mb-3" style="font-family: 'Outfit', sans-serif !important; font-size: 2.8rem; letter-spacing: -1px; line-height: 1.1; font-weight: 700 !important;">¡Tu piel merece lo mejor!</h2>
                <p class="mb-4 opacity-100 fs-5">Regístrate hoy y obtén un <strong>15% de descuento</strong> en tu primera compra de nuestra línea <i>Jasmine Absolute</i>.</p>
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-white p-1" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-shield-check text-success"></i>
                    </div>
                    <span class="small fw-bold">100% Orgánico & Cruelty Free</span>
                </div>
            </div>
        </div>

        <!-- Form Side -->
        <div class="auth-form-side">
            <div class="text-center d-lg-none mb-4">
                <span class="fw-bold fs-3 text-brand-green" style="letter-spacing: 1px; font-family: 'Outfit', sans-serif;">EcoSkin</span>
            </div>
            
            <h1 class="auth-title">Crear Cuenta</h1>
            <p class="auth-subtitle">Regístrate para empezar a disfrutar de beneficios exclusivos.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="form-label">Nombre Completo</label>
                        <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               name="name" value="{{ old('name') }}" required autofocus placeholder="Tu nombre">
                        @error('name')
                            <span class="invalid-feedback ps-3" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="ejemplo@correo.com">
                        @error('email')
                            <span class="invalid-feedback ps-3" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="mb-4">
                        <label for="address" class="form-label">Dirección de Ubicación</label>
                        <input id="address" type="text" class="form-control form-control-lg @error('address') is-invalid @enderror" 
                               name="address" value="{{ old('address') }}" required placeholder="Calle, Número, Ciudad...">
                        @error('address')
                            <span class="invalid-feedback ps-3" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                               name="password" required placeholder="Mínimo 8 caracteres">
                        @error('password')
                            <span class="invalid-feedback ps-3" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password-confirm" class="form-label">Confirmar Contraseña</label>
                        <input id="password-confirm" type="password" class="form-control form-control-lg" 
                               name="password_confirmation" required placeholder="Repite tu contraseña">
                    </div>
                </div>

                <button type="submit" class="btn btn-auth">
                    {{ __('Registrarse') }}
                </button>

                <div class="login-prompt">
                    ¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
