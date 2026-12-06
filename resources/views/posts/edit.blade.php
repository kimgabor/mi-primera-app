@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="mb-0">Editar Post</h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('posts.update', $post->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="categoria_id" class="form-label fw-bold">Categoría:</label>
                            <select id="categoria_id" name="categoria_id" class="form-select">
                                <option value="">Selecciona una categoría</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $post->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Título:</label>
                            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $post->title) }}">
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label fw-bold">Contenido:</label>
                            <textarea id="body" name="body" rows="5" class="form-control">{{ old('body', $post->body) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold d-block">Etiquetas:</label>
                            <div class="d-flex flex-wrap gap-3">
                                @php
                                    $seleccionadas = old('etiquetas', $post->etiquetas->pluck('id')->toArray());
                                @endphp
                                @forelse ($etiquetas as $etiqueta)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="etiquetas[]" value="{{ $etiqueta->id }}" id="etiqueta_{{ $etiqueta->id }}"
                                            {{ in_array($etiqueta->id, $seleccionadas) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="etiqueta_{{ $etiqueta->id }}">
                                            {{ $etiqueta->nombre }}
                                        </label>
                                    </div>
                                @empty
                                    <small class="text-muted">No hay etiquetas registradas aún.</small>
                                @endforelse
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                            <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection