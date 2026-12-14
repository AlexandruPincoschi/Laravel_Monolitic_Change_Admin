@extends('layouts.admin')
@section('title', 'Peticiones')
@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="adm-title mb-0">Peticiones</h1>
        <a href="{{ route('admin.peticiones.create') }}" class="adm-yellow">Agregar petición</a>
    </div>

    @forelse($peticiones as $peticion)
        @php $img = $peticion->files->first(); @endphp
        <div class="adm-card p-0 overflow-hidden mb-3">
            <div class="row g-0">
                <div class="col-md-3">
                    @if($img)
                        <img class="adm-thumb" src="{{ asset('storage/'.$img->file_path) }}" alt="">
                    @else
                        <div class="pt-noimg h-100"><span class="pt-c">c.</span></div>
                    @endif
                </div>
                <div class="col-md-9 p-3">
                    <h2 class="h5 mb-2" style="font-family:'Nunito Sans',sans-serif;font-weight:800">{{ $peticion->titulo }}</h2>
                    <p class="mb-2">{{ Str::limit(strip_tags($peticion->descripcion), 200) }}</p>
                    <p class="mb-1"><strong>Destinatario:</strong> {{ $peticion->destinatario }}</p>
                    <p class="mb-1"><strong>Firmantes:</strong> {{ $peticion->firmantes }}</p>
                    <p class="mb-3"><strong>Estado:</strong> {{ $peticion->estado }}</p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="btn cc-btn-outline btn-sm">Ver detalle</a>
                        <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-danger btn-sm">Update</a>
                        <form method="post" action="{{ route('admin.peticiones.delete', $peticion->id) }}" class="m-0">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('¿Eliminar esta petición?')" type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-secondary">No hay peticiones.</p>
    @endforelse

    {!! $peticiones->links('pagination::bootstrap-5') !!}
@endsection
