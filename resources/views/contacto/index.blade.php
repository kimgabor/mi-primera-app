@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Mensajes de Contacto</h2>
            <p class="text-muted mb-0">Bandeja de mensajes recibidos en el blog.</p>
        </div>
        <a href="{{ route('contacto.create') }}" class="btn btn-primary">+ Nuevo Mensaje</a>
    </div>
    <div class="row g-3">
        @forelse ($mensajes as $mensaje)
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-1">{{ $mensaje->nombre }}</h5>
                                <h6 class="card-subtitle mb-2 text-muted">{{ $mensaje->email }}</h6>
                            </div>
                            <small class="text-muted">{{ $mensaje->created_at->format('d/m/Y') }}</small>
                        </div>
                        <p class="card-text mt-2">{{ $mensaje->mensaje }}</p>
                        <div class="d-flex justify-content-end gap-2 mt-3 pt-2 border-top">
                            <a href="{{ route('contacto.edit', $mensaje->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form method="POST" action="{{ route('contacto.destroy', $mensaje->id) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este mensaje?');">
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
                <div class="alert alert-info mb-0">No hay mensajes de contacto registrados todavía.</div>
            </div>
        @endforelse
    </div>
@endsection