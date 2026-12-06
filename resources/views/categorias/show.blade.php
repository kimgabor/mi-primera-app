@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Categoría: {{ $categoria->nombre }}</h2>
            <p class="text-muted mb-0">{{ $categoria->descripcion }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">← Posts</a>
            <a href="{{ route('contacto.index') }}" class="btn btn-outline-secondary">← Mensajes</a>
        </div>
    </div>

    <h4 class="mb-3">Publicaciones ({{ $categoria->posts->count() }})</h4>
    <div class="row g-3 mb-5">
        @forelse ($categoria->posts as $post)
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text text-secondary">{{ $post->body }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted">Publicado {{ $post->created_at->format('d/m/Y') }}</small>
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border mb-0">No hay posts en esta categoría.</div>
            </div>
        @endforelse
    </div>

    <h4 class="mb-3">Mensajes de Contacto ({{ $categoria->contactos->count() }})</h4>
    <div class="row g-3">
        @forelse ($categoria->contactos as $contacto)
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-1">{{ $contacto->nombre }} <small class="text-muted fw-normal">({{ $contacto->email }})</small></h5>
                        <p class="card-text text-secondary">{{ $contacto->mensaje }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted">Enviado {{ $contacto->created_at->format('d/m/Y') }}</small>
                            <a href="{{ route('contacto.edit', $contacto->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border mb-0">No hay mensajes en esta categoría.</div>
            </div>
        @endforelse
    </div>
@endsection