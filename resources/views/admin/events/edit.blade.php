@extends('layout.layout')

@php
    $title = 'Editar evento';
    $subTitle = 'Agenda Cultural';
@endphp

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Main form --}}
    <div class="xl:col-span-2">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5 border-b border-gray-100 flex items-center justify-between">
                <h6 class="font-semibold mb-0 dark:text-white">Editar evento</h6>
                <a href="{{ route('admin.eventos.index') }}" class="text-sm text-neutral-500 hover:text-primary-600">
                    ← Volver
                </a>
            </div>
            <div class="card-body p-5">

                @if($errors->any())
                <div class="alert alert-danger py-2 mb-4">
                    <ul class="mb-0 ps-3 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('admin.eventos.update', $evento) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Título <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title') ?: $evento->title }}" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Descripción</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') ?: $evento->description }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="form-label text-sm font-medium">Fecha y hora de inicio <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="starts_at" class="form-control"
                                   value="{{ old('starts_at') ?: $evento->starts_at->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div>
                            <label class="form-label text-sm font-medium">Fecha y hora de fin</label>
                            <input type="datetime-local" name="ends_at" class="form-control"
                                   value="{{ old('ends_at') ?: ($evento->ends_at ? $evento->ends_at->format('Y-m-d\TH:i') : '') }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="form-label text-sm font-medium">Lugar</label>
                            <input type="text" name="location" class="form-control"
                                   value="{{ old('location') ?: $evento->location }}">
                        </div>
                        <div>
                            <label class="form-label text-sm font-medium">Organizador</label>
                            <input type="text" name="organizer" class="form-control"
                                   value="{{ old('organizer') ?: $evento->organizer }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Enlace externo</label>
                        <input type="url" name="link" class="form-control"
                               value="{{ old('link') ?: $evento->link }}" placeholder="https://...">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Imagen del evento</label>
                        @if($evento->image)
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ asset('storage/'.$evento->image) }}" alt="{{ $evento->title }}"
                                 style="height:64px;width:100px;object-fit:cover;border-radius:4px;border:1px solid #E5E7EB;">
                            <span class="text-xs text-neutral-400">Imagen actual</span>
                        </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="text-xs text-neutral-400 mt-1">Dejar vacío para conservar la imagen actual. JPG, PNG o WebP. Máx. 2 MB.</div>
                    </div>

                    <div class="mb-5">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                   {{ (old('is_active') !== null ? old('is_active') : $evento->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label text-sm" for="is_active">Evento activo (visible en el portal)</label>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <a href="{{ route('admin.eventos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Danger zone --}}
    <div>
        <div class="card shadow-none border border-danger-200 dark:border-red-700 rounded-lg">
            <div class="card-header py-3 px-5 border-b border-danger-100 dark:border-red-700">
                <h6 class="font-semibold mb-0 text-danger-600 text-sm">Zona de peligro</h6>
            </div>
            <div class="card-body p-5">
                <p class="text-sm text-neutral-500 dark:text-neutral-300 mb-4">
                    Eliminar este evento es una acción permanente y no se puede deshacer.
                </p>
                <form method="POST" action="{{ route('admin.eventos.destroy', $evento) }}"
                      onsubmit="return confirm('¿Seguro que deseas eliminar este evento?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-full">
                        <iconify-icon icon="solar:trash-bin-trash-linear" class="me-1"></iconify-icon>
                        Eliminar evento
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection
