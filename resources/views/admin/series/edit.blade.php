@extends('layout.layout')
@section('title', 'Editar serie')

@section('content')
<style>
.field-label { font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9CA3AF;display:block;margin-bottom:6px; }
.form-input { width:100%;border:1.5px solid #E5E7EB;border-radius:8px;padding:10px 14px;font-size:.875rem;font-family:inherit;outline:none;transition:border-color .2s; }
.form-input:focus { border-color:#E85D04; }
.chapter-row { display:flex;align-items:center;gap:10px;padding:10px;background:#FAFAFA;border:1.5px solid #E5E7EB;border-radius:8px;margin-bottom:8px;cursor:grab; }
.chapter-row:active { cursor:grabbing;opacity:.8; }
.chapter-row.removing { opacity:.4; }
.chapter-num { width:36px;height:36px;border:1.5px solid #E5E7EB;border-radius:6px;font-size:.78rem;font-weight:700;text-align:center;padding:0;outline:none;transition:border-color .2s; }
.chapter-num:focus { border-color:#E85D04; }
.chapter-title { flex:1;font-size:.85rem;font-weight:500;color:#111; }
.chapter-cat { font-size:.7rem;padding:2px 7px;border-radius:4px;font-weight:600; }
.btn-remove-chapter { background:none;border:none;color:#9CA3AF;cursor:pointer;padding:4px;border-radius:4px;transition:color .15s; }
.btn-remove-chapter:hover { color:#DC2626; }
.article-add-row { display:flex;gap:8px;margin-top:12px; }
</style>

<form method="POST" action="{{ route('admin.series.update', $series) }}" enctype="multipart/form-data">
@csrf @method('PUT')

<div style="display:grid;grid-template-columns:1fr 400px;gap:24px;align-items:start;">

    {{-- Columna izquierda: datos de la serie --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between py-2">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.series.index') }}" class="text-secondary text-decoration-none" style="font-size:.82rem;">Series</a>
                <span class="text-secondary">/</span>
                <span style="font-size:.82rem;font-weight:600;">{{ $series->title }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('portal.series.show', $series->slug) }}" target="_blank"
                   class="btn btn-outline-secondary btn-sm" style="font-size:.75rem;">Ver en portal</a>
                <button type="submit" class="btn btn-primary btn-sm">Guardar cambios</button>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success py-2 mb-3" style="font-size:.82rem;">{{ session('success') }}</div>
            @endif
            @if($errors->any())
            <div class="alert alert-danger py-2 mb-3">
                <ul class="mb-0 ps-3" style="font-size:.82rem;">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
            @endif

            <div class="mb-3">
                <label class="field-label">Título *</label>
                <input type="text" name="title" class="form-input" value="{{ old('title', $series->title) }}" required>
            </div>

            <div class="mb-3">
                <label class="field-label">Descripción</label>
                <textarea name="description" class="form-input" rows="3" maxlength="1000">{{ old('description', $series->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="field-label">Imagen de portada</label>
                @if($series->cover_image_url)
                    <img src="{{ $series->cover_image_url }}" alt="" style="width:100%;max-height:160px;object-fit:cover;border-radius:8px;margin-bottom:10px;">
                @endif
                <input type="file" name="cover_image" accept="image/*" class="form-control form-control-sm">
            </div>

            <div class="d-flex align-items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active" {{ $series->is_active ? 'checked' : '' }}
                       style="width:16px;height:16px;accent-color:#E85D04;">
                <label for="is_active" style="font-size:.875rem;font-weight:500;cursor:pointer;">Serie activa</label>
            </div>
        </div>
    </div>

    {{-- Columna derecha: capítulos --}}
    <div class="card">
        <div class="card-header py-2">
            <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#6c757d;">
                Capítulos ({{ $series->articles->count() }})
            </span>
        </div>
        <div class="card-body">

            <div id="chapters-list">
                @foreach($series->articles->sortBy('pivot.order') as $art)
                <div class="chapter-row" data-id="{{ $art->id }}">
                    <iconify-icon icon="solar:reorder-outline" style="color:#9ca3af;font-size:16px;flex-shrink:0;"></iconify-icon>
                    <input type="number" name="articles[{{ $art->id }}]"
                           class="chapter-num" value="{{ $art->pivot->order }}" min="1" max="999">
                    <div class="chapter-title">{{ $art->title }}</div>
                    <span class="chapter-cat" style="background:{{ $art->category->color }}18;color:{{ $art->category->color }};">
                        {{ $art->category->name }}
                    </span>
                    <button type="button" class="btn-remove-chapter" onclick="removeChapter(this, {{ $art->id }})">
                        <iconify-icon icon="solar:close-circle-outline"></iconify-icon>
                    </button>
                </div>
                @endforeach
            </div>

            {{-- Agregar artículo --}}
            <div class="article-add-row">
                <select id="article-select" class="form-select form-select-sm">
                    <option value="">— Agregar artículo —</option>
                    @foreach($allArticles as $art)
                        @if(!$series->articles->contains($art->id))
                        <option value="{{ $art->id }}" data-title="{{ $art->title }}" data-cat="{{ $art->category->name }}" data-color="{{ $art->category->color }}">
                            {{ Str::limit($art->title, 55) }}
                        </option>
                        @endif
                    @endforeach
                </select>
                <button type="button" class="btn btn-outline-primary btn-sm flex-shrink-0" onclick="addChapter()">
                    + Agregar
                </button>
            </div>
            <p style="font-size:.7rem;color:#9ca3af;margin-top:8px;">
                El número indica el orden del capítulo (1 = primero).
            </p>
        </div>
    </div>

</div>
</form>

{{-- Delete zone --}}
<div style="margin-top:20px;display:flex;justify-content:flex-end;">
    <form method="POST" action="{{ route('admin.series.destroy', $series) }}"
          onsubmit="return confirm('¿Eliminar la serie «{{ addslashes($series->title) }}»? Los artículos no se eliminarán.')">
        @csrf @method('DELETE')
        <button type="submit" style="background:none;border:1.5px solid #FECACA;color:#DC2626;border-radius:7px;padding:7px 14px;font-size:.78rem;font-weight:600;cursor:pointer;">
            Eliminar serie
        </button>
    </form>
</div>

<script>
function removeChapter(btn, id) {
    const row = btn.closest('.chapter-row');
    row.classList.add('removing');
    // Remove hidden input so it won't be sent
    const numInput = row.querySelector('input[type=number]');
    numInput.name = '';
    // Fade out
    setTimeout(() => row.remove(), 200);
}

function addChapter() {
    const sel = document.getElementById('article-select');
    const id = sel.value;
    if (!id) return;
    const opt = sel.options[sel.selectedIndex];
    const title = opt.dataset.title;
    const cat   = opt.dataset.cat;
    const color = opt.dataset.color;

    const list = document.getElementById('chapters-list');
    const nextOrder = list.querySelectorAll('.chapter-row').length + 1;

    const row = document.createElement('div');
    row.className = 'chapter-row';
    row.dataset.id = id;
    row.innerHTML = `
        <iconify-icon icon="solar:reorder-outline" style="color:#9ca3af;font-size:16px;flex-shrink:0;"></iconify-icon>
        <input type="number" name="articles[${id}]" class="chapter-num" value="${nextOrder}" min="1" max="999">
        <div class="chapter-title">${title}</div>
        <span class="chapter-cat" style="background:${color}18;color:${color};">${cat}</span>
        <button type="button" class="btn-remove-chapter" onclick="removeChapter(this, ${id})">
            <iconify-icon icon="solar:close-circle-outline"></iconify-icon>
        </button>`;
    list.appendChild(row);
    opt.remove(); // Remove from dropdown so it can't be added twice
    sel.value = '';
}
</script>

@endsection
