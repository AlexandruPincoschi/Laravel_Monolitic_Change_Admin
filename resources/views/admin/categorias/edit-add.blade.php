@extends('layouts.admin')
@section('title', isset($categoria) ? 'Editar categoría' : 'Nueva categoría')
@section('content')
    <h1 class="adm-title">{{ isset($categoria) ? 'Editar categoría' : 'Nueva categoría' }}</h1>

    <form method="POST" class="adm-card"
          action="{{ isset($categoria) ? route('admin.categorias.update', $categoria->id) : route('admin.categorias.store') }}">
        @csrf
        @isset($categoria) @method('PUT') @endisset

        <span class="cr-redline"></span>

        <div class="mb-4">
            <label for="nombre" class="cr-label">Nombre</label>
            <input id="nombre" name="nombre" class="form-control" maxlength="25" required
                   value="{{ old('nombre', $categoria->nombre ?? '') }}">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="adm-yellow">Guardar</button>
            <a href="{{ route('admin.categorias.index') }}" class="btn cc-btn-outline">Cancelar</a>
        </div>
    </form>
@endsection
