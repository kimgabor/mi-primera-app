@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Etiquetas</h2>
            <p class="text-muted mb-0">Etiquetas disponibles para clasificar las publicaciones.</p>
        </div>
        <a href="{{ route('etiquetas.create') }}" class="btn btn-primary">+ Nueva Etiqueta</a>
    </div>
    <div class="row g-3">
        @forelse ($etiquetas as $etiqueta)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title mb-2">{{ $etiqueta->nombre }}</h5>
                            <span class="badge bg-secondary">{{ $etiqueta->color }}</span>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-3 pt-2 border-top">
                            <a href="{{ route('etiquetas.edit', $etiqueta->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form method="POST" action="{{ route('etiquetas.destroy', $etiqueta->id) }}" onsubmit="return confirm('¿Seguro que deseas eliminar esta etiqueta?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">No hay etiquetas registradas todavía.</div>
            </div>
        @endforelse
    </div>
@endsection