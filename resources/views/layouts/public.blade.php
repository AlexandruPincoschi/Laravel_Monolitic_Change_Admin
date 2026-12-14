<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Change.org')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:ital,wght@0,400;0,700;1,400&family=Nunito+Sans:wght@700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/css/styles.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg cc-nav">
    <div class="container-fluid px-3 flex-column flex-lg-row flex-lg-nowrap align-items-stretch align-items-lg-center">
        <div class="cc-bar">
            <a class="navbar-brand cc-logo" href="{{ route('home') }}">change.org</a>
            <a class="btn cc-btn-outline cc-start" href="{{ route('peticiones.create') }}">Inicia una petición</a>
            <button class="cc-burger" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav py-3 py-lg-0">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.mine') }}">Mis peticiones</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.peticionesfirmadas') }}">Peticiones firmadas</a></li>
                @endauth
                <li class="nav-item"><a class="nav-link" href="#">Programa de socios/as</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.index') }}"><i class="bi bi-search"></i> Buscar</a></li>

                {{-- Cuenta en móvil (en escritorio va a la derecha) --}}
                @auth
                    <li class="nav-item d-lg-none"><span class="nav-link text-secondary">{{ Auth::user()->name }}</span></li>
                    <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('profile.edit') }}">Editar perfil</a></li>
                    <li class="nav-item d-lg-none">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link w-100 text-start">Cerrar sesión</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('register') }}">Registrarse</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('login') }}">Entrar</a></li>
                @endauth
            </ul>
        </div>

        @auth
            <div class="dropdown cc-user d-none d-lg-block">
                <a class="cc-user-toggle dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="cc-user-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                    <span>{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Editar perfil</a></li>
                    @if (Auth::user()->role == 2)
                        <li><a class="dropdown-item" href="{{ route('admin.home') }}"><i class="bi bi-shield-lock"></i> Panel de administración</a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        @else
            <a class="cc-registro d-none d-lg-block" href="{{ route('register') }}">Registrarse</a>
            <a class="cc-entrar d-none d-lg-block" href="{{ route('login') }}">Entrar</a>
        @endauth
    </div>
</nav>

@if (session('success') || session('error'))
    <div class="container-fluid px-3 cc-flash">
        @if (session('success'))<div class="alert alert-success mb-0">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger mb-0">{{ session('error') }}</div>@endif
    </div>
@endif

@yield('content')

<footer class="cc-footer">
    <hr class="cc-hr cc-hr-top">
    <div class="container-fluid px-3">
        <div class="row g-4">
            <div class="col-6 col-lg"><h3>Participa</h3><ul><li><a href="{{ route('peticiones.create') }}">Inicia una petición</a></li><li><a href="{{ route('peticiones.index') }}">Busca por tema</a></li><li><a href="{{ route('peticiones.index') }}">Busca peticiones</a></li></ul></div>
            <div class="col-6 col-lg"><h3>Aprende</h3><ul><li><a href="#">Guías para peticiones</a></li><li><a href="#">Crea tu petición</a></li><li><a href="#">Reune firmas</a></li><li><a href="#">Contacta a los medios</a></li><li><a href="#">Involucra al destinatario de la petición</a></li></ul></div>
            <div class="col-6 col-lg"><h3>Sobre nosotros</h3><ul><li><a href="#">Sobre Change.org</a></li><li><a href="#">Visión</a></li><li><a href="#">Equipo</a></li><li><a href="#">Empleo</a></li><li><a href="#">Prensa</a></li></ul></div>
            <div class="col-6 col-lg"><h3>Ayuda y aspectos legales</h3><ul><li><a href="#">Centro de ayuda</a></li><li><a href="#">Normas de la comunidad</a></li><li><a href="#">Política de privacidad</a></li><li><a href="#">Términos de uso</a></li><li><a href="#">Política de cookies</a></li><li><a href="#">Administra cookies</a></li></ul></div>
            <div class="col-12 col-lg"><h3>Síguenos</h3><ul><li><a href="#">Instagram</a></li><li><a href="#">X</a></li><li><a href="#">Facebook</a></li><li><a href="#">TikTok</a></li></ul></div>
        </div>

        <div class="cc-foot-bottom">
            <label for="idioma" class="visually-hidden">Idioma</label>
            <select id="idioma" class="form-select cc-lang">
                <option selected>Español (España)</option><option>English (United States)</option><option>Français</option>
            </select>
            <hr class="cc-hr">
            <div class="cc-foot-legal">
                <p class="cc-copy"><strong>© 2026, Change.org, PBC</strong></p>
                <p class="cc-legal">Esta web está protegida por reCAPTCHA y por Google <a href="#">Política de privacidad</a> y <a href="#">Normas de uso</a>.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('vendor/js/main.js') }}"></script>
</body>
</html>
