@extends('layout.layout')
@section('title', 'Nueva sección')

@php
    $title = 'Nueva categoría';
    $subTitle = 'Categorías';
@endphp

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 justify-items-start">
    <div class="w-full">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5 border-b border-gray-100 flex items-center justify-between">
                <h6 class="font-semibold mb-0 dark:text-white">Nueva categoría</h6>
                <a href="{{ route('admin.categorias.index') }}" class="text-sm text-neutral-500 hover:text-primary-600">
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

                <form method="POST" action="{{ route('admin.categorias.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label text-sm font-medium">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                               placeholder="Ej. Sociedad" required autofocus>
                    </div>

                    <div class="mb-5">
                        <label class="form-label text-sm font-medium">Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="color" id="colorPicker"
                                   class="form-control form-control-color flex-shrink-0"
                                   value="{{ old('color', '#E85D04') }}"
                                   style="width:44px;height:44px;padding:2px;">
                            <div>
                                <div class="text-sm text-neutral-700 font-medium">Color de la categoría</div>
                                <div class="text-xs text-neutral-400">Se usa en el portal para identificar la sección</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="btn btn-primary">Crear categoría</button>
                        <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
