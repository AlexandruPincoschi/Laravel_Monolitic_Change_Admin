@extends('layouts.admin')
@section('title', 'Petición #'.$peticion->id)
@section('content')
    @php $file = $peticion->files->first(); @endphp

    <a href="{{ route('admin.peticiones.index') }}" class="btn btn-link px-0">&larr; Volver al listado</a>

    <article class="adm-card p-0 overflow-hidden">
        @if ($file)
            <img src="{{ asset('storage/'.$file->file_path) }}" alt="" class="adm-thumb" style="max-height:20rem">
        @else
            <div class="pt-noimg"><span class="pt-c">c.</span></div>
        @endif

        <div class="p-3 p-md-4">
            <span class="cr-redline"></span>
            <h1 class="adm-title mb-3">{{ $peticion->titulo }}</h1>

            <div class="pd-stats mb-4">
                <div><span>Firmas</span><strong>{{ number_format($peticion->firmantes, 0, ',', '.') }}</strong></div>
                <div><span>Estado</span><strong>{{ ucfirst($peticion->estado) }}</strong></div>
                <div><span>Categoría</span><strong>{{ $peticion->categoria->nombre ?? '—' }}</strong></div>
            </div>

            <section class="pd-body">
                <p><strong>Destinatario:</strong> {{ $peticion->destinatario }}</p>
                {!! nl2br(e(strip_tags($peticion->descripcion))) !!}
            </section>

            <hr class="cc-hr">
            <div class="pd-creator-row">
                <span class="pd-avatar"><i class="bi bi-person-fill"></i></span>
                <div>
                    <strong>{{ $peticion->user->name ?? 'Anónimo' }}</strong>
                    <span>Creador de la petición</span>
                </div>
            </div>

            @if ($peticion->firmas->isNotEmpty())
                <hr class="cc-hr">
                <h2 class="pt-h2">Firmantes</h2>
                <ul class="mb-0">
                    @foreach ($peticion->firmas as $f)<li>{{ $f->name }} ({{ $f->email }})</li>@endforeach
                </ul>
            @endif
        </div>

        <div class="px-3 px-md-4 pb-3 pb-md-4">
            <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="adm-yellow">Editar</a>
        </div>
    </article>
@endsection
