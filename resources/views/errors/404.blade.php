@extends('layouts.public')
@section('title', 'Página no encontrada · Change.org')
@section('content')
    <main class="text-center py-5 px-3">
        <h1 class="cc-h1">404</h1>
        <p class="cc-sub">La página que buscas no existe o ha cambiado de sitio.</p>
        <p class="text-secondary small">{{ $exception->getMessage() }}</p>
        <a href="{{ route('home') }}" class="btn cc-btn-outline">Volver al inicio</a>
    </main>
@endsection
