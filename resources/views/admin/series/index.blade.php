@extends('layout.layout')
@section('title', 'Series')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show py-2" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between py-2">
        <h6 class="mb-0 fw-semibold">Series</h6>
        <a href="{{ route('admin.series.create') }}" class="btn btn-primary btn-sm">+ Nueva serie</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Título</th>
                    <th style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Capítulos</th>
                    <th style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Estado</th>
                    <th style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Creada</th>
                    <th class="text-end" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($series as $serie)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($serie->cover_image_url)
                                <img src="{{ $serie->cover_image_url }}" alt="" style="width:40px;height:28px;object-fit:cover;border-radius:4px;flex-shrink:0;">
                            @else
                                <div style="width:40px;height:28px;background:#f3f4f6;border-radius:4px;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                                    <iconify-icon icon="solar:book-outline" style="font-size:14px;color:#9ca3af;"></iconify-icon>
                                </div>
                            @endif
                            <div>
                                <div class="fw-medium" style="font-size:.85rem;">{{ $serie->title }}</div>
                                @if($serie->description)
                                    <div style="font-size:.72rem;color:#9ca3af;" class="text-truncate" style="max-width:300px;">{{ Str::limit($serie->description, 60) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge" style="background:#f3f4f6;color:#374151;font-size:.72rem;">
                            {{ $serie->articles_count }} {{ $serie->articles_count === 1 ? 'capítulo' : 'capítulos' }}
                        </span>
                    </td>
                    <td>
                        @if($serie->is_active)
                            <span class="badge" style="background:#dcfce7;color:#16a34a;font-size:.72rem;">Activa</span>
                        @else
                            <span class="badge" style="background:#f3f4f6;color:#6b7280;font-size:.72rem;">Inactiva</span>
                        @endif
                    </td>
                    <td style="font-size:.78rem;color:#6c757d;">{{ $serie->created_at->format('d/m/Y') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.series.edit', $serie) }}"
                           class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size:.75rem;">
                            <iconify-icon icon="solar:pen-linear" class="me-1"></iconify-icon>Editar
                        </a>
                        <form method="POST" action="{{ route('admin.series.destroy', $serie) }}" style="display:inline-block"
                              onsubmit="return confirm('¿Eliminar la serie «{{ addslashes($serie->title) }}»? Los artículos no se eliminarán.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger py-0 px-2" style="font-size:.75rem;">
                                <iconify-icon icon="solar:trash-bin-trash-linear"></iconify-icon>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-secondary py-5">
                        No hay series aún. <a href="{{ route('admin.series.create') }}">Crear la primera</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
