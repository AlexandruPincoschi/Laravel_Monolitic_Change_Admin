@extends('layouts.public')
@section('title', 'El cambio comienza aquí · Change.org')
@section('content')
    <main>
        <!-- Hero + personas comparten el degradado de fondo -->
        <div class="cc-top">

            <!-- 2. HERO -->
            <section class="cc-hero text-center">
                <div class="container-fluid px-3">
                    <h1 class="cc-h1">El cambio comienza aquí<span class="cc-dot">.</span></h1>
                    <p class="cc-sub">Te ayudaremos a lograr el cambio que quieres ver.</p>

                    <form action="{{ route('peticiones.create') }}" class="cc-start-form">
                        <label for="idea" class="cc-label">Iniciar una petición para…</label>
                        <div class="cc-textbox">
                            <textarea id="idea" rows="3" placeholder="Es muy difícil moverse en silla de ruedas por Toledo"></textarea>
                            <button type="submit" class="cc-go" aria-label="Generar mi petición"><i class="bi bi-arrow-right"></i></button>
                        </div>
                    </form>
                    <a href="{{ route('peticiones.create') }}" class="cc-draft">Ya tengo el borrador de mi petición <i class="bi bi-arrow-right"></i></a>
                </div>
            </section>

            <!-- 3. PERSONAS REALES -->
            <section class="cc-section cc-people-sec text-center">
                <div class="container-fluid px-3">
                    <h2 class="cc-h2">Conoce a personas reales que están transformando sus comunidades.</h2>

                    <div id="citas" class="carousel slide cc-people" data-bs-ride="false" data-bs-interval="false" aria-label="Personas reales">
                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <div class="cc-avatar-wrap">
                                    <img src="{{ asset('vendor/img/persona1.png') }}" alt="" class="cc-avatar">
                                    <span class="cc-trending"><i class="bi bi-circle-fill"></i> Trending!<small>204.522 firmas</small></span>
                                </div>
                                <p class="cc-quote">“No podemos más. Stop guardias médicas de 24 horas”</p>
                            </div>

                            <div class="carousel-item">
                                <div class="cc-avatar-wrap">
                                    <img src="{{ asset('vendor/img/persona2.png') }}" alt="" class="cc-avatar">
                                    <span class="cc-trending"><i class="bi bi-circle-fill"></i> Victory!<small>157.903 firmas</small></span>
                                </div>
                                <p class="cc-quote">Tiene cáncer de mama metastásico y ha logrado que financien su medicación</p>
                            </div>

                            <div class="carousel-item">
                                <div class="cc-avatar-wrap">
                                    <img src="{{ asset('vendor/img/persona3.png') }}" alt="" class="cc-avatar">
                                    <span class="cc-trending"><i class="bi bi-circle-fill"></i> Victory!<small>96.222 firmas</small></span>
                                </div>
                                <p class="cc-quote">Conseguido: sus padres con Alzheimer seguirán juntos en la misma residencia</p>
                            </div>

                            <div class="carousel-item">
                                <div class="cc-avatar-wrap">
                                    <img src="{{ asset('vendor/img/persona4.png') }}" alt="" class="cc-avatar">
                                    <span class="cc-trending"><i class="bi bi-circle-fill"></i> Trending!<small>67.341 firmas</small></span>
                                </div>
                                <p class="cc-quote">“El calor nos mata - Soy barrendera y trabajo a 35º”</p>
                            </div>

                            <div class="carousel-item">
                                <div class="cc-avatar-wrap">
                                    <img src="{{ asset('vendor/img/persona5.png') }}" alt="" class="cc-avatar">
                                    <span class="cc-trending"><i class="bi bi-circle-fill"></i> Trending!<small>100.875 firmas</small></span>
                                </div>
                                <p class="cc-quote">“El asesino de mi hijo tenía 17 años. Pido revisar la Ley del Menor”</p>
                            </div>

                        </div>

                        <button class="cc-arrow cc-arrow-prev" type="button" data-bs-target="#citas" data-bs-slide="prev" aria-label="Anterior">
                            <i class="bi bi-arrow-left"></i>
                        </button>
                        <button class="cc-arrow cc-arrow-next" type="button" data-bs-target="#citas" data-bs-slide="next" aria-label="Siguiente">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </section>
        </div>

        <!-- 4. PASOS -->
        <section class="cc-section cc-steps-sec">
            <div class="container-fluid px-3">
                <h2 class="cc-h2">Usar la plataforma de peticiones n.º 1 es fácil</h2>
                <ol class="cc-steps">
                    <li><span class="cc-num">1</span><div><strong>Crea una petición en dos minutos</strong><small>Más de 2.000 nuevas cada día</small></div></li>
                    <li><span class="cc-num">2</span><div><strong>Consigue apoyo gracias a nuestra gran comunidad</strong><small>Más de 500.000 firmas diarias</small></div></li>
                    <li><span class="cc-num">3</span><div><strong>Llega hasta los responsables gracias a nuestra red</strong><small>Más de 1.000 notificados a diario</small></div></li>
                </ol>

                <div class="accordion cc-acc" id="guias">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#g1" aria-expanded="false" aria-controls="g1">
                                Lee nuestros consejos y guías sobre cómo crear una petición
                            </button>
                        </h3>
                        <div id="g1" class="accordion-collapse collapse" data-bs-parent="#guias">
                            <div class="accordion-body">
                                <a href="#">Crea tu petición <i class="bi bi-arrow-right"></i></a>
                                <a href="#">Reune firmas <i class="bi bi-arrow-right"></i></a>
                                <a href="#">Contacta a los medios <i class="bi bi-arrow-right"></i></a>
                                <a href="#">Involucra al destinatario de la petición <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. CAUSAS -->
        <section class="cc-section cc-causes">
            <div class="container-fluid px-3">
                <div class="cc-causes-head">
                    <div>
                        <h2 class="cc-h2">Apoya causas que te importan</h2>
                        <p class="cc-lead">Encuentra peticiones que afecten a tu comunidad.</p>
                    </div>
                    <a href="{{ route('peticiones.index') }}" class="btn cc-btn-outline d-none d-lg-inline-block">Ver todos los temas</a>
                </div>

                <div class="cc-topics">
                    <a href="{{ route('peticiones.index') }}" class="btn cc-btn-outline">Sanidad <i class="bi bi-arrow-right"></i></a>
                    <a href="{{ route('peticiones.index') }}" class="btn cc-btn-outline">Animales <i class="bi bi-arrow-right"></i></a>
                    <a href="{{ route('peticiones.index') }}" class="btn cc-btn-outline">Medio Ambiente <i class="bi bi-arrow-right"></i></a>
                    <a href="{{ route('peticiones.index') }}" class="btn cc-btn-outline">Educacion <i class="bi bi-arrow-right"></i></a>
                    <a href="{{ route('peticiones.index') }}" class="btn cc-btn-outline">Justicia Economica <i class="bi bi-arrow-right"></i></a>
                </div>

                <div class="row g-3 g-lg-4 row-cols-1 row-cols-md-2 row-cols-lg-4">
                    <div class="col">
                        <a href="{{ route('peticiones.index') }}" class="cc-cause">
                            <img src="{{ asset('vendor/img/peticion1.jpg') }}" alt="">
                            <div class="cc-cause-body">
                                <h3>Adamuz y Urda, nunca más: compromiso de todos los gobiernos con la seguridad…</h3>
                                <p><i class="bi bi-pen"></i> 56.643 firmas</p>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('peticiones.index') }}" class="cc-cause">
                            <img src="{{ asset('vendor/img/peticion2.jpg') }}" alt="">
                            <div class="cc-cause-body">
                                <h3>“Garantizar acceso a terapia hormonal”</h3>
                                <p><i class="bi bi-pen"></i> 48.210 firmas</p>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('peticiones.index') }}" class="cc-cause">
                            <img src="{{ asset('vendor/img/peticion3.jpg') }}" alt="">
                            <div class="cc-cause-body">
                                <h3>Tengo 94 años y llevo 3 meses ingresada. Pongan TV gratis en todos los hospitales</h3>
                                <p><i class="bi bi-pen"></i> 66.185 firmas</p>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('peticiones.index') }}" class="cc-cause">
                            <img src="{{ asset('vendor/img/peticion4.jpg') }}" alt="">
                            <div class="cc-cause-body">
                                <h3>El asesino de mi hijo tenía 17 años. Pido revisar YA la ley del menor para casos graves</h3>
                                <p><i class="bi bi-pen"></i> 100.875 firmas</p>
                            </div>
                        </a>
                    </div>
                </div>

                <a href="{{ route('peticiones.index') }}" class="btn cc-btn-outline w-100 mt-4 d-lg-none">Ver todos los temas</a>
            </div>
        </section>

        <!-- 6. IMPULSADO POR PERSONAS -->
        <section class="cc-section">
            <div class="container-fluid px-3">
                <div class="cc-powered">
                    <img src="{{ asset('vendor/img/impulsado.png') }}" alt="Tres personas bajo la bandera de Change.org">
                    <div class="cc-powered-body">
                        <h2 class="cc-h2 mb-3">Impulsado por personas, no beneficios</h2>
                        <p>Independiente y propiedad de una organización sin ánimo de lucro. Financiada íntegramente por sus miembros en 196 países: sin anuncios, accionistas ni intereses particulares.</p>
                        <a href="#" class="btn cc-btn-outline mt-2">Contribuir</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
