@extends('layouts.public')
@section('title', $peticion->titulo . ' · Change.org')
@section('content')
    <main>
        <!-- 2. ZONA CON COLUMNA FIJA: hero + aside (firma) + contenido principal -->
        <div class="container-fluid px-3 pd-layout">

            <header class="pd-hero">
                @php $file = $peticion->files->first(); @endphp
                <div class="pd-img">
                    @if ($file)
                        <img src="{{ asset('storage/'.$file->file_path) }}" alt="">
                    @else
                        <div class="pt-noimg h-100"><span class="pt-c">c.</span></div>
                    @endif
                </div>
                <div class="pd-title">
                    <h1>{{ $peticion->titulo }}</h1>
                </div>
            </header>

            <!-- COLUMNA DE FIRMA (fija en escritorio hasta "Opiniones de firmantes") -->
            <aside class="pd-aside" aria-label="Firmar la petición">
                <button class="pd-yellow pd-mbtn d-lg-none" type="button" data-bs-toggle="modal" data-bs-target="#modalFirma">
                    <i class="bi bi-pen"></i> Firma la petición
                </button>

                <p class="pd-count"><span id="countNum">{{ number_format($peticion->firmantes, 0, ',', '.') }}</span> <i class="bi bi-patch-check-fill" aria-hidden="true"></i></p>
                <button class="pd-verified" type="button" data-bs-toggle="collapse" data-bs-target="#verif" aria-expanded="false" aria-controls="verif">
                    Firmas verificadas <i class="bi bi-chevron-down"></i>
                </button>
                <div class="collapse" id="verif">
                    <p class="pd-verif-text">Las firmas verificadas son de personas que han confirmado su identidad por correo electrónico.</p>
                </div>

                <!-- Formulario solo en escritorio -->
                <div class="pd-desk d-none d-lg-block">
                    <hr class="pd-hr">
                    <h2 class="pd-aside-h2">Firma esta petición</h2>
                    @auth
                        <form id="signFormDesk" method="POST" action="{{ route('peticiones.firmar', $peticion->id) }}" data-real="1">
                            @csrf
                            <p class="mb-3">Firmarás como <strong>{{ Auth::user()->name }}</strong>.</p>
                            <button class="pd-yellow" type="submit" id="deskBtn"><i class="bi bi-pen"></i> Firma la petición</button>
                        </form>
                    @else
                        <p class="mb-3">Para firmar esta petición necesitas una cuenta.</p>
                        <a class="pd-yellow text-decoration-none d-block text-center" href="{{ route('login') }}"><i class="bi bi-pen"></i> Inicia sesión para firmar</a>
                    @endauth
                    <p class="pd-legal mt-3">Procesamos tus datos personales de acuerdo con nuestra <a href="#">Política de privacidad</a> y los <a href="#">Términos de uso</a>.</p>
                </div>
            </aside>

            <!-- CONTENIDO PRINCIPAL -->
            <div class="pd-main">

                <!-- Progreso -->
                <div class="pd-progress-wrap">
                    <div class="pd-progress">
                        <span class="pd-chip">Progreso de la petición</span>
                        <p><i class="bi bi-graph-up-arrow"></i> Ganando impulso{{ !empty($peticion->categoria?->nombre) ? ' en '.$peticion->categoria->nombre : '' }}</p>
                    </div>
                    <div class="pd-stats">
                        <div><span>Firmas</span><strong>{{ number_format($peticion->firmantes, 0, ',', '.') }}</strong></div>
                        <div><span>Estado</span><strong>{{ ucfirst($peticion->estado) }}</strong></div>
                    </div>
                </div>

                <!-- El problema -->
                <section class="pd-body">
                    <h2 class="cc-h2">El problema</h2>

                    <p><strong>Destinatario:</strong> {{ $peticion->destinatario }}</p>
                    {!! nl2br(e($peticion->descripcion)) !!}

                    <a href="#" class="pd-report"><i class="bi bi-flag"></i> Denunciar una violación de las políticas</a>
                </section>

                <!-- Creador / contacto -->
                <section id="contacto" class="pd-creator">
                    <hr class="cc-hr mt-0">
                    <div class="pd-creator-flex">
                        <div class="pd-creator-row">
                            <span class="pd-avatar"><i class="bi bi-person-fill"></i></span>
                            <div>
                                <strong>{{ $peticion->user->name ?? 'Anónimo' }}</strong>
                                <span>Creador de la petición</span>
                            </div>
                        </div>
                        <a href="#" class="btn cc-btn-outline pd-media-btn">Consultas de medios de comunicación</a>
                    </div>
                    <hr class="cc-hr mb-0">
                </section>
            </div>
        </div>
        <!-- FIN de la zona con columna fija: aquí la columna deja de estar fija -->

        <!-- 3. OPINIONES DE FIRMANTES -->
        <section class="pd-opinions">
            <div class="container-fluid px-3 pd-wide"><h2 class="cc-h2">Opiniones de firmantes</h2></div>

            <div class="pd-scroller pd-wide" tabindex="0" aria-label="Opiniones de firmantes">
                <article class="pd-quote">
                    <i class="bi bi-quote"></i>
                    <p>Yo sufrí violencia por mi pareja varios años hasta un día que los vecinos llamaron a la policía vino GC Y LOCAL entraron en la casa y yo estaba…</p>
                    <a href="#">Ver el texto completo</a>
                    <div class="pd-who"><strong>Victoria,</strong> Las Palmas de Gran Canaria</div>
                    <div class="pd-actions"><button type="button" class="pd-like" aria-label="Me gusta"><i class="bi bi-heart"></i> <span>9</span></button><button type="button" aria-label="Más opciones"><i class="bi bi-three-dots"></i></button></div>
                </article>

                <article class="pd-quote">
                    <i class="bi bi-quote"></i>
                    <p>Yo sufro de violencia intrafamiliar y he buscado ayuda en el ayuntamiento y me han revictimizado, y la situación empeora cuando…</p>
                    <a href="#">Ver el texto completo</a>
                    <div class="pd-who"><strong>Ysabel,</strong> Sevilla</div>
                    <div class="pd-actions"><button type="button" class="pd-like" aria-label="Me gusta"><i class="bi bi-heart"></i> <span>1</span></button><button type="button" aria-label="Más opciones"><i class="bi bi-three-dots"></i></button></div>
                </article>

                <article class="pd-quote">
                    <i class="bi bi-quote"></i>
                    <p>El gobierno tiene que hacer algo YA. No puede seguir existiendo esto, es muy triste leer comentarios de mujeres que han sufrido esto. Y…</p>
                    <a href="#">Ver el texto completo</a>
                    <div class="pd-who"><strong>Marta,</strong> Santander</div>
                    <div class="pd-actions"><button type="button" class="pd-like" aria-label="Me gusta"><i class="bi bi-heart"></i></button><button type="button" aria-label="Más opciones"><i class="bi bi-three-dots"></i></button></div>
                </article>

                <article class="pd-quote">
                    <i class="bi bi-quote"></i>
                    <p>Me ha ATERRADO leer este testimonio… Y luego dicen que las mujeres “nos lo inventamos” y que “queremos beneficios”…</p>
                    <a href="#">Ver el texto completo</a>
                    <div class="pd-who"><strong>Cristina,</strong> Madrid</div>
                    <div class="pd-actions"><button type="button" class="pd-like" aria-label="Me gusta"><i class="bi bi-heart"></i> <span>6</span></button><button type="button" aria-label="Más opciones"><i class="bi bi-three-dots"></i></button></div>
                </article>

                <article class="pd-quote">
                    <i class="bi bi-quote"></i>
                    <p>Yo también soy mujer de violencia de género.</p>
                    <div class="pd-who"><strong>Maria nieves,</strong> Cruz grande 16 la rosa</div>
                    <div class="pd-actions"><button type="button" class="pd-like" aria-label="Me gusta"><i class="bi bi-heart"></i> <span>2</span></button><button type="button" aria-label="Más opciones"><i class="bi bi-three-dots"></i></button></div>
                </article>

                <article class="pd-quote pd-quote-cta">
                    <img src="{{ asset('vendor/img/comentario.png') }}" alt="">
                    <p>¡Firma la causa y comparte por qué te importa!</p>
                </article>
            </div>

            <div class="container-fluid px-3 pd-wide pd-all">
                <a href="#" class="btn cc-btn-outline">Consulta la opinión de todos los firmantes</a>
            </div>
        </section>

        <!-- 4. ACTUALIZACIONES -->
        <section class="cc-section container-fluid px-3 pd-wrap pd-updates-sec">
            <div class="pd-col">
                <hr class="cc-hr mt-0 mb-4 d-none d-lg-block">
                <h2 class="cc-h2">Actualizaciones de la petición</h2>
                <div class="pd-updates">
                    <div class="pd-update"><span class="pd-ico"><i class="bi bi-pen"></i></span><div><strong>{{ number_format($peticion->firmantes, 0, ',', '.') }} firmantes</strong><small>actualmente</small></div></div>
                    <div class="pd-update"><span class="pd-ico"><i class="bi bi-pen"></i></span><div><strong>{{ $peticion->user->name ?? 'Anónimo' }} ha lanzado esta petición</strong><small>{{ $peticion->created_at?->diffForHumans() ?? '' }}</small></div></div>
                </div>
            </div>
        </section>

        <!-- 5. COMPARTIR -->
        <section class="cc-section pt-0 container-fluid px-3 pd-wrap" id="compartir">
            <div class="pd-col">
                <h2 class="cc-h2">Compartir esta petición</h2>

                <div class="pd-share-row">
                    <div class="pd-qr">
                        <div class="pd-qr-row">
                            <img src="{{ asset('vendor/img/qr-code.png') }}" alt="Código QR de la petición">
                            <p>Comparte esta petición en persona o usa el código QR en tu propio material.</p>
                        </div>
                        <a href="{{ asset('vendor/img/qr-code.png') }}" download class="btn cc-btn-outline w-100">Descargar código QR</a>
                    </div>

                    <div class="pd-share-grid" id="shareGrid">
                        <button type="button" class="pd-share" data-copy><span class="pd-circle bg-grey"><i class="bi bi-link-45deg"></i></span>Copiar enlace</button>
                        <button type="button" class="pd-share d-lg-none" data-native><span class="pd-circle bg-grey"><i class="bi bi-box-arrow-up"></i></span>Compartir a…</button>
                        <a class="pd-share" href="#"><span class="pd-circle" style="background:#25d366"><i class="bi bi-whatsapp"></i></span>WhatsApp</a>
                        <a class="pd-share" href="#"><span class="pd-circle" style="background:#1877f2"><i class="bi bi-facebook"></i></span>Facebook</a>
                        <a class="pd-share d-lg-none" href="#"><span class="pd-circle" style="background:linear-gradient(45deg,#feda75,#d62976,#4f5bd5)"><i class="bi bi-instagram"></i></span>Instagram</a>
                        <a class="pd-share" href="#"><span class="pd-circle" style="background:#e9e9e9;color:#000"><i class="bi bi-twitter-x"></i></span>X</a>
                        <a class="pd-share" href="#"><span class="pd-circle bg-grey"><i class="bi bi-envelope"></i></span>Email</a>
                        <a class="pd-share d-lg-none" href="#"><span class="pd-circle" style="background:#0a84ff"><i class="bi bi-messenger"></i></span>Messenger</a>
                        <a class="pd-share d-lg-none" href="#"><span class="pd-circle bg-grey"><i class="bi bi-chat-square"></i></span>Texto</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. PIE DE LA PETICIÓN -->
        <section class="container-fluid px-3 pd-wrap pd-meta">
            <div class="pd-col">
                <hr class="cc-hr mt-0">
                <p class="mb-3">Petición creada{{ $peticion->created_at ? ' el '.$peticion->created_at->translatedFormat('j \\d\\e F \\d\\e Y') : '' }}</p>
                <hr class="cc-hr mt-0">
                <nav aria-label="Migas de pan" class="pd-crumbs">
                    <a href="{{ route('home') }}">Change.org</a><i class="bi bi-chevron-right"></i>
                    <a href="{{ route('peticiones.index') }}">Tema</a><i class="bi bi-chevron-right"></i>
                    @if (!empty($peticion->categoria?->nombre))<a href="{{ route('peticiones.index') }}">{{ $peticion->categoria->nombre }}</a><i class="bi bi-chevron-right"></i>@endif
                </nav>
                <p class="mt-3 mb-0">{{ $peticion->titulo }}</p>
                <hr class="cc-hr mb-0">
            </div>
        </section>

        <!-- 7. OTRAS PETICIONES -->
        @if (isset($populares) && $populares->count())
            <section id="populares" class="cc-section container-fluid px-3">
                <h2 class="cc-h2 pd-h2-lg">Peticiones populares</h2>
                <div class="row g-3 g-lg-4 row-cols-1 row-cols-md-2 row-cols-lg-4">
                    @foreach ($populares as $otra)
                        @include('peticiones._card', ['peticion' => $otra])
                    @endforeach
                </div>
            </section>
        @else
            <section id="populares" class="cc-section container-fluid px-3"></section>
        @endif
    </main>

    <!-- SOLO MÓVIL/TABLETA: barra fija inferior -->
    <div class="pd-bar" id="stickyBar">
        <button type="button" class="pd-blue"><i class="bi bi-hand-fist"></i> Apoyar ahora</button>
        <button type="button" class="pd-yellow" data-bs-toggle="modal" data-bs-target="#modalFirma"><i class="bi bi-pen"></i> Firma la petición</button>
    </div>

    <!-- SOLO MÓVIL/TABLETA: botón flotante compartir -->
    <button type="button" class="pd-fab" id="shareFab" aria-label="Compartir esta petición"
            data-bs-toggle="offcanvas" data-bs-target="#shareSheet">
        <i class="bi bi-box-arrow-up"></i>
    </button>

    <div class="offcanvas offcanvas-bottom pd-sheet" tabindex="-1" id="shareSheet" aria-labelledby="shareTitle">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title h5" id="shareTitle">Compartir esta petición</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
        </div>
        <div class="offcanvas-body"><div class="pd-share-grid" id="shareSheetGrid"></div></div>
    </div>

    <!-- MODAL FIRMAR (móvil/tableta) -->
    <div class="modal fade" id="modalFirma" tabindex="-1" aria-labelledby="firmaTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content pd-modal">
                <div class="modal-header border-0">
                    <h2 class="modal-title h5" id="firmaTitle">Firma esta petición</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                @auth
                    <form id="signForm" method="POST" action="{{ route('peticiones.firmar', $peticion->id) }}" data-real="1">
                        @csrf
                        <div class="modal-body">
                            <p class="mb-0">Firmarás como <strong>{{ Auth::user()->name }}</strong>.</p>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" class="pd-yellow w-100"><i class="bi bi-pen"></i> Firmar</button>
                        </div>
                    </form>
                @else
                    <div class="modal-body"><p class="mb-0">Para firmar esta petición necesitas una cuenta.</p></div>
                    <div class="modal-footer border-0">
                        <a href="{{ route('login') }}" class="pd-yellow w-100 text-decoration-none text-center"><i class="bi bi-pen"></i> Inicia sesión para firmar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

@endsection
