@extends('layout.layout')
@section('title', 'Editar autor')

@php
    $title = 'Editar autor';
    $subTitle = 'Autores';
@endphp

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="w-full">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5 border-b border-gray-100 flex items-center justify-between">
                <h6 class="font-semibold mb-0 dark:text-white">Editar: {{ $autore->name }}</h6>
                <a href="{{ route('admin.autores.index') }}" class="text-sm text-neutral-500 hover:text-primary-600">← Volver</a>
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

                <form method="POST" action="{{ route('admin.autores.update', $autore) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') ?: $autore->name }}" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') ?: $autore->email }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Biografía</label>
                        <textarea name="bio" class="form-control" rows="3">{{ old('bio') ?: $autore->bio }}</textarea>
                        <div class="text-xs text-neutral-400 mt-1">Máximo 500 caracteres</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Foto</label>
                        @if($autore->photo)
                        <div class="flex items-center gap-3 mb-2">
                            <img src="{{ asset('storage/'.$autore->photo) }}" alt="{{ $autore->name }}"
                                 style="width:56px;height:56px;border-radius:50%;object-fit:cover;">
                            <span class="text-xs text-neutral-400">Foto actual. Sube una nueva para reemplazarla.</span>
                        </div>
                        @endif
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <div class="text-xs text-neutral-400 mt-1">JPG, PNG o WebP. Máximo 1MB.</div>
                    </div>

                    <div class="mb-5">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                                   {{ (old('is_active') !== null ? old('is_active') : $autore->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label text-sm" for="is_active">
                                Autor activo (puede ser asignado a notas)
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <a href="{{ route('admin.autores.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>

        {{-- Zona de peligro --}}
        <div class="card shadow-none border border-danger-200 rounded-lg mt-4">
            <div class="card-body p-4 flex items-center justify-between gap-4">
                <div>
                    <div class="font-semibold text-sm text-danger-600">Eliminar autor</div>
                    <div class="text-xs text-neutral-500 mt-1">Las notas de este autor quedarán sin asignar.</div>
                </div>
                <form method="POST" action="{{ route('admin.autores.destroy', $autore) }}"
                      onsubmit="return confirm('¿Eliminar a {{ addslashes($autore->name) }}? Esta acción no se puede deshacer.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm flex-shrink-0">Eliminar</button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
