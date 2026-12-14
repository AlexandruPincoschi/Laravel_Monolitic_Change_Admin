@extends('layouts.admin')
@section('title', isset($peticion) ? 'Editar petición' : 'Nueva petición')
@section('content')
    <h1 class="adm-title">{{ isset($peticion) ? 'Editar petición #'.$peticion->id : 'Nueva petición' }}</h1>

    <form method="POST" enctype="multipart/form-data" class="adm-card"
          action="{{ isset($peticion) ? route('admin.peticiones.update', $peticion->id) : route('admin.peticiones.store') }}">
        @csrf
        @isset($peticion) @method('PUT') @endisset

        <span class="cr-redline"></span>

        <div class="mb-3">
            <label for="titulo" class="cr-label">Título</label>
            <input id="titulo" name="titulo" class="form-control" maxlength="255" required
                   value="{{ old('titulo', $peticion->titulo ?? '') }}">
        </div>
        <div class="mb-3">
            <label for="descripcion" class="cr-label">La causa</label>
            <textarea id="descripcion" name="descripcion" rows="8" class="form-control" required>{{ old('descripcion', $peticion->descripcion ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="destinatario" class="cr-label">Destinatario</label>
            <input id="destinatario" name="destinatario" class="form-control" maxlength="255" required
                   value="{{ old('destinatario', $peticion->destinatario ?? '') }}">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="categoria_id" class="cr-label">Tema (categoría)</label>
                <select id="categoria_id" name="categoria_id" class="form-select" required>
                    <option value="">Elige un tema</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}"
                            @selected(old('categoria_id', $peticion->categoria_id ?? null) == $categoria->id)>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="estado" class="cr-label">Estado</label>
                <select id="estado" name="estado" class="form-select" required>
                    @foreach (['pendiente', 'aceptada'] as $estado)
                        <option value="{{ $estado }}" @selected(old('estado', $peticion->estado ?? 'pendiente') === $estado)>{{ ucfirst($estado) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label for="file" class="cr-label">Imagen {{ isset($peticion) ? '(opcional: sustituye a la actual)' : '' }}</label>
            @if (isset($peticion) && $peticion->files->first())
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$peticion->files->first()->file_path) }}" alt="" style="max-height:160px" class="rounded-3">
                </div>
            @endif
            <input id="file" type="file" name="file" accept="image/*" class="form-control">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="adm-yellow">{{ isset($peticion) ? 'Guardar cambios' : 'Crear petición' }}</button>
            <a href="{{ route('admin.peticiones.index') }}" class="btn cc-btn-outline">Cancelar</a>
        </div>
    </form>
@endsection
