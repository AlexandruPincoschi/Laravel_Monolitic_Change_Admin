@extends('layouts.public')
@section('title', 'Mis peticiones · Change.org')
@section('content')
    <main>
        <section class="pt-hero">
            <div class="container-fluid px-3">
                <h1 class="cc-h1">Mis peticiones</h1>
                <p class="pt-sub">Las peticiones que has creado</p>
                <a href="{{ route('peticiones.create') }}" class="btn cc-btn-outline">Inicia una petición</a>
            </div>
        </section>

        <section class="cc-section pt-sponsored">
            <div class="container-fluid px-3">
                <div class="row g-3 g-lg-4 row-cols-1 row-cols-md-2 row-cols-lg-4">
                    @forelse ($peticiones as $peticion)
                        @include('peticiones._card', ['peticion' => $peticion, 'mostrarEstado' => true, 'mostrarAcciones' => true])
                    @empty
                        <div class="col-12">
                            <p class="text-secondary">Todavía no has creado ninguna petición.</p>
                        </div>
                    @endforelse
                </div>
                <div class="mt-4">{!! $peticiones->links('pagination::bootstrap-5') !!}</div>
            </div>
        </section>
    </main>
@endsection
