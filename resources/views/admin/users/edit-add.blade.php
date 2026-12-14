@extends('layouts.admin')
@section('title', isset($user) ? 'Editar usuario' : 'Nuevo usuario')
@section('content')
    <h1 class="adm-title">{{ isset($user) ? 'Editar usuario #'.$user->id : 'Nuevo usuario' }}</h1>

    <form method="POST" class="adm-card"
          action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}">
        @csrf
        @isset($user) @method('PUT') @endisset

        <span class="cr-redline"></span>

        <div class="mb-3">
            <label for="name" class="cr-label">Nombre</label>
            <input id="name" name="name" class="form-control" required value="{{ old('name', $user->name ?? '') }}">
        </div>
        <div class="mb-3">
            <label for="email" class="cr-label">Email</label>
            <input id="email" type="email" name="email" class="form-control" required value="{{ old('email', $user->email ?? '') }}">
        </div>
        <div class="mb-3">
            <label for="role" class="cr-label">Rol</label>
            <select id="role" name="role" class="form-select" required>
                <option value="1" @selected(old('role', $user->role ?? 1) == 1)>Usuario</option>
                <option value="2" @selected(old('role', $user->role ?? 1) == 2)>Administrador</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="password" class="cr-label">
                {{ isset($user) ? 'Nueva contraseña' : 'Contraseña' }}
                @isset($user)<small class="text-secondary">(vacía = no cambiar)</small>@endisset
            </label>
            <input id="password" type="password" name="password" class="form-control"
                   autocomplete="new-password" {{ isset($user) ? '' : 'required' }}>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="adm-yellow">{{ isset($user) ? 'Guardar cambios' : 'Crear usuario' }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn cc-btn-outline">Cancelar</a>
        </div>
    </form>
@endsection
