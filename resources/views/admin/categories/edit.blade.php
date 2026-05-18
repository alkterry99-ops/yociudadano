@extends('layout.layout')
@section('title', 'Editar sección')

@php
    $title = 'Editar categoría';
    $subTitle = 'Categorías';
@endphp

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="w-full">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5 border-b border-gray-100 flex items-center justify-between">
                <h6 class="font-semibold mb-0 dark:text-white">Editar: {{ $categoria->name }}</h6>
                <a href="{{ route('admin.categorias.index') }}" class="text-sm text-neutral-500 hover:text-primary-600">← Volver</a>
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

                <form method="POST" action="{{ route('admin.categorias.update', $categoria) }}">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') ?: $categoria->name }}" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="color"
                                   class="form-control form-control-color flex-shrink-0"
                                   value="{{ old('color') ?: $categoria->color }}"
                                   style="width:44px;height:44px;padding:2px;">
                            <div>
                                <div class="text-sm text-neutral-700 font-medium">Color de la categoría</div>
                                <div class="text-xs text-neutral-400">Se muestra en el portal para identificar la sección</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                                   {{ (old('is_active') !== null ? old('is_active') : $categoria->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label text-sm" for="is_active">
                                Categoría activa (visible en el portal)
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>

        {{-- Zona de peligro separada --}}
        <div class="card shadow-none border border-danger-200 rounded-lg mt-4">
            <div class="card-body p-4 flex items-center justify-between gap-4">
                <div>
                    <div class="font-semibold text-sm text-danger-600">Eliminar categoría</div>
                    <div class="text-xs text-neutral-500 mt-1">Esta acción no se puede deshacer. Las notas de esta categoría quedarán sin asignar.</div>
                </div>
                <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}"
                      onsubmit="return confirm('¿Eliminar {{ addslashes($categoria->name) }}? Esta acción no se puede deshacer.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm flex-shrink-0">Eliminar</button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
