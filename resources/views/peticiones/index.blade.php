@extends('layouts.public')
@section('title', ($titulo ?? 'Descubre tu próxima causa') . ' · Change.org')
@section('content')
    <main>
        <!-- 2. CABECERA + BUSCADOR + ATAJOS -->
        <section class="pt-hero">
            <div class="container-fluid px-3">
                <h1 class="cc-h1">Descubre tu próxima causa</h1>
                <p class="pt-sub d-none d-lg-block">Explora millones de peticiones y encuentra las que te interesan</p>

                <form class="pt-search" role="search" action="{{ route('peticiones.index') }}">
                    <div class="pt-search-field">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input type="search" placeholder="Buscar peticiones" aria-label="Buscar peticiones">
                    </div>
                    <button type="submit" class="pt-search-btn d-none d-lg-block">Buscar</button>
                </form>

                <h2 class="pt-h2 d-none d-lg-block">Explorar</h2>
                <div class="row row-cols-3 g-2 g-lg-4 pt-tiles">
                    <div class="col"><a href="#" class="pt-tile"><i class="bi bi-map"></i><span>Cerca de ti</span></a></div>
                    <div class="col"><a href="#" class="pt-tile"><i class="bi bi-graph-up-arrow"></i><span>Populares</span></a></div>
                    <div class="col"><a href="#" class="pt-tile"><i class="bi bi-flag"></i><span>Victorias</span></a></div>
                </div>
            </div>
        </section>

        <!-- 3. TEMAS -->
        <section class="cc-section pt-topics">
            <div class="container-fluid px-3">
                <h2 class="pt-h2">Temas</h2>
                <div class="pt-pills">
                    <a href="#">Política y Gobierno</a>
                    <a href="#">Políticas Públicas</a>
                    <a href="#">Gobierno Local</a>
                    <a href="#">Bienestar y Salud</a>
                    <a href="#">Medioambiente</a>
                    <a href="#">Educación</a>
                    <a href="#">Negocios y Economía</a>
                    <a href="#">Justicia Penal</a>
                    <a href="#">Conservación y Derechos de los Animales</a>
                    <a href="#">Gobierno Nacional</a>
                    <a href="#">Bienestar de Familias y Niños</a>
                    <a href="#">Entretenimiento y Medios</a>
                    <a href="#">Bienestar de los Animales</a>
                    <a href="#">Derechos de los Animales</a>
                    <a href="#">Justicia Económica</a>
                    <a href="#">Salud Pública</a>
                    <a href="#">Corrupción</a>
                    <a href="#">Biodiversidad de la Fauna</a>
                    <a href="#">Discapacidad</a>
                    <a href="#">Deportes</a>
                    <a href="#">Tecnología</a>
                    <a href="#">Gobierno Regional</a>
                    <a href="#">Derechos de los Niños</a>
                    <a href="#">Acceso a Atención Médica</a>
                    <a href="#">Cuestiones Estudiantiles</a>
                    <a href="#">Conservación de la Fauna</a>
                    <a href="#">Prevención de Delitos</a>
                    <a href="#">Derechos de las Mujeres</a>
                    <a href="#">Deforestación</a>
                    <a href="#">Medio Ambiente</a>
                </div>
            </div>
        </section>

        <section class="cc-section pt-sponsored">
            <div class="container-fluid px-3">
                <h2 class="pt-h2 pt-h2-big">{{ $subtitulo ?? 'peticiones patrocinadas por otros usuarios de Change.org' }}</h2>
                <div class="row g-3 g-lg-4 row-cols-1 row-cols-md-2 row-cols-lg-4">
                    @forelse ($peticiones as $peticion)
                        @include('peticiones._card', ['peticion' => $peticion])
                    @empty
                        <div class="col-12"><p class="text-secondary">Todavía no hay peticiones para mostrar.</p></div>
                    @endforelse
                </div>
                @if (method_exists($peticiones, 'links'))
                    <div class="mt-4">{!! $peticiones->links('pagination::bootstrap-5') !!}</div>
                @endif
            </div>
        </section>
    </main>
@endsection
