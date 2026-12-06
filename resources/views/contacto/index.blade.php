@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Mensajes de Contacto</h2>
            <p class="text-muted mb-0">Consultas y mensajes recibidos en el blog.</p>
        </div>
        <a href="{{ route('contacto.create') }}" class="btn btn-primary">+ Nuevo Mensaje</a>
    </div>

    <div class="row g-3">
        @forelse ($contactos as $contacto)
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title mb-1">{{ $contacto->nombre }} <small class="text-muted fw-normal">({{ $contacto->email }})</small></h5>
                        </div>

                        <div class="mb-2">
                            @if($contacto->categoria)
                                <a href="{{ route('categorias.show', $contacto->categoria) }}" class="badge bg-secondary text-decoration-none">
                                    {{ $contacto->categoria->nombre }}
                                </a>
                            @else
                                <span class="badge bg-light text-dark border">Sin categoría</span>
                            @endif
                        </div>

                        <p class="card-text text-secondary">{{ $contacto->mensaje }}</p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">Enviado {{ $contacto->created_at->format('d/m/Y') }}</small>
                            <div>
                                <a href="{{ route('contacto.edit', $contacto->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="{{ route('contacto.destroy', $contacto->id) }}" method="POST" class="d-inline">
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
                <div class="alert alert-info mb-0">Todavía no hay mensajes de contacto.</div>
            </div>
        @endforelse
    </div>
@endsection