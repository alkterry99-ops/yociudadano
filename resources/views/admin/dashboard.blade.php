@extends('layout.layout')
@section('title', 'Dashboard')

@php
    $title = 'Dashboard';
    $subTitle = 'YoCiudadano';
@endphp

@section('content')

{{-- ── Stat cards ── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">

    {{-- Total notas --}}
    <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full bg-gradient-to-r from-blue-600/10 to-white">
        <div class="card-body p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-medium text-neutral-500 dark:text-white mb-1 text-sm">Total notas</p>
                    <h4 class="mb-0 dark:text-white font-bold">{{ $stats['articles'] }}</h4>
                </div>
                <div class="w-[52px] h-[52px] bg-blue-600 rounded-full flex justify-center items-center flex-shrink-0">
                    <iconify-icon icon="solar:document-text-bold" class="text-white text-2xl"></iconify-icon>
                </div>
            </div>
            <p class="text-sm text-neutral-500 dark:text-white mt-3 mb-0 flex items-center gap-2">
                <span class="inline-flex items-center gap-1 text-success-600">
                    <iconify-icon icon="bxs:up-arrow" class="text-xs"></iconify-icon>
                    {{ $stats['published'] }} publicadas
                </span>
                · {{ $stats['drafts'] }} borradores
            </p>
        </div>
    </div>

    {{-- Categorías --}}
    <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full bg-gradient-to-r from-success-600/10 to-white">
        <div class="card-body p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-medium text-neutral-500 dark:text-white mb-1 text-sm">Categorías</p>
                    <h4 class="mb-0 dark:text-white font-bold">{{ $stats['categories'] }}</h4>
                </div>
                <div class="w-[52px] h-[52px] bg-success-600 rounded-full flex justify-center items-center flex-shrink-0">
                    <iconify-icon icon="solar:tag-bold" class="text-white text-2xl"></iconify-icon>
                </div>
            </div>
            <p class="text-sm mt-3 mb-0">
                <a href="{{ route('admin.categorias.index') }}" class="text-primary-600 hover:underline font-medium">
                    Gestionar categorías →
                </a>
            </p>
        </div>
    </div>

    {{-- Autores --}}
    <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full bg-gradient-to-r from-purple-600/10 to-white">
        <div class="card-body p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-medium text-neutral-500 dark:text-white mb-1 text-sm">Autores</p>
                    <h4 class="mb-0 dark:text-white font-bold">{{ $stats['authors'] }}</h4>
                </div>
                <div class="w-[52px] h-[52px] bg-purple-600 rounded-full flex justify-center items-center flex-shrink-0">
                    <iconify-icon icon="solar:users-group-rounded-bold" class="text-white text-2xl"></iconify-icon>
                </div>
            </div>
            <p class="text-sm mt-3 mb-0">
                <a href="{{ route('admin.autores.index') }}" class="text-primary-600 hover:underline font-medium">
                    Gestionar autores →
                </a>
            </p>
        </div>
    </div>

    {{-- Vistas --}}
    <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full bg-gradient-to-r from-orange-500/10 to-white">
        <div class="card-body p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-medium text-neutral-500 dark:text-white mb-1 text-sm">Vistas totales</p>
                    <h4 class="mb-0 dark:text-white font-bold">{{ number_format($stats['views']) }}</h4>
                </div>
                <div class="w-[52px] h-[52px] bg-orange-500 rounded-full flex justify-center items-center flex-shrink-0">
                    <iconify-icon icon="solar:eye-bold" class="text-white text-2xl"></iconify-icon>
                </div>
            </div>
            <p class="text-sm text-neutral-500 dark:text-white mt-3 mb-0">
                En todas las notas publicadas
            </p>
        </div>
    </div>

</div>

{{-- ── Acciones rápidas + tabla ── --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Tabla notas recientes (2/3) --}}
    <div class="xl:col-span-2 min-w-0">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full overflow-hidden">
            <div class="card-header flex items-center justify-between py-3 px-5">
                <h6 class="font-semibold mb-0 dark:text-white">Notas recientes</h6>
                <a href="{{ route('admin.articulos.create') }}" class="btn btn-primary btn-sm">+ Nueva nota</a>
            </div>
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-sm align-middle mb-0 w-full" style="font-size:.82rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Título</th>
                            <th>Categoría</th>
                            <th>Estado</th>
                            <th class="text-end pe-4">Vistas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentArticles as $article)
                        <tr>
                            <td class="ps-4" style="max-width:240px;">
                                <a href="{{ route('admin.articulos.edit', $article) }}"
                                   class="fw-medium text-neutral-900 hover:text-primary-600 line-clamp-1">
                                    {{ $article->title }}
                                </a>
                                <div class="text-neutral-400 text-xs">{{ $article->author->name }}</div>
                            </td>
                            <td>
                                <span class="badge fw-medium" style="font-size:.7rem;background:{{ $article->category->color }}18;color:{{ $article->category->color }};">
                                    {{ $article->category->name }}
                                </span>
                            </td>
                            <td>
                                @if($article->status === 'published')
                                    <span class="badge bg-success-100 text-success-600" style="font-size:.7rem;">Publicada</span>
                                @else
                                    <span class="badge bg-warning-100 text-warning-600" style="font-size:.7rem;">Borrador</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-neutral-500">{{ number_format($article->views) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-neutral-400 py-6">No hay notas aún.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer py-2 px-5 text-end">
                <a href="{{ route('admin.articulos.index') }}" class="text-primary-600 text-sm font-medium hover:underline">
                    Ver todas las notas →
                </a>
            </div>
        </div>
    </div>

    {{-- Panel derecho (1/3) --}}
    <div class="flex flex-col gap-6">

        {{-- Acciones rápidas --}}
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5">
                <h6 class="font-semibold mb-0 dark:text-white">Acciones rápidas</h6>
            </div>
            <div class="card-body p-4 flex flex-col gap-3">
                <a href="{{ route('admin.articulos.create') }}"
                   class="flex items-center gap-3 p-3 rounded-lg bg-blue-50 hover:bg-blue-100 transition-colors group">
                    <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="solar:add-circle-bold" class="text-white text-lg"></iconify-icon>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-neutral-800 group-hover:text-blue-700">Nueva nota</div>
                        <div class="text-xs text-neutral-500">Crear y publicar una nota</div>
                    </div>
                </a>

                <a href="{{ route('admin.categorias.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg bg-success-50 hover:bg-success-100 transition-colors group">
                    <div class="w-9 h-9 bg-success-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="solar:tag-bold" class="text-white text-lg"></iconify-icon>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-neutral-800 group-hover:text-success-700">Gestionar categorías</div>
                        <div class="text-xs text-neutral-500">{{ $stats['categories'] }} categorías activas</div>
                    </div>
                </a>

                <a href="{{ route('admin.autores.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg bg-purple-50 hover:bg-purple-100 transition-colors group">
                    <div class="w-9 h-9 bg-purple-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="solar:user-bold" class="text-white text-lg"></iconify-icon>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-neutral-800 group-hover:text-purple-700">Gestionar autores</div>
                        <div class="text-xs text-neutral-500">{{ $stats['authors'] }} autores registrados</div>
                    </div>
                </a>

                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center gap-3 p-3 rounded-lg bg-orange-50 hover:bg-orange-100 transition-colors group">
                    <div class="w-9 h-9 bg-orange-500 rounded-lg flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="solar:eye-bold" class="text-white text-lg"></iconify-icon>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-neutral-800 group-hover:text-orange-700">Ver portal</div>
                        <div class="text-xs text-neutral-500">Abrir el portal público</div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Resumen publicaciones --}}
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg">
            <div class="card-header py-3 px-5">
                <h6 class="font-semibold mb-0 dark:text-white">Estado del contenido</h6>
            </div>
            <div class="card-body p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-neutral-600 dark:text-white">Publicadas</span>
                    <span class="font-bold text-success-600">{{ $stats['published'] }}</span>
                </div>
                @php
                    $pct = $stats['articles'] > 0 ? round(($stats['published'] / $stats['articles']) * 100) : 0;
                @endphp
                <div class="w-full bg-neutral-100 rounded-full h-2 mb-4">
                    <div class="bg-success-500 h-2 rounded-full" style="width:{{ $pct }}%"></div>
                </div>

                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-neutral-600 dark:text-white">Borradores</span>
                    <span class="font-bold text-warning-600">{{ $stats['drafts'] }}</span>
                </div>
                @php
                    $pctD = $stats['articles'] > 0 ? round(($stats['drafts'] / $stats['articles']) * 100) : 0;
                @endphp
                <div class="w-full bg-neutral-100 rounded-full h-2">
                    <div class="bg-warning-400 h-2 rounded-full" style="width:{{ $pctD }}%"></div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
