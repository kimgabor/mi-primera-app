@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Publicaciones del Blog</h2>
            <p class="text-muted mb-0">Artículos recientes sobre diseño y desarrollo.</p>
        </div>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">+ Nuevo Post</a>
    </div>

    <div class="row g-3">
        @forelse ($posts as $post)
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">{{ $post->title }}</h4>

                        <div class="mb-2 d-flex flex-wrap gap-1 align-items-center">
                            @if($post->categoria)
                                <a href="{{ route('categorias.show', $post->categoria) }}" class="badge bg-secondary text-decoration-none">
                                    {{ $post->categoria->nombre }}
                                </a>
                            @else
                                <span class="badge bg-light text-dark border">Sin categoría</span>
                            @endif

                            @foreach ($post->etiquetas as $etiqueta)
                                <span class="badge" style="background-color: {{ $etiqueta->color ?? '#0d6efd' }};">
                                    #{{ $etiqueta->nombre }}
                                </span>
                            @endforeach
                        </div>

                        <p class="card-text text-secondary">{{ $post->body }}</p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">Publicado {{ $post->created_at->format('d/m/Y') }}</small>
                            <div>
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Todavía no hay posts. Crea el primero.</div>
            </div>
        @endforelse
    </div>
@endsection