@extends('layout.layout')
@section('title', 'Secciones')

@php
    $title = 'Categorías';
    $subTitle = 'Contenido';
@endphp

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show py-2 mb-4" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg overflow-hidden">
    <div class="card-header py-3 px-5 border-b border-gray-100 flex items-center justify-between">
        <h6 class="font-semibold mb-0 dark:text-white">Categorías ({{ $categories->count() }})</h6>
        <a href="{{ route('admin.categorias.create') }}" class="btn btn-primary btn-sm">+ Nueva categoría</a>
    </div>
    <div class="overflow-x-auto">
        <table class="table table-sm align-middle mb-0 w-full" style="font-size:.85rem;">
            <thead class="table-light">
                <tr>
                    <th class="ps-5">Nombre</th>
                    <th>Color</th>
                    <th class="text-center">Notas</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end pe-5">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="ps-5 font-medium">{{ $cat->name }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <span style="display:inline-block;width:18px;height:18px;border-radius:4px;background:{{ $cat->color }};flex-shrink:0;"></span>
                            <code class="text-xs text-neutral-500">{{ $cat->color }}</code>
                        </div>
                    </td>
                    <td class="text-center">{{ $cat->articles_count }}</td>
                    <td class="text-center">
                        @if($cat->is_active)
                            <span class="badge bg-success-100 text-success-600" style="font-size:.72rem;">Activa</span>
                        @else
                            <span class="badge bg-neutral-100 text-neutral-500" style="font-size:.72rem;">Inactiva</span>
                        @endif
                    </td>
                    <td class="text-end pe-5 text-nowrap">
                        <a href="{{ route('admin.categorias.edit', $cat) }}"
                           class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.75rem;">
                            <iconify-icon icon="solar:pen-linear" class="me-1"></iconify-icon>Editar
                        </a>
                        <form method="POST" action="{{ route('admin.categorias.destroy', $cat) }}"
                              style="display:inline-block"
                              onsubmit="return confirm('¿Eliminar {{ $cat->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:.75rem;">
                                <iconify-icon icon="solar:trash-bin-trash-linear"></iconify-icon>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-neutral-400 py-6">
                        No hay categorías. <a href="{{ route('admin.categorias.create') }}">Crear la primera</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
