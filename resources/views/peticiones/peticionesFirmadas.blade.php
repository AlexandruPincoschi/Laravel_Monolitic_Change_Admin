@extends('layouts.public')
@section('title', 'peticiones firmadas · Change.org')
@section('content')
    <main>
        <section class="pt-hero">
            <div class="container-fluid px-3">
                <h1 class="cc-h1">Peticiones firmadas</h1>
                <p class="pt-sub">Las peticiones que has apoyado con tu firma</p>
            </div>
        </section>

        <section class="cc-section pt-sponsored">
            <div class="container-fluid px-3">
                <div class="row g-3 g-lg-4 row-cols-1 row-cols-md-2 row-cols-lg-4">
                    @forelse ($peticiones as $peticion)
                        @include('peticiones._card', ['peticion' => $peticion])
                    @empty
                        <div class="col-12">
                            <p class="text-secondary">Todavía no has firmado ninguna petición.</p>
                        </div>
                    @endforelse
                </div>
                <div class="mt-4">{!! $peticiones->links('pagination::bootstrap-5') !!}</div>
            </div>
        </section>
    </main>
@endsection
