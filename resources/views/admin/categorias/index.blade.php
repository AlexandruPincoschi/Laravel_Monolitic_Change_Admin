@extends('layouts.admin')
@section('title', 'Categorías')
@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="adm-title mb-0">Categorías</h1>
        <a href="{{ route('admin.categorias.create') }}" class="adm-yellow">Agregar categoría</a>
    </div>

    <div class="adm-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Peticiones</th>
                    <th class="text-end">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categorias as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->nombre }}</td>
                        <td>{{ $c->peticiones_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categorias.show', $c->id) }}" class="btn cc-btn-outline btn-sm">Ver</a>
                            <a href="{{ route('admin.categorias.edit', $c->id) }}" class="btn btn-danger btn-sm">Update</a>
                            <form method="post" action="{{ route('admin.categorias.delete', $c->id) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('¿Eliminar esta categoría?')" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">No hay categorías.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{!! $categorias->links('pagination::bootstrap-5') !!}</div>
@endsection
