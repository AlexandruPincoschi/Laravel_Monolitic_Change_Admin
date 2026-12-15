@extends('layouts.admin')
@section('title', 'Usuario #'.$user->id)
@section('content')
    <a href="{{ route('admin.users.index') }}" class="btn btn-link px-0">&larr; Volver al listado</a>

    <div class="adm-card">
        <span class="cr-redline"></span>
        <h1 class="adm-title mb-1">{{ $user->name }}</h1>
        <p class="text-secondary">{{ $user->email }} · {{ $user->role == 2 ? 'Administrador' : 'Usuario' }}</p>

        <h2 class="pt-h2">Peticiones creadas ({{ $user->peticiones->count() }})</h2>
        <ul>
            @forelse ($user->peticiones as $p)
                <li><a href="{{ route('admin.peticiones.show', $p->id) }}">{{ $p->titulo }}</a></li>
            @empty
                <li class="text-secondary">Ninguna.</li>
            @endforelse
        </ul>

        <h2 class="pt-h2">Peticiones firmadas ({{ $user->firmas->count() }})</h2>
        <ul class="mb-4">
            @forelse ($user->firmas as $p)
                <li><a href="{{ route('admin.peticiones.show', $p->id) }}">{{ $p->titulo }}</a></li>
            @empty
                <li class="text-secondary">Ninguna.</li>
            @endforelse
        </ul>

        <a href="{{ route('admin.users.edit', $user->id) }}" class="adm-yellow">Editar</a>
    </div>
@endsection
