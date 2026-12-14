@extends('layouts.public')
@section('title', 'Inicia una petición · Change.org')
@section('content')
    {{-- tu <form id="crearForm"> ... hasta el último modal --}}
    <form id="crearForm" method="POST"
          action="{{ isset($peticion) ? route('peticiones.update', $peticion->id) : route('peticiones.store') }}"
          enctype="multipart/form-data" novalidate>
        @csrf
        @isset($peticion) @method('PUT') @endisset
        @if ($errors->any())
            <div class="alert alert-danger m-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif
        @php $actual = isset($peticion) ? $peticion->files->first() : null; @endphp
        <div class="cr-img {{ $actual ? 'has-img' : '' }}" id="imgBox">
            <img id="imgPrev" class="{{ $actual ? '' : 'd-none' }}"
                 @if ($actual) src="{{ asset('storage/'.$actual->file_path) }}" @endif
                 alt="Vista previa de la imagen de la petición">
        </div>

        <main>

            <!-- COLUMNA CENTRAL (en escritorio: panel oscuro sobre fondo gris) -->
            <div class="cr-col">

                <!-- 2. IMAGEN + TÍTULO -->
                <section class="cr-top">
                    <div class="cr-card">
                        <div class="cr-img" id="imgBox">
                            <img id="imgPrev" class="d-none" alt="Vista previa de la imagen de la petición">
                        </div>

                        <div class="cr-title-block">
                            <div class="cr-inner">
                                <span class="cr-redline"></span>
                                <label for="titulo" class="cr-label">Título</label>
                                <textarea id="titulo" name="titulo" class="cr-title-input" rows="2" maxlength="150" required
                                          placeholder="Tu título único">{{ old('titulo', $peticion->titulo ?? '') }}</textarea>
                                <div class="invalid-feedback" id="tituloErr">Escribe un título para tu petición.</div>
                            </div>
                        </div>

                        <div class="cr-actions">
                            <div class="cr-inner cr-actions-in">
                                <button type="button" class="btn cc-btn-outline" disabled>
                                    <i class="bi bi-image"></i> Crear nueva imagen
                                </button>
                                <button type="button" class="btn cc-btn-outline" id="btnFoto">
                                    <i class="bi bi-upload"></i> Usar mi foto
                                </button>
                                <input type="file" id="foto" name="file" accept="image/*" class="d-none">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 3. LA CAUSA -->
                <section class="cr-section">
                    <div class="cr-inner">
                        <h2 class="cr-h2">La causa</h2>

                        <div class="cr-editor-box">
                            <div class="cr-toolbar" role="toolbar" aria-label="Formato de texto">
                                <button type="button" data-cmd="bold" aria-label="Negrita"><i class="bi bi-type-bold"></i></button>
                                <button type="button" data-cmd="italic" aria-label="Cursiva"><i class="bi bi-type-italic"></i></button>
                                <span class="cr-sep"></span>
                                <button type="button" data-cmd="insertOrderedList" aria-label="Lista numerada"><i class="bi bi-list-ol"></i></button>
                                <button type="button" data-cmd="insertUnorderedList" aria-label="Lista con viñetas"><i class="bi bi-list-ul"></i></button>
                                <span class="cr-sep"></span>
                                <button type="button" data-cmd="createLink" aria-label="Insertar enlace"><i class="bi bi-link-45deg"></i></button>

                                <!-- Solo escritorio -->
                                <span class="cr-sep d-none d-lg-block"></span>
                                <button type="button" class="d-none d-lg-flex" data-cmd="video" aria-label="Insertar vídeo"><i class="bi bi-play-btn"></i></button>
                                <span class="cr-sep d-none d-lg-block"></span>
                                <button type="button" class="d-none d-lg-flex" data-cmd="image" aria-label="Insertar imagen"><i class="bi bi-image"></i></button>
                                <span class="cr-sep d-none d-lg-block"></span>
                                <button type="button" class="d-none d-lg-flex" data-bs-toggle="modal" data-bs-target="#modalAyuda" aria-label="Ayuda"><i class="bi bi-question-circle"></i></button>

                                <!-- Solo móvil: menú "…" -->
                                <span class="cr-sep d-lg-none"></span>
                                <div class="dropdown d-lg-none">
                                    <button type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Más opciones"><i class="bi bi-three-dots"></i></button>
                                    <ul class="dropdown-menu cr-menu">
                                        <li><button type="button" class="dropdown-item" data-cmd="underline">Subrayado</button></li>
                                        <li><button type="button" class="dropdown-item" data-cmd="formatBlock" data-val="blockquote">Cita</button></li>
                                        <li><button type="button" class="dropdown-item" data-cmd="image">Imagen</button></li>
                                        <li><button type="button" class="dropdown-item" data-cmd="removeFormat">Quitar formato</button></li>
                                    </ul>
                                </div>
                            </div>
                            <div id="causa" class="cr-editor" contenteditable="true" role="textbox" style="white-space: pre-wrap"
                                 aria-multiline="true" aria-label="Describe la causa"
                                 data-placeholder="Cuenta por qué es importante esta petición (mínimo 50 caracteres)">{{ old('descripcion', $peticion->descripcion ?? '') }}</div>
                            <input type="hidden" name="descripcion" id="descripcion">
                        </div>
                        <input type="file" id="fotoEditor" accept="image/*" class="d-none">
                        <div class="cr-err" id="causaErr">Escribe al menos 50 caracteres.</div>
                    </div>
                </section>
                <section class="cr-section">
                    <div class="cr-inner">
                        <h2 class="cr-h2">Destinatario y tema</h2>

                        <label for="destinatario" class="cr-label">¿A quién va dirigida la petición?</label>
                        <input type="text" id="destinatario" name="destinatario" value="{{ old('destinatario', $peticion->destinatario ?? '') }}"
                               class="form-control mb-3 @error('destinatario') is-invalid @enderror">
                        @error('destinatario')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                        <label for="categoria_id" class="cr-label">Tema</label>
                        <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
                            <option value="">Elige un tema</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $peticion->categoria_id ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>
                                <button type="submit" class="cr-yellow">{{ isset($peticion) ? 'Guardar cambios' : 'Continuar' }}</button>
                            @endforeach
                        </select>
                        @error('categoria_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </section>
            </div>

            <!-- AVISO DE BORRADOR (al final del contenido, no fijo) -->
            <section class="cr-draft">
                <div class="cr-draft-in">
                    <i class="bi bi-hand-index-thumb"></i>
                    <div class="cr-draft-text">
                        <strong id="draftTitle">Este es un borrador sin guardar</strong>
                        <span id="draftText">¡Continúa para publicar y compartir!</span>
                        <button type="button" class="cr-preview-btn" data-bs-toggle="modal" data-bs-target="#modalPreview">Vista previa de mi petición</button>
                    </div>
                </div>
            </section>

        </main>

        <!-- BARRA FIJA INFERIOR: Volver / Continuar -->
        <div class="cr-fixed">
            <div class="cr-nav">
                <a href="{{ route('peticiones.index') }}" class="btn cc-btn-outline">Volver</a>
                <button type="submit" class="cr-yellow">Continuar</button>
            </div>
        </div>
    </form>

    <!-- MODAL VISTA PREVIA -->
    <div class="modal fade" id="modalPreview" tabindex="-1" aria-labelledby="prevTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content cr-modal">
                <div class="modal-header border-0">
                    <h2 class="modal-title h6" id="prevTitle">Vista previa de tu petición</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <img id="pvImg" class="img-fluid rounded-3 mb-3 d-none" alt="">
                    <h3 class="cr-pv-title" id="pvTitle"></h3>
                    <div id="pvBody" class="cr-pv-body"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL AYUDA (botón "?") -->
    <div class="modal fade" id="modalAyuda" tabindex="-1" aria-labelledby="ayudaTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content cr-modal">
                <div class="modal-header border-0">
                    <h2 class="modal-title h6" id="ayudaTitle">Consejos para escribir tu causa</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <ul class="mb-0">
                        <li>Explica el problema en pocas frases y con datos concretos.</li>
                        <li>Indica qué quieres que cambie y quién puede hacerlo.</li>
                        <li>Usa negrita para las ideas clave y listas para ordenar la información.</li>
                        <li>Añade una imagen o un enlace de vídeo para dar más fuerza a tu historia.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ÉXITO -->
    <div class="modal fade" id="modalOk" tabindex="-1" aria-labelledby="okTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content cr-modal text-center p-3">
                <h2 class="h5" id="okTitle">¡Petición creada!</h2>
                <p class="mb-3">Es una simulación: no se guarda ningún dato.</p>
                <a href="{{ route('peticiones.index') }}" class="cr-yellow text-decoration-none">Ver mi petición</a>
            </div>
        </div>
    </div>
@endsection
