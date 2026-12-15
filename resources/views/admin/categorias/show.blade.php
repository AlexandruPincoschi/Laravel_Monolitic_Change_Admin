@extends('layouts.admin')
@section('title', 'Categoría #'.$categoria->id)
@section('content')
    <a href="{{ route('admin.categorias.index') }}" class="btn btn-link px-0">&larr; Volver al listado</a>

    <div class="adm-card">
        <span class="cr-redline"></span>
        <h1 class="adm-title">{{ $categoria->nombre }}</h1>
        <p class="text-secondary">{{ $categoria->peticiones->count() }} peticiones en esta categoría</p>

        @if ($categoria->peticiones->isNotEmpty())
            <ul class="mb-4">
                @foreach ($categoria->peticiones as $p)
                    <li><a href="{{ route('admin.peticiones.show', $p->id) }}">{{ $p->titulo }}</a></li>
                @endforeach
            </ul>
        @endif

        <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="adm-yellow">Editar</a>
    </div>
@endsection
