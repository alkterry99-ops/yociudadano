@extends('layout.layout')
@section('title', 'Autores')

@php
    $title = 'Autores';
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
        <h6 class="font-semibold mb-0 dark:text-white">Autores ({{ $authors->count() }})</h6>
        <a href="{{ route('admin.autores.create') }}" class="btn btn-primary btn-sm">+ Nuevo autor</a>
    </div>
    <div class="overflow-x-auto">
        <table class="table table-sm align-middle mb-0 w-full" style="font-size:.85rem;">
            <thead class="table-light">
                <tr>
                    <th class="ps-5">Autor</th>
                    <th>Email</th>
                    <th class="text-center">Notas</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end pe-5">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($authors as $author)
                <tr>
                    <td class="ps-5">
                        <div class="flex items-center gap-2">
                            @if($author->photo)
                                <img src="{{ asset('storage/'.$author->photo) }}" alt=""
                                     style="width:32px;height:32px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                            @else
                                <div style="width:32px;height:32px;border-radius:50%;background:#E85D04;color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.75rem;flex-shrink:0;">
                                    {{ strtoupper(substr($author->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-medium">{{ $author->name }}</span>
                        </div>
                    </td>
                    <td class="text-neutral-500">{{ $author->email ?? '—' }}</td>
                    <td class="text-center">{{ $author->articles_count }}</td>
                    <td class="text-center">
                        @if($author->is_active)
                            <span class="badge bg-success-100 text-success-600" style="font-size:.72rem;">Activo</span>
                        @else
                            <span class="badge bg-neutral-100 text-neutral-500" style="font-size:.72rem;">Inactivo</span>
                        @endif
                    </td>
                    <td class="text-end pe-5 text-nowrap">
                        <a href="{{ route('admin.autores.edit', $author) }}"
                           class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.75rem;">
                            <iconify-icon icon="solar:pen-linear" class="me-1"></iconify-icon>Editar
                        </a>
                        <form method="POST" action="{{ route('admin.autores.destroy', $author) }}"
                              style="display:inline-block"
                              onsubmit="return confirm('¿Eliminar a {{ addslashes($author->name) }}?')">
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
                        No hay autores. <a href="{{ route('admin.autores.create') }}">Crear el primero</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
