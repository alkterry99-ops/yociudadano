@extends('layout.layout')
@section('title', 'La Mensual')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show py-2">
    {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between py-2">
        <div>
            <h6 class="mb-0 fw-semibold">La Mensual</h6>
            <div style="font-size:.72rem;color:#9ca3af;">Ediciones mensuales temáticas</div>
        </div>
        <a href="{{ route('admin.mensual.create') }}" class="btn btn-primary btn-sm">+ Nueva edición</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;width:36%;">Título</th>
                    <th style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Mes</th>
                    <th style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Contenido</th>
                    <th style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Estado</th>
                    <th class="text-end" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mensuales as $m)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($m->cover_image_url)
                                <img src="{{ $m->cover_image_url }}" style="width:44px;height:30px;object-fit:cover;border-radius:4px;flex-shrink:0;">
                            @else
                                <div style="width:44px;height:30px;background:#f3f4f6;border-radius:4px;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                                    <iconify-icon icon="solar:calendar-mark-outline" style="color:#9ca3af;font-size:14px;"></iconify-icon>
                                </div>
                            @endif
                            <span class="fw-medium" style="font-size:.85rem;">{{ $m->title }}</span>
                        </div>
                    </td>
                    <td style="font-size:.82rem;">{{ $m->month->translatedFormat('F Y') }}</td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            @if($m->charts_count)
                                <span class="badge" style="background:#EFF6FF;color:#2563EB;font-size:.68rem;">{{ $m->charts_count }} gráf.</span>
                            @endif
                            @if($m->notes_count)
                                <span class="badge" style="background:#F0FDF4;color:#16A34A;font-size:.68rem;">{{ $m->notes_count }} notas</span>
                            @endif
                            @if($m->media_count)
                                <span class="badge" style="background:#FFF7ED;color:#C2410C;font-size:.68rem;">{{ $m->media_count }} media</span>
                            @endif
                            @if($m->downloads_count)
                                <span class="badge" style="background:#F5F3FF;color:#7C3AED;font-size:.68rem;">{{ $m->downloads_count }} desc.</span>
                            @endif
                            @if($m->podcast_file)
                                <span class="badge" style="background:#FDF4FF;color:#9333EA;font-size:.68rem;">🎙 podcast</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($m->is_published)
                            <span class="badge" style="background:#dcfce7;color:#16a34a;font-size:.72rem;">Publicada</span>
                        @else
                            <span class="badge" style="background:#fef9c3;color:#ca8a04;font-size:.72rem;">Borrador</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('portal.mensual.show', $m->slug) }}" target="_blank"
                           class="btn btn-xs btn-outline-secondary py-0 px-2" style="font-size:.75rem;">Ver</a>
                        <a href="{{ route('admin.mensual.edit', $m) }}"
                           class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size:.75rem;">
                            <iconify-icon icon="solar:pen-linear" class="me-1"></iconify-icon>Editar
                        </a>
                        <form method="POST" action="{{ route('admin.mensual.destroy', $m) }}" style="display:inline-block"
                              onsubmit="return confirm('¿Eliminar «{{ addslashes($m->title) }}»?')">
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
                        No hay ediciones aún. <a href="{{ route('admin.mensual.create') }}">Crear la primera</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
