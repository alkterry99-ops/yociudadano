@extends('layout.layout')
@section('title', 'Notas')

@push('styles')
<style>
    /* ── Sortable headers ── */
    .th-sort {
        cursor: pointer;
        user-select: none;
        white-space: nowrap;
    }
    .th-sort:hover { color: var(--bs-primary, #4361ee); }
    .sort-icon { display: inline-block; margin-left: 4px; opacity: .35; font-size: .65rem; vertical-align: middle; }
    .sort-icon.active { opacity: 1; }

    /* ── Filter bar ── */
    .filter-bar { background: #f8f9fa; padding: 10px 16px; }
    .filter-bar + .filter-bar { border-top: 1px solid #e9ecef; }
    .card > form + div.filter-bar { border-bottom: 1px solid #e9ecef; }
    .filter-bar .form-control, .filter-bar .form-select { font-size: .82rem; }

    /* ── Table tweaks ── */
    #articles-table th { font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; color: #6c757d; font-weight: 600; }
    #articles-table td { font-size: .82rem; vertical-align: middle; }

    /* ── Pagination info ── */
    .page-info { font-size: .78rem; color: #6c757d; }
    .per-page-select { width: auto; font-size: .78rem; display: inline-block; }

    /* ── Badge colors ── */
    .badge-programada { background: #e0f5fe; color: #0284c7; }
    .badge-publicada  { background: #dcfce7; color: #16a34a; }
    .badge-borrador   { background: #fef9c3; color: #ca8a04; }
</style>
@endpush

@php
    $sortUrl  = fn(string $col) => request()->fullUrlWithQuery([
        'sort' => $col,
        'dir'  => ($sort === $col && $dir === 'desc') ? 'asc' : 'desc',
        'page' => 1,
    ]);
    $sortIcon = fn(string $col) => $sort === $col
        ? '<span class="sort-icon active">' . ($dir === 'asc' ? '↑' : '↓') . '</span>'
        : '<span class="sort-icon">↕</span>';
@endphp

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show py-2" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">

    {{-- ── Fila 1: filtros ── --}}
    <form method="GET" action="{{ route('admin.articulos.index') }}" id="filter-form">
        @if($sort !== 'published_at') <input type="hidden" name="sort" value="{{ $sort }}"> @endif
        @if($dir  !== 'desc')        <input type="hidden" name="dir"  value="{{ $dir }}"> @endif
        <input type="hidden" name="per_page" value="{{ $perPage }}">

        <div class="filter-bar d-flex align-items-center gap-2 flex-wrap">
            <input type="text" name="q" class="form-control form-control-sm"
                   placeholder="Buscar por título…" value="{{ $q }}" style="width:200px;">

            <select name="estado" class="form-select form-select-sm" style="width:148px;">
                <option value="">Todos los estados</option>
                <option value="publicada"  {{ $estado === 'publicada'  ? 'selected' : '' }}>Publicadas</option>
                <option value="programada" {{ $estado === 'programada' ? 'selected' : '' }}>Programadas</option>
                <option value="borrador"   {{ $estado === 'borrador'   ? 'selected' : '' }}>Borradores</option>
            </select>

            <select name="categoria_id" class="form-select form-select-sm" style="width:160px;">
                <option value="">Todas las secciones</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $catId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="autor_id" class="form-select form-select-sm" style="width:152px;">
                <option value="">Todos los autores</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ $autorId == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
            @if($q || $estado || $catId || $autorId)
                <a href="{{ route('admin.articulos.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
            @endif
        </div>
    </form>

    {{-- ── Fila 2: info + per_page + nueva nota ── --}}
    <div class="filter-bar border-top-0 pt-0 d-flex align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="page-info text-nowrap">
                @if($articles->total())
                    {{ $articles->firstItem() }}–{{ $articles->lastItem() }} de {{ $articles->total() }}
                @else
                    0 notas
                @endif
            </span>
            <form method="GET" action="{{ route('admin.articulos.index') }}" style="display:inline;">
                @if($sort !== 'published_at') <input type="hidden" name="sort" value="{{ $sort }}"> @endif
                @if($dir  !== 'desc')        <input type="hidden" name="dir"  value="{{ $dir }}"> @endif
                @if($q)       <input type="hidden" name="q"            value="{{ $q }}"> @endif
                @if($estado)  <input type="hidden" name="estado"       value="{{ $estado }}"> @endif
                @if($catId)   <input type="hidden" name="categoria_id" value="{{ $catId }}"> @endif
                @if($autorId) <input type="hidden" name="autor_id"     value="{{ $autorId }}"> @endif
                <select name="per_page" class="form-select form-select-sm per-page-select"
                        style="width:100px;" onchange="this.form.submit()">
                    @foreach([15, 25, 50, 100] as $n)
                        <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }} / pág</option>
                    @endforeach
                </select>
            </form>
        </div>
        <a href="{{ route('admin.articulos.create') }}" class="btn btn-primary btn-sm text-nowrap">+ Nueva nota</a>
    </div>
    </form>

    {{-- ── Table ── --}}
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0" id="articles-table">
            <thead class="table-light">
                <tr>
                    <th style="width:36%">
                        <a href="{{ $sortUrl('title') }}" class="th-sort text-decoration-none text-reset">
                            Título {!! $sortIcon('title') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('category_id') }}" class="th-sort text-decoration-none text-reset">
                            Sección {!! $sortIcon('category_id') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('author_id') }}" class="th-sort text-decoration-none text-reset">
                            Autor {!! $sortIcon('author_id') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('status') }}" class="th-sort text-decoration-none text-reset">
                            Estado {!! $sortIcon('status') !!}
                        </a>
                    </th>
                    <th>
                        <a href="{{ $sortUrl('published_at') }}" class="th-sort text-decoration-none text-reset">
                            Fecha {!! $sortIcon('published_at') !!}
                        </a>
                    </th>
                    <th class="text-end" style="width:110px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr>
                    <td>
                        <div class="fw-medium lh-sm" style="max-width:340px;">{{ $article->title }}</div>
                        <div class="mt-1 d-flex gap-1">
                            @if($article->is_featured)
                                <span class="badge" style="font-size:.65rem;background:#ede9fe;color:#7c3aed;">Destacada</span>
                            @endif
                            @if($article->is_breaking)
                                <span class="badge" style="font-size:.65rem;background:#fee2e2;color:#dc2626;">Imperdible</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="badge fw-medium" style="font-size:.72rem;background:{{ $article->category->color }}18;color:{{ $article->category->color }};">
                            {{ $article->category->name }}
                        </span>
                    </td>
                    <td class="text-secondary">{{ $article->author->name }}</td>
                    <td>
                        @if($article->is_scheduled)
                            <span class="badge badge-programada" style="font-size:.72rem;">Programada</span>
                        @elseif($article->status === 'published')
                            <span class="badge badge-publicada" style="font-size:.72rem;">Publicada</span>
                        @else
                            <span class="badge badge-borrador" style="font-size:.72rem;">Borrador</span>
                        @endif
                    </td>
                    <td class="text-secondary text-nowrap" style="font-size:.78rem;">
                        @if($article->is_scheduled)
                            <span style="color:#0EA5E9;">🕐 {{ $article->published_at->format('d/m/Y H:i') }}</span>
                        @elseif($article->published_at)
                            {{ $article->published_at->format('d/m/Y') }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.articulos.edit', $article) }}"
                           class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size:.75rem;">
                            <iconify-icon icon="solar:pen-linear" class="me-1"></iconify-icon>Editar
                        </a>
                        <form method="POST" action="{{ route('admin.articulos.destroy', $article) }}"
                              style="display:inline-block"
                              onsubmit="return confirm('¿Eliminar «{{ addslashes($article->title) }}»?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger py-0 px-2" style="font-size:.75rem;">
                                <iconify-icon icon="solar:trash-bin-trash-linear"></iconify-icon>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-5">
                        @if($q || $estado || $catId || $autorId)
                            No hay notas que coincidan con los filtros.
                            <a href="{{ route('admin.articulos.index') }}">Limpiar filtros</a>
                        @else
                            No hay notas aún. <a href="{{ route('admin.articulos.create') }}">Crear la primera</a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ── Pagination ── --}}
    @if($articles->hasPages())
    <div class="card-footer py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="page-info">
            Página {{ $articles->currentPage() }} de {{ $articles->lastPage() }}
            &nbsp;·&nbsp; {{ $articles->total() }} notas en total
        </span>
        {{ $articles->links() }}
    </div>
    @endif
</div>

@endsection
