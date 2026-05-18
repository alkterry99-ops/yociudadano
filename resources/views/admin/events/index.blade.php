@extends('layout.layout')

@php
    $title = 'Agenda Cultural';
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
        <h6 class="font-semibold mb-0 dark:text-white">Eventos ({{ $events->count() }})</h6>
        <a href="{{ route('admin.eventos.create') }}" class="btn btn-primary btn-sm">+ Nuevo evento</a>
    </div>
    <div class="overflow-x-auto">
        <table class="table table-sm align-middle mb-0 w-full" style="font-size:.85rem;">
            <thead class="table-light">
                <tr>
                    <th class="ps-5">Título</th>
                    <th>Fecha inicio</th>
                    <th>Lugar</th>
                    <th>Organizador</th>
                    <th class="text-center">Estado</th>
                    <th class="text-end pe-5">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr>
                    <td class="ps-5 font-medium" style="max-width:280px;">
                        <div class="truncate" style="max-width:260px;">{{ $event->title }}</div>
                    </td>
                    <td class="text-nowrap">
                        {{ $event->starts_at->locale('es')->isoFormat('D MMM YYYY, H:mm') }} hrs
                    </td>
                    <td>{{ $event->location ?? '—' }}</td>
                    <td>{{ $event->organizer ?? '—' }}</td>
                    <td class="text-center">
                        @if($event->is_active)
                            <span class="badge bg-success-100 text-success-600" style="font-size:.72rem;">Activo</span>
                        @else
                            <span class="badge bg-neutral-100 text-neutral-500" style="font-size:.72rem;">Inactivo</span>
                        @endif
                    </td>
                    <td class="text-end pe-5 text-nowrap">
                        <a href="{{ route('admin.eventos.edit', $event) }}"
                           class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.75rem;">
                            <iconify-icon icon="solar:pen-linear" class="me-1"></iconify-icon>Editar
                        </a>
                        <form method="POST" action="{{ route('admin.eventos.destroy', $event) }}"
                              style="display:inline-block"
                              onsubmit="return confirm('¿Eliminar este evento?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:.75rem;">
                                <iconify-icon icon="solar:trash-bin-trash-linear"></iconify-icon>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-neutral-400 py-6">
                        No hay eventos. <a href="{{ route('admin.eventos.create') }}">Agregar el primero</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
