@extends('layout.layout')

@php
    $title = 'Nuevo evento';
    $subTitle = 'Agenda Cultural';
@endphp

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Main form --}}
    <div class="xl:col-span-2">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5 border-b border-gray-100 flex items-center justify-between">
                <h6 class="font-semibold mb-0 dark:text-white">Nuevo evento</h6>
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

                <form method="POST" action="{{ route('admin.eventos.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Título <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                               placeholder="Ej. Concierto de Jazz en el Centro" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Descripción</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Breve descripción del evento...">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="form-label text-sm font-medium">Fecha y hora de inicio <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="starts_at" class="form-control"
                                   value="{{ old('starts_at') }}" required>
                        </div>
                        <div>
                            <label class="form-label text-sm font-medium">Fecha y hora de fin</label>
                            <input type="datetime-local" name="ends_at" class="form-control"
                                   value="{{ old('ends_at') }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="form-label text-sm font-medium">Lugar</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location') }}"
                                   placeholder="Ej. Teatro de la Ciudad">
                        </div>
                        <div>
                            <label class="form-label text-sm font-medium">Organizador</label>
                            <input type="text" name="organizer" class="form-control" value="{{ old('organizer') }}"
                                   placeholder="Ej. IMAC">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Enlace externo</label>
                        <input type="url" name="link" class="form-control" value="{{ old('link') }}"
                               placeholder="https://...">
                    </div>

                    <div class="mb-5">
                        <label class="form-label text-sm font-medium">Imagen del evento</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="text-xs text-neutral-400 mt-1">JPG, PNG o WebP. Máx. 2 MB.</div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="btn btn-primary">Crear evento</button>
                        <a href="{{ route('admin.eventos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Tips panel --}}
    <div>
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5 border-b border-gray-100">
                <h6 class="font-semibold mb-0 dark:text-white text-sm">Consejos</h6>
            </div>
            <div class="card-body p-5 text-sm text-neutral-500 dark:text-neutral-300" style="line-height:1.7;">
                <p class="mb-3">
                    <iconify-icon icon="solar:calendar-linear" class="text-primary-500 me-1"></iconify-icon>
                    Los eventos se muestran en la <strong>Agenda Cultural</strong> del portal público cuando están activos y su fecha de inicio es hoy o posterior.
                </p>
                <p class="mb-3">
                    <iconify-icon icon="solar:link-linear" class="text-primary-500 me-1"></iconify-icon>
                    El enlace externo permite redirigir al visitante a una página de registro o más información.
                </p>
                <p>
                    <iconify-icon icon="solar:eye-linear" class="text-primary-500 me-1"></iconify-icon>
                    Los eventos inactivos no se muestran en el portal aunque su fecha sea futura.
                </p>
            </div>
        </div>
    </div>

</div>

@endsection
