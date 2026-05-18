@extends('layout.layout')
@section('title', 'Nuevo autor')

@php
    $title = 'Nuevo autor';
    $subTitle = 'Autores';
@endphp

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="w-full">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5 border-b border-gray-100 flex items-center justify-between">
                <h6 class="font-semibold mb-0 dark:text-white">Nuevo autor</h6>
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

                <form method="POST" action="{{ route('admin.autores.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" placeholder="Nombre completo" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" placeholder="correo@ejemplo.com">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Biografía</label>
                        <textarea name="bio" class="form-control" rows="3"
                                  placeholder="Breve descripción del autor...">{{ old('bio') }}</textarea>
                        <div class="text-xs text-neutral-400 mt-1">Máximo 500 caracteres</div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label text-sm font-medium">Foto</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <div class="text-xs text-neutral-400 mt-1">JPG, PNG o WebP. Máximo 1MB.</div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="btn btn-primary">Crear autor</button>
                        <a href="{{ route('admin.autores.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
