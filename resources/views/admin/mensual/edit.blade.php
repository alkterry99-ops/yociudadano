@extends('layout.layout')
@section('title', 'Editar – ' . $mensual->title)

@section('content')
<style>
.field-label{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9CA3AF;display:block;margin-bottom:6px;}
.form-input{width:100%;border:1.5px solid #E5E7EB;border-radius:8px;padding:10px 14px;font-size:.875rem;font-family:inherit;outline:none;transition:border-color .2s;background:#fff;}
.form-input:focus{border-color:#E85D04;}
textarea.form-input{resize:vertical;}
.section-card{background:#fff;border:1.5px solid #E5E7EB;border-radius:12px;margin-bottom:20px;overflow:hidden;}
.section-header{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;cursor:pointer;user-select:none;border-bottom:1.5px solid #E5E7EB;}
.section-header:hover{background:#FAFAFA;}
.section-title{display:flex;align-items:center;gap:10px;font-size:.88rem;font-weight:700;color:#111;}
.section-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;}
.section-body{padding:18px;}
.section-body.collapsed{display:none;}
.chart-block{background:#F9FAFB;border:1.5px solid #E5E7EB;border-radius:10px;padding:16px;margin-bottom:12px;position:relative;}
.chart-table{width:100%;border-collapse:collapse;font-size:.82rem;margin-top:10px;}
.chart-table th,.chart-table td{padding:5px 8px;border:1px solid #E5E7EB;text-align:left;}
.chart-table th{background:#F3F4F6;font-weight:700;font-size:.72rem;text-transform:uppercase;color:#6B7280;}
.chart-table input{width:100%;border:none;outline:none;background:transparent;font-size:.82rem;padding:2px 0;}
.chart-table .remove-row{background:none;border:none;color:#9CA3AF;cursor:pointer;padding:2px 5px;border-radius:4px;}
.chart-table .remove-row:hover{color:#DC2626;background:#FEE2E2;}
.chart-preview-wrap{width:100%;height:220px;position:relative;background:#fff;border:1px solid #E5E7EB;border-radius:8px;margin-top:12px;overflow:hidden;}
.btn-add-row{background:none;border:1.5px dashed #D1D5DB;border-radius:6px;padding:5px 12px;font-size:.78rem;color:#6B7280;cursor:pointer;margin-top:8px;transition:.15s;}
.btn-add-row:hover{border-color:#E85D04;color:#E85D04;}
.btn-csv{background:#F3F4F6;border:1.5px solid #E5E7EB;border-radius:6px;padding:4px 10px;font-size:.75rem;color:#374151;cursor:pointer;}
.btn-csv:hover{background:#E5E7EB;}
.note-chip{display:flex;align-items:center;gap:8px;padding:8px 10px;background:#F9FAFB;border:1.5px solid #E5E7EB;border-radius:8px;margin-bottom:6px;}
.note-chip-title{flex:1;font-size:.83rem;font-weight:500;}
.btn-remove-note{background:none;border:none;color:#9CA3AF;cursor:pointer;font-size:1rem;line-height:1;padding:0 4px;}
.btn-remove-note:hover{color:#DC2626;}
.photo-drop{border:2px dashed #D1D5DB;border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:.2s;}
.photo-drop:hover,.photo-drop.dragover{border-color:#E85D04;background:#FFF7F0;}
.photo-preview-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px;margin-top:12px;}
.photo-preview-item{position:relative;border-radius:8px;overflow:hidden;aspect-ratio:16/10;}
.photo-preview-item img{width:100%;height:100%;object-fit:cover;}
.photo-preview-item .remove-photo{position:absolute;top:4px;right:4px;background:rgba(0,0,0,.6);border:none;color:#fff;border-radius:4px;padding:2px 5px;font-size:.7rem;cursor:pointer;}
.photo-caption-input{display:block;width:100%;margin-top:4px;font-size:.75rem;border:1px solid #E5E7EB;border-radius:4px;padding:3px 6px;outline:none;}
.existing-photo{position:relative;border-radius:8px;overflow:hidden;aspect-ratio:16/10;}
.existing-photo img{width:100%;height:100%;object-fit:cover;}
.existing-photo .remove-existing{position:absolute;top:4px;right:4px;background:rgba(220,38,38,.8);border:none;color:#fff;border-radius:4px;padding:2px 5px;font-size:.7rem;cursor:pointer;}
.download-row{display:flex;gap:10px;align-items:center;padding:10px;background:#F9FAFB;border:1.5px solid #E5E7EB;border-radius:8px;margin-bottom:8px;flex-wrap:wrap;}
.download-row input[type=text]{flex:1;min-width:120px;border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 10px;font-size:.82rem;outline:none;}
.download-row input[type=text]:focus{border-color:#E85D04;}
.download-row select{border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 8px;font-size:.82rem;outline:none;background:#fff;}
.btn-remove-dl{background:none;border:none;color:#9CA3AF;cursor:pointer;padding:4px;}
.btn-remove-dl:hover{color:#DC2626;}
.podcast-upload{background:#F9FAFB;border:1.5px solid #E5E7EB;border-radius:10px;padding:16px;}
audio.preview-audio{width:100%;margin-top:10px;border-radius:6px;}
</style>

<form method="POST" action="{{ route('admin.mensual.update', $mensual) }}" enctype="multipart/form-data" id="mensualForm">
@csrf @method('PUT')

{{-- Top bar --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.mensual.index') }}" class="text-secondary text-decoration-none" style="font-size:.82rem;">La Mensual</a>
        <span class="text-secondary">/</span>
        <span style="font-size:.82rem;font-weight:600;">{{ $mensual->title }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('portal.mensual.show', $mensual->slug) }}" target="_blank"
           class="btn btn-outline-secondary btn-sm" style="font-size:.75rem;">Ver en portal</a>
        @if($mensual->is_published)
            <button type="submit" name="is_published" value="0" class="btn btn-outline-warning btn-sm">Despublicar</button>
            <button type="submit" name="is_published" value="1" class="btn btn-primary btn-sm">Guardar cambios</button>
        @else
            <button type="submit" name="is_published" value="0" class="btn btn-outline-secondary btn-sm">Guardar borrador</button>
            <button type="submit" name="is_published" value="1" class="btn btn-primary btn-sm">Publicar</button>
        @endif
    </div>
</div>

@if(session('success'))
<div class="alert alert-success py-2 mb-3" style="font-size:.82rem;">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger py-2 mb-3">
    <ul class="mb-0 ps-3" style="font-size:.82rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

{{-- LEFT COLUMN --}}
<div>

{{-- 1. Gráficas --}}
<div class="section-card">
    <div class="section-header" onclick="toggleSection('charts')">
        <div class="section-title">
            <div class="section-icon" style="background:#EFF6FF;">📊</div>
            Gráficas
        </div>
        <iconify-icon icon="solar:alt-arrow-down-linear" id="charts-arrow" style="transition:.2s;"></iconify-icon>
    </div>
    <div class="section-body" id="charts-body">
        <div id="charts-container">
        @foreach($mensual->charts as $ci => $chart)
        @php
            $firstDataset = $chart->datasets[0] ?? [];
            $existingColor = $firstDataset['color'] ?? '#E85D04';
            $dsLabel = $firstDataset['label'] ?? $chart->title;
        @endphp
        <div class="chart-block" id="chart-block-{{ $ci }}">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;flex-wrap:wrap;">
                <input type="text" name="charts[{{ $ci }}][title]" class="form-input" placeholder="Título" style="flex:2;min-width:160px;" value="{{ $chart->title }}">
                <select name="charts[{{ $ci }}][type]" class="form-input" style="flex:1;min-width:110px;" onchange="updateChartPreview({{ $ci }})">
                    @foreach(['bar'=>'Barras','line'=>'Línea','pie'=>'Pastel','doughnut'=>'Dona'] as $val=>$label)
                    <option value="{{ $val }}" {{ $chart->chart_type === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="text" name="charts[{{ $ci }}][color]" value="{{ $existingColor }}" class="form-input" style="flex:0 0 90px;" onchange="updateChartPreview({{ $ci }})">
                <input type="text" name="charts[{{ $ci }}][dataset_label]" class="form-input" placeholder="Etiqueta dataset" style="flex:1;min-width:130px;" value="{{ $dsLabel }}">
                <button type="button" class="btn-csv" onclick="openCSV({{ $ci }})">📋 Excel</button>
                <button type="button" onclick="removeChart({{ $ci }})" style="background:none;border:none;color:#9CA3AF;cursor:pointer;font-size:1.1rem;">✕</button>
            </div>
            <table class="chart-table">
                <thead><tr><th>Etiqueta</th><th>Valor</th><th></th></tr></thead>
                <tbody id="chart-rows-{{ $ci }}">
                @foreach($chart->labels as $li => $lbl)
                <tr>
                    <td><input type="text" name="charts[{{ $ci }}][row_labels][]" class="form-input" value="{{ $lbl }}" oninput="updateChartPreview({{ $ci }})"></td>
                    <td><input type="number" step="any" name="charts[{{ $ci }}][row_values][]" class="form-input" value="{{ $firstDataset['values'][$li] ?? 0 }}" oninput="updateChartPreview({{ $ci }})"></td>
                    <td><button type="button" class="remove-row" onclick="this.closest('tr').remove();updateChartPreview({{ $ci }})">✕</button></td>
                </tr>
                @endforeach
                </tbody>
            </table>
            <button type="button" class="btn-add-row" onclick="addChartRow({{ $ci }})">+ Fila</button>
            <div class="chart-preview-wrap"><canvas id="chart-canvas-{{ $ci }}"></canvas></div>
        </div>
        @endforeach
        </div>
        <button type="button" class="btn-add-row w-100 mt-1" onclick="addChart()">+ Agregar gráfica</button>
    </div>
</div>

{{-- 2. Notas --}}
<div class="section-card">
    <div class="section-header" onclick="toggleSection('notes')">
        <div class="section-title">
            <div class="section-icon" style="background:#F0FDF4;">📰</div>
            Notas destacadas
        </div>
        <iconify-icon icon="solar:alt-arrow-down-linear" id="notes-arrow" style="transition:.2s;"></iconify-icon>
    </div>
    <div class="section-body" id="notes-body">
        <div class="mb-2" style="display:flex;gap:8px;">
            <select id="articleSelect" class="form-input" style="flex:1;">
                <option value="">— Seleccionar nota —</option>
                @foreach($articles as $a)
                <option value="{{ $a->id }}" data-title="{{ $a->title }}" data-cat="{{ $a->category?->name ?? '' }}" data-cat-color="{{ $a->category?->color ?? '#6B7280' }}">
                    {{ $a->title }} @if($a->category)({{ $a->category->name }})@endif
                </option>
                @endforeach
            </select>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addNote()">Agregar</button>
        </div>
        <div id="notes-container">
        @foreach($mensual->notes as $note)
        <div class="note-chip" id="note-chip-{{ $note->id }}">
            <input type="hidden" name="article_ids[]" value="{{ $note->id }}">
            <span class="note-chip-title">{{ $note->title }}</span>
            @if($note->category)
            <span style="font-size:.7rem;padding:2px 7px;background:{{ $note->category->color }}22;color:{{ $note->category->color }};border-radius:4px;font-weight:600;">{{ $note->category->name }}</span>
            @endif
            <button type="button" class="btn-remove-note" onclick="removeNote('{{ $note->id }}')">✕</button>
        </div>
        @endforeach
        </div>
        <p class="text-secondary mb-0 mt-2" style="font-size:.78rem;">Arrastra para reordenar las notas.</p>
    </div>
</div>

{{-- 3. Multimedia --}}
<div class="section-card">
    <div class="section-header" onclick="toggleSection('media')">
        <div class="section-title">
            <div class="section-icon" style="background:#FFF7ED;">🖼️</div>
            Multimedia
        </div>
        <iconify-icon icon="solar:alt-arrow-down-linear" id="media-arrow" style="transition:.2s;"></iconify-icon>
    </div>
    <div class="section-body" id="media-body">

        <p class="field-label mb-2">Fotos existentes</p>
        @if($mensual->photos->count())
        <div class="photo-preview-grid" style="margin-bottom:12px;">
            @foreach($mensual->photos as $photo)
            <div class="existing-photo" id="existing-photo-{{ $photo->id }}">
                <img src="{{ asset('storage/' . $photo->file) }}" alt="">
                <button type="button" class="remove-existing" onclick="removeExistingPhoto({{ $photo->id }})">✕ quitar</button>
                <input type="hidden" name="keep_photos[]" value="{{ $photo->id }}" id="keep-photo-{{ $photo->id }}">
                @if($photo->caption)<div style="font-size:.7rem;padding:2px 4px;background:rgba(0,0,0,.5);color:#fff;position:absolute;bottom:0;left:0;right:0;text-align:center;">{{ $photo->caption }}</div>@endif
            </div>
            @endforeach
        </div>
        @else
        <p class="text-secondary" style="font-size:.8rem;">Sin fotos aún.</p>
        @endif

        <p class="field-label mb-2">Agregar fotos nuevas</p>
        <div class="photo-drop" id="photoDrop" onclick="document.getElementById('photoInput').click()">
            <iconify-icon icon="solar:gallery-add-outline" style="font-size:2rem;color:#9CA3AF;"></iconify-icon>
            <p class="mb-0 mt-2" style="font-size:.82rem;color:#6B7280;">Haz clic o arrastra imágenes aquí</p>
        </div>
        <input type="file" id="photoInput" multiple accept="image/*" style="display:none;" onchange="handlePhotos(this.files)">
        <div class="photo-preview-grid" id="photoGrid"></div>
        <div id="photoInputsContainer"></div>

        <hr class="my-3" style="border-color:#E5E7EB;">

        <p class="field-label mb-2">Videos (YouTube / Vimeo)</p>
        <div id="videos-container">
        @foreach($mensual->videos as $vi => $video)
        <div style="display:flex;gap:8px;margin-bottom:8px;align-items:center;">
            <input type="text" name="videos[{{ $vi }}][url]" class="form-input" placeholder="https://youtube.com/…" style="flex:2;" value="{{ $video->url }}">
            <input type="text" name="videos[{{ $vi }}][title]" class="form-input" placeholder="Título (opcional)" style="flex:1;" value="{{ $video->title }}">
            <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:#9CA3AF;cursor:pointer;font-size:1.1rem;">✕</button>
        </div>
        @endforeach
        </div>
        <button type="button" class="btn-add-row w-100 mt-1" onclick="addVideo()">+ Agregar video</button>
    </div>
</div>

{{-- 4. Descargas --}}
<div class="section-card">
    <div class="section-header" onclick="toggleSection('downloads')">
        <div class="section-title">
            <div class="section-icon" style="background:#F5F3FF;">📎</div>
            Descargas
        </div>
        <iconify-icon icon="solar:alt-arrow-down-linear" id="downloads-arrow" style="transition:.2s;"></iconify-icon>
    </div>
    <div class="section-body" id="downloads-body">
        <div id="downloads-container">
        @foreach($mensual->downloads as $di => $dl)
        <div class="download-row">
            <select name="downloads[{{ $di }}][icon]" style="border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 8px;font-size:.82rem;outline:none;background:#fff;flex-shrink:0;">
                @foreach(['pdf'=>'📄 PDF','doc'=>'📝 Doc','xls'=>'📊 Excel','img'=>'🖼 Imagen','zip'=>'🗜 ZIP','link'=>'🔗 Enlace'] as $val=>$label)
                <option value="{{ $val }}" {{ $dl->icon === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" name="downloads[{{ $di }}][label]" value="{{ $dl->label }}" placeholder="Nombre / descripción">
            <input type="text" name="downloads[{{ $di }}][url]" value="{{ $dl->url }}" placeholder="URL (si aplica)">
            @if($dl->file)
            <span style="font-size:.75rem;color:#6B7280;white-space:nowrap;">📎 {{ basename($dl->file) }}</span>
            @else
            <input type="file" name="download_files[{{ $di }}]" style="font-size:.75rem;min-width:0;flex:1;">
            @endif
            <button type="button" class="btn-remove-dl" onclick="this.parentElement.remove()">✕</button>
        </div>
        @endforeach
        </div>
        <button type="button" class="btn-add-row w-100 mt-1" onclick="addDownload()">+ Agregar descarga</button>
    </div>
</div>

</div>{{-- /left --}}

{{-- RIGHT COLUMN --}}
<div>
    <div class="section-card">
        <div class="section-body">
            <div class="mb-3">
                <label class="field-label">Título *</label>
                <input type="text" name="title" class="form-input" value="{{ old('title', $mensual->title) }}" required>
            </div>
            <div class="mb-3">
                <label class="field-label">Mes *</label>
                <input type="month" name="month" class="form-input" value="{{ old('month', $mensual->month->format('Y-m')) }}" required>
            </div>
            <div class="mb-3">
                <label class="field-label">Descripción / intro</label>
                <textarea name="description" class="form-input" rows="3" maxlength="2000">{{ old('description', $mensual->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="field-label">Imagen de portada</label>
                @if($mensual->cover_image_url)
                <img src="{{ $mensual->cover_image_url }}" style="width:100%;height:100px;object-fit:cover;border-radius:8px;margin-bottom:8px;">
                @endif
                <input type="file" name="cover_image" accept="image/*" class="form-input" style="padding:7px;" onchange="previewCover(this)">
                <img id="coverPreview" src="" style="display:none;width:100%;height:100px;object-fit:cover;border-radius:8px;margin-top:8px;">
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                @if($mensual->is_published)
                    <span class="badge" style="background:#dcfce7;color:#16a34a;font-size:.75rem;">● Publicada</span>
                @else
                    <span class="badge" style="background:#fef9c3;color:#ca8a04;font-size:.75rem;">● Borrador</span>
                @endif
                <span style="font-size:.75rem;color:#9CA3AF;">— Usa los botones de arriba para cambiar</span>
            </div>
        </div>
    </div>

    {{-- Podcast --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('podcast')">
            <div class="section-title">
                <div class="section-icon" style="background:#FDF4FF;">🎙️</div>
                Podcast
            </div>
            <iconify-icon icon="solar:alt-arrow-down-linear" id="podcast-arrow" style="transition:.2s;"></iconify-icon>
        </div>
        <div class="section-body" id="podcast-body">
            <div class="podcast-upload">
                <div class="mb-3">
                    <label class="field-label">Título del episodio</label>
                    <input type="text" name="podcast_title" class="form-input" value="{{ old('podcast_title', $mensual->podcast_title) }}" placeholder="ej. La Mensual Podcast">
                </div>
                @if($mensual->podcast_url)
                <div class="mb-3">
                    <p class="field-label">Episodio actual</p>
                    <audio controls src="{{ $mensual->podcast_url }}" class="preview-audio"></audio>
                </div>
                @endif
                <div>
                    <label class="field-label">{{ $mensual->podcast_file ? 'Reemplazar audio' : 'Subir audio' }} (mp3/m4a/ogg/wav, máx. 100 MB)</label>
                    <input type="file" name="podcast_file" accept=".mp3,.m4a,.ogg,.wav" class="form-input" style="padding:7px;" onchange="checkPodcastSize(this)">
                    <div id="podcastSizeWarning" style="display:none;color:#DC2626;font-size:.75rem;margin-top:4px;">⚠ El archivo supera 100 MB. Por favor usa un archivo más pequeño.</div>
                    <audio id="podcastPreview" class="preview-audio" controls style="display:none;"></audio>
                </div>
            </div>
        </div>
    </div>

    {{-- Danger --}}
    <div class="section-card" style="border-color:#FEE2E2;">
        <div class="section-body">
            <p class="field-label" style="color:#DC2626;">Zona de peligro</p>
            <button type="button" class="btn btn-outline-danger btn-sm w-100" style="font-size:.82rem;"
                    onclick="document.getElementById('deleteForm').submit()">
                <iconify-icon icon="solar:trash-bin-trash-linear" class="me-1"></iconify-icon>Eliminar edición
            </button>
        </div>
    </div>

</div>{{-- /right --}}

</div>{{-- /grid --}}

</form>

{{-- Delete form FUERA del form principal para evitar forms anidados --}}
<form id="deleteForm" method="POST" action="{{ route('admin.mensual.destroy', $mensual) }}"
      onsubmit="return confirm('¿Eliminar definitivamente «{{ addslashes($mensual->title) }}»?\n\nEsta acción no se puede deshacer.')">
    @csrf @method('DELETE')
</form>

{{-- CSV modal --}}
<div id="csvModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:12px;padding:24px;width:560px;max-width:95vw;">
        <h6 style="font-size:.9rem;font-weight:700;margin-bottom:12px;">Pegar datos de Excel</h6>
        <p style="font-size:.78rem;color:#6B7280;margin-bottom:10px;">Copia el rango desde Excel (Col A = etiquetas, Col B = valores) y pégalo aquí.</p>
        <textarea id="csvInput" style="width:100%;height:160px;border:1.5px solid #E5E7EB;border-radius:8px;padding:10px;font-family:monospace;font-size:.82rem;outline:none;resize:vertical;" placeholder="Enero	1500&#10;Febrero	2300&#10;Marzo	1800"></textarea>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
            <button type="button" onclick="closeCSV()" style="background:#F3F4F6;border:none;border-radius:6px;padding:7px 16px;font-size:.82rem;cursor:pointer;">Cancelar</button>
            <button type="button" onclick="importCSV()" class="btn btn-primary btn-sm">Importar</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
// ── Existing note IDs to prevent duplicates ──────────────────────────────────
const selectedNotes = {
@foreach($mensual->notes as $note)
    '{{ $note->id }}': true,
@endforeach
};

// ── Sections toggle ──────────────────────────────────────────────────────────
function toggleSection(id) {
    const body = document.getElementById(id + '-body');
    const arrow = document.getElementById(id + '-arrow');
    const collapsed = body.classList.toggle('collapsed');
    arrow.style.transform = collapsed ? 'rotate(-90deg)' : '';
}

function previewCover(input) {
    const img = document.getElementById('coverPreview');
    if (input.files[0]) { img.src = URL.createObjectURL(input.files[0]); img.style.display = 'block'; }
}
function previewPodcast(input) {
    const audio = document.getElementById('podcastPreview');
    if (input.files[0]) { audio.src = URL.createObjectURL(input.files[0]); audio.style.display = 'block'; }
}
function checkPodcastSize(input) {
    const warn = document.getElementById('podcastSizeWarning');
    if (input.files[0]) {
        const mb = input.files[0].size / 1024 / 1024;
        if (mb > 100) { warn.style.display = 'block'; input.value = ''; return; }
        warn.style.display = 'none';
        const audio = document.getElementById('podcastPreview');
        audio.src = URL.createObjectURL(input.files[0]);
        audio.style.display = 'block';
    }
}

// ── Charts ──────────────────────────────────────────────────────────────────
let chartCount = {{ $mensual->charts->count() }};
let activeChartIndex = null;
const chartInstances = {};

// Render existing charts on load
window.addEventListener('DOMContentLoaded', () => {
    @foreach($mensual->charts as $ci => $chart)
    updateChartPreview({{ $ci }});
    @endforeach
});

function addChart() {
    const i = chartCount++;
    const container = document.getElementById('charts-container');
    const div = document.createElement('div');
    div.className = 'chart-block';
    div.id = 'chart-block-' + i;
    div.innerHTML = `
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;flex-wrap:wrap;">
            <input type="text" name="charts[${i}][title]" class="form-input" placeholder="Título de la gráfica" style="flex:2;min-width:160px;">
            <select name="charts[${i}][type]" class="form-input" style="flex:1;min-width:110px;" onchange="updateChartPreview(${i})">
                <option value="bar">Barras</option><option value="line">Línea</option>
                <option value="pie">Pastel</option><option value="doughnut">Dona</option>
            </select>
            <input type="text" name="charts[${i}][color]" value="#E85D04" class="form-input" style="flex:0 0 90px;" onchange="updateChartPreview(${i})">
            <input type="text" name="charts[${i}][dataset_label]" class="form-input" placeholder="Etiqueta dataset" style="flex:1;min-width:130px;">
            <button type="button" class="btn-csv" onclick="openCSV(${i})">📋 Excel</button>
            <button type="button" onclick="removeChart(${i})" style="background:none;border:none;color:#9CA3AF;cursor:pointer;font-size:1.1rem;">✕</button>
        </div>
        <table class="chart-table">
            <thead><tr><th>Etiqueta</th><th>Valor</th><th></th></tr></thead>
            <tbody id="chart-rows-${i}"></tbody>
        </table>
        <button type="button" class="btn-add-row" onclick="addChartRow(${i})">+ Fila</button>
        <div class="chart-preview-wrap"><canvas id="chart-canvas-${i}"></canvas></div>
    `;
    container.appendChild(div);
    for (let j = 0; j < 3; j++) addChartRow(i);
    updateChartPreview(i);
}

function addChartRow(i) {
    const tbody = document.getElementById('chart-rows-' + i);
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="charts[${i}][row_labels][]" class="form-input" placeholder="Etiqueta" oninput="updateChartPreview(${i})"></td>
        <td><input type="number" step="any" name="charts[${i}][row_values][]" class="form-input" placeholder="0" oninput="updateChartPreview(${i})"></td>
        <td><button type="button" class="remove-row" onclick="this.closest('tr').remove();updateChartPreview(${i})">✕</button></td>
    `;
    tbody.appendChild(tr);
}

function removeChart(i) {
    document.getElementById('chart-block-' + i)?.remove();
    if (chartInstances[i]) { chartInstances[i].destroy(); delete chartInstances[i]; }
}

function updateChartPreview(i) {
    const block = document.getElementById('chart-block-' + i);
    if (!block) return;
    const typeEl = block.querySelector(`[name="charts[${i}][type]"]`);
    const colorEl = block.querySelector(`[name="charts[${i}][color]"]`);
    if (!typeEl) return;
    const type = typeEl.value;
    const color = colorEl?.value || '#E85D04';
    const labelInputs = block.querySelectorAll(`[name="charts[${i}][row_labels][]"]`);
    const valueInputs = block.querySelectorAll(`[name="charts[${i}][row_values][]"]`);
    const labels = Array.from(labelInputs).map(el => el.value).filter(v => v);
    const values = Array.from(valueInputs).map(el => parseFloat(el.value) || 0);
    const canvas = document.getElementById('chart-canvas-' + i);
    if (!canvas) return;
    if (chartInstances[i]) chartInstances[i].destroy();
    chartInstances[i] = new Chart(canvas, {
        type: type,
        data: { labels, datasets: [{ data: values, backgroundColor: color, borderColor: color, borderWidth: 2, fill: false }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
    });
}

// ── CSV ──────────────────────────────────────────────────────────────────────
function openCSV(i) { activeChartIndex = i; document.getElementById('csvModal').style.display = 'flex'; document.getElementById('csvInput').value = ''; document.getElementById('csvInput').focus(); }
function closeCSV() { document.getElementById('csvModal').style.display = 'none'; }
function importCSV() {
    const i = activeChartIndex;
    const raw = document.getElementById('csvInput').value.trim();
    if (!raw || i === null) return closeCSV();
    const rows = raw.split('\n').map(r => r.split(/\t|,/).map(c => c.trim())).filter(r => r[0]);
    const tbody = document.getElementById('chart-rows-' + i);
    tbody.innerHTML = '';
    rows.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="charts[${i}][row_labels][]" class="form-input" value="${escHtml(row[0]||'')}" oninput="updateChartPreview(${i})"></td>
            <td><input type="number" step="any" name="charts[${i}][row_values][]" class="form-input" value="${escHtml(row[1]||'')}" oninput="updateChartPreview(${i})"></td>
            <td><button type="button" class="remove-row" onclick="this.closest('tr').remove();updateChartPreview(${i})">✕</button></td>
        `;
        tbody.appendChild(tr);
    });
    updateChartPreview(i);
    closeCSV();
}
function escHtml(s) { return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

// ── Notes ────────────────────────────────────────────────────────────────────
function addNote() {
    const sel = document.getElementById('articleSelect');
    const id = sel.value;
    if (!id || selectedNotes[id]) return;
    const title = sel.options[sel.selectedIndex].dataset.title;
    const cat = sel.options[sel.selectedIndex].dataset.cat;
    const catColor = sel.options[sel.selectedIndex].dataset.catColor || '#6B7280';
    selectedNotes[id] = true;
    const container = document.getElementById('notes-container');
    const chip = document.createElement('div');
    chip.className = 'note-chip';
    chip.id = 'note-chip-' + id;
    chip.innerHTML = `
        <input type="hidden" name="article_ids[]" value="${id}">
        <span class="note-chip-title">${escHtml(title)}</span>
        ${cat ? `<span style="font-size:.7rem;padding:2px 7px;background:${catColor}22;color:${catColor};border-radius:4px;font-weight:600;">${escHtml(cat)}</span>` : ''}
        <button type="button" class="btn-remove-note" onclick="removeNote('${id}')">✕</button>
    `;
    container.appendChild(chip);
    sel.value = '';
}
function removeNote(id) {
    document.getElementById('note-chip-' + id)?.remove();
    delete selectedNotes[id];
}

// ── Existing photos ──────────────────────────────────────────────────────────
function removeExistingPhoto(id) {
    document.getElementById('keep-photo-' + id)?.remove();
    const item = document.getElementById('existing-photo-' + id);
    if (item) item.style.opacity = '.3';
}

// ── New photos ───────────────────────────────────────────────────────────────
let photoIndex = 0;

const photoDrop = document.getElementById('photoDrop');
photoDrop.addEventListener('dragover', e => { e.preventDefault(); photoDrop.classList.add('dragover'); });
photoDrop.addEventListener('dragleave', () => photoDrop.classList.remove('dragover'));
photoDrop.addEventListener('drop', e => { e.preventDefault(); photoDrop.classList.remove('dragover'); handlePhotos(e.dataTransfer.files); });

function handlePhotos(files) {
    Array.from(files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        const idx = photoIndex++;
        renderPhotoPreview(idx, file);
        attachPhotoInput(idx, file);
    });
}

function renderPhotoPreview(idx, file) {
    const grid = document.getElementById('photoGrid');
    const item = document.createElement('div');
    item.className = 'photo-preview-item';
    item.id = 'photo-prev-' + idx;
    item.innerHTML = `
        <img src="${URL.createObjectURL(file)}">
        <button type="button" class="remove-photo" onclick="removePhoto(${idx})">✕</button>
        <input class="photo-caption-input" placeholder="Pie de foto…" id="caption-vis-${idx}">
    `;
    grid.appendChild(item);
}

function attachPhotoInput(idx, file) {
    const container = document.getElementById('photoInputsContainer');
    const wrap = document.createElement('div');
    wrap.id = 'photo-wrap-' + idx;
    wrap.style.display = 'none';
    // One dedicated file input per photo
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.name = 'photos[]';
    const dt = new DataTransfer();
    dt.items.add(file);
    try { fileInput.files = dt.files; } catch(e) { console.warn('DataTransfer not supported', e); }
    // Caption hidden input (order matches photos[] DOM order)
    const capInput = document.createElement('input');
    capInput.type = 'hidden';
    capInput.name = 'photo_captions[]';
    capInput.id = 'caption-hid-' + idx;
    capInput.value = '';
    wrap.appendChild(fileInput);
    wrap.appendChild(capInput);
    container.appendChild(wrap);
    // Keep caption in sync while user types
    setTimeout(() => {
        const vis = document.getElementById('caption-vis-' + idx);
        if (vis) vis.addEventListener('input', () => { capInput.value = vis.value; });
    }, 0);
}

function removePhoto(idx) {
    document.getElementById('photo-prev-' + idx)?.remove();
    document.getElementById('photo-wrap-' + idx)?.remove();
}

// ── Videos ───────────────────────────────────────────────────────────────────
let videoCount = {{ $mensual->videos->count() }};
function addVideo() {
    const i = videoCount++;
    const container = document.getElementById('videos-container');
    const div = document.createElement('div');
    div.style.cssText = 'display:flex;gap:8px;margin-bottom:8px;align-items:center;';
    div.innerHTML = `
        <input type="text" name="videos[${i}][url]" class="form-input" placeholder="https://youtube.com/watch?v=…" style="flex:2;">
        <input type="text" name="videos[${i}][title]" class="form-input" placeholder="Título (opcional)" style="flex:1;">
        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:#9CA3AF;cursor:pointer;font-size:1.1rem;">✕</button>
    `;
    container.appendChild(div);
}

// ── Downloads ────────────────────────────────────────────────────────────────
let dlCount = {{ $mensual->downloads->count() }};
function addDownload() {
    const i = dlCount++;
    const container = document.getElementById('downloads-container');
    const div = document.createElement('div');
    div.className = 'download-row';
    div.innerHTML = `
        <select name="downloads[${i}][icon]" style="border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 8px;font-size:.82rem;outline:none;background:#fff;flex-shrink:0;">
            <option value="pdf">📄 PDF</option><option value="doc">📝 Doc</option>
            <option value="xls">📊 Excel</option><option value="img">🖼 Imagen</option>
            <option value="zip">🗜 ZIP</option><option value="link" selected>🔗 Enlace</option>
        </select>
        <input type="text" name="downloads[${i}][label]" placeholder="Nombre / descripción">
        <input type="text" name="downloads[${i}][url]" placeholder="URL (si aplica)">
        <input type="file" name="download_files[${i}]" style="font-size:.75rem;min-width:0;flex:1;">
        <button type="button" class="btn-remove-dl" onclick="this.parentElement.remove()">✕</button>
    `;
    container.appendChild(div);
}

// (captions are kept in sync live via individual event listeners in attachPhotoInput)
</script>
@endsection
