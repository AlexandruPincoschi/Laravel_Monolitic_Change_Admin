<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administración') · Change.org</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:ital,wght@0,400;0,700;1,400&family=Nunito+Sans:wght@700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/css/styles.css') }}" rel="stylesheet">
    <style>
        .adm-top{display:flex;align-items:center;justify-content:space-between;gap:.8rem;max-width:1400px;margin:0 auto;padding:0 1rem;}
        .adm-top .cc-logo{margin:0;font-size:1.5rem;}
        .adm-tag{font-family:"Inter",sans-serif;font-size:.75rem;font-weight:700;background:var(--cc-yellow);color:#1c1d21;border-radius:2rem;padding:.1rem .6rem;margin-left:.4rem;vertical-align:middle;letter-spacing:0;}
        .adm-shell{display:flex;flex-direction:column;gap:1.2rem;max-width:1400px;margin:0 auto;padding:1.2rem 1rem 3rem;}
        .adm-side{display:flex;flex-wrap:wrap;gap:.6rem;}
        .adm-side a{text-decoration:none;text-align:center;}
        .adm-side a.active{background:var(--cc-yellow);border-color:var(--cc-yellow);color:#1c1d21;}
        .adm-main{flex:1;min-width:0;}
        .adm-card{background:#26272c;border:1px solid #3a3d44;border-radius:1rem;padding:1.2rem;}
        .adm-title{font-family:"Nunito Sans",sans-serif;font-weight:900;font-size:1.9rem;margin:0 0 1.2rem;}
        .adm-yellow{display:inline-flex;align-items:center;justify-content:center;background:var(--cc-yellow);color:#1c1d21;border:0;border-radius:.6rem;font-family:"Nunito Sans",sans-serif;font-weight:800;padding:.65rem 1.4rem;text-decoration:none;}
        .adm-yellow:hover{background:#fff176;color:#1c1d21;}
        .btn-danger{--bs-btn-bg:var(--cc-red);--bs-btn-border-color:var(--cc-red);--bs-btn-hover-bg:#c92a41;--bs-btn-hover-border-color:#c92a41;--bs-btn-active-bg:#b3253a;--bs-btn-active-border-color:#b3253a;}
        .adm-thumb{width:100%;height:100%;min-height:9rem;object-fit:cover;display:block;background:#6b6e75;}
        @media (min-width:768px){
            .adm-shell{flex-direction:row;align-items:flex-start;}
            .adm-side{flex-direction:column;flex:0 0 13rem;position:sticky;top:1rem;background:#202126;border:1px solid #3a3d44;border-radius:1rem;padding:1rem;}
        }
    </style>
</head>
<body>

<nav class="cc-nav">
    <div class="adm-top">
        <a class="cc-logo" href="{{ route('admin.home') }}">change.org<span class="adm-tag">Admin</span></a>
        <div class="d-flex align-items-center gap-2">
            <a class="btn cc-btn-outline btn-sm" href="{{ route('home') }}">Ver web pública</a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn cc-btn-outline btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>

<div class="adm-shell">
    <aside class="adm-side" aria-label="Menú de administración">
        <a class="btn cc-btn-outline {{ request()->routeIs('admin.home', 'admin.peticiones.*') ? 'active' : '' }}" href="{{ route('admin.peticiones.index') }}">Peticiones</a>
        <a class="btn cc-btn-outline {{ request()->routeIs('admin.categorias.*') ? 'active' : '' }}" href="{{ route('admin.categorias.index') }}">Categorías</a>
        <a class="btn cc-btn-outline {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Usuarios</a>
    </aside>

    <main class="adm-main">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
