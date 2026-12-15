@extends('layouts.admin')
@section('title', 'Usuarios')
@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="adm-title mb-0">Usuarios</h1>
        <a href="{{ route('admin.users.create') }}" class="adm-yellow">Agregar usuario</a>
    </div>

    <div class="adm-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>#</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Peticiones</th><th>Firmas</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->id }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->role == 2 ? 'Admin' : 'Usuario' }}</td>
                        <td>{{ $u->peticiones_count }}</td>
                        <td>{{ $u->firmas_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.show', $u->id) }}" class="btn cc-btn-outline btn-sm">Ver</a>
                            <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-danger btn-sm">Update</a>
                            <form method="post" action="{{ route('admin.users.delete', $u->id) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('¿Eliminar este usuario?')" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{!! $users->links('pagination::bootstrap-5') !!}</div>
@endsection
