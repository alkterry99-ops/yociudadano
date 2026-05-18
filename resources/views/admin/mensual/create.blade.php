@extends('layout.layout')
@section('title', 'Nueva edición mensual')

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

/* Chart table */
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

/* Notes */
.note-chip{display:flex;align-items:center;gap:8px;padding:8px 10px;background:#F9FAFB;border:1.5px solid #E5E7EB;border-radius:8px;margin-bottom:6px;}
.note-chip-title{flex:1;font-size:.83rem;font-weight:500;}
.btn-remove-note{background:none;border:none;color:#9CA3AF;cursor:pointer;font-size:1rem;line-height:1;padding:0 4px;}
.btn-remove-note:hover{color:#DC2626;}

/* Photo */
.photo-drop{border:2px dashed #D1D5DB;border-radius:10px;padding:32px;text-align:center;cursor:pointer;transition:.2s;}
.photo-drop:hover,.photo-drop.dragover{border-color:#E85D04;background:#FFF7F0;}
.photo-preview-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px;margin-top:12px;}
.photo-preview-item{position:relative;border-radius:8px;overflow:hidden;aspect-ratio:16/10;}
.photo-preview-item img{width:100%;height:100%;object-fit:cover;}
.photo-preview-item .remove-photo{position:absolute;top:4px;right:4px;background:rgba(0,0,0,.6);border:none;color:#fff;border-radius:4px;padding:2px 5px;font-size:.7rem;cursor:pointer;}
.photo-caption-input{display:block;width:100%;margin-top:4px;font-size:.75rem;border:1px solid #E5E7EB;border-radius:4px;padding:3px 6px;outline:none;}

/* Download */
.download-row{display:flex;gap:10px;align-items:center;padding:10px;background:#F9FAFB;border:1.5px solid #E5E7EB;border-radius:8px;margin-bottom:8px;}
.download-row input[type=text]{flex:1;border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 10px;font-size:.82rem;outline:none;}
.download-row input[type=text]:focus{border-color:#E85D04;}
.download-row select{border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 8px;font-size:.82rem;outline:none;background:#fff;}
.download-row input[type=file]{font-size:.78rem;}
.btn-remove-dl{background:none;border:none;color:#9CA3AF;cursor:pointer;padding:4px;}
.btn-remove-dl:hover{color:#DC2626;}

/* Podcast */
.podcast-upload{background:#F9FAFB;border:1.5px solid #E5E7EB;border-radius:10px;padding:16px;}
audio.preview-audio{width:100%;margin-top:10px;border-radius:6px;}
</style>

<form method="POST" action="{{ route('admin.mensual.store') }}" enctype="multipart/form-data" id="mensualForm">
@csrf

{{-- ── Top bar ─────────────────────────────────────────────────────────── --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.mensual.index') }}" class="text-secondary text-decoration-none" style="font-size:.82rem;">La Mensual</a>
        <span class="text-secondary">/</span>
        <span style="font-size:.82rem;font-weight:600;">Nueva edición</span>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" name="is_published" value="0" class="btn btn-outline-secondary btn-sm">Guardar borrador</button>
        <button type="submit" name="is_published" value="1" class="btn btn-primary btn-sm">Publicar edición</button>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger py-2 mb-3">
    <ul class="mb-0 ps-3" style="font-size:.82rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

{{-- ── LEFT COLUMN ──────────────────────────────────────────────────── --}}
<div>

{{-- ── 1. Gráficas ──────────────────────────────────────────────────── --}}
<div class="section-card">
    <div class="section-header" onclick="toggleSection('charts')">
        <div class="section-title">
            <div class="section-icon" style="background:#EFF6FF;">📊</div>
            Gráficas
        </div>
        <iconify-icon icon="solar:alt-arrow-down-linear" id="charts-arrow" style="transition:.2s;"></iconify-icon>
    </div>
    <div class="section-body" id="charts-body">
        <div id="charts-container"></div>
        <button type="button" class="btn-add-row w-100 mt-1" onclick="addChart()">+ Agregar gráfica</button>
    </div>
</div>

{{-- ── 2. Notas ──────────────────────────────────────────────────────── --}}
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
        <div id="notes-container" style="min-height:40px;"></div>
        <p class="text-secondary mb-0 mt-2" style="font-size:.78rem;">Arrastra para reordenar las notas.</p>
    </div>
</div>

{{-- ── 3. Multimedia ─────────────────────────────────────────────────── --}}
<div class="section-card">
    <div class="section-header" onclick="toggleSection('media')">
        <div class="section-title">
            <div class="section-icon" style="background:#FFF7ED;">🖼️</div>
            Multimedia
        </div>
        <iconify-icon icon="solar:alt-arrow-down-linear" id="media-arrow" style="transition:.2s;"></iconify-icon>
    </div>
    <div class="section-body" id="media-body">

        <p class="field-label mb-2">Fotos</p>
        <div class="photo-drop" id="photoDrop" onclick="document.getElementById('photoInput').click()">
            <iconify-icon icon="solar:gallery-add-outline" style="font-size:2rem;color:#9CA3AF;"></iconify-icon>
            <p class="mb-0 mt-2" style="font-size:.82rem;color:#6B7280;">Haz clic o arrastra imágenes aquí</p>
        </div>
        <input type="file" id="photoInput" multiple accept="image/*" style="display:none;" onchange="handlePhotos(this.files)">
        <div class="photo-preview-grid" id="photoGrid"></div>
        <div id="photoInputsContainer"></div>

        <hr class="my-3" style="border-color:#E5E7EB;">

        <p class="field-label mb-2">Videos (YouTube / Vimeo)</p>
        <div id="videos-container"></div>
        <button type="button" class="btn-add-row w-100 mt-1" onclick="addVideo()">+ Agregar video</button>
    </div>
</div>

{{-- ── 4. Descargas ──────────────────────────────────────────────────── --}}
<div class="section-card">
    <div class="section-header" onclick="toggleSection('downloads')">
        <div class="section-title">
            <div class="section-icon" style="background:#F5F3FF;">📎</div>
            Descargas
        </div>
        <iconify-icon icon="solar:alt-arrow-down-linear" id="downloads-arrow" style="transition:.2s;"></iconify-icon>
    </div>
    <div class="section-body" id="downloads-body">
        <div id="downloads-container"></div>
        <button type="button" class="btn-add-row w-100 mt-1" onclick="addDownload()">+ Agregar descarga</button>
    </div>
</div>

</div>{{-- /left --}}

{{-- ── RIGHT COLUMN ─────────────────────────────────────────────────── --}}
<div>

    {{-- Metadata --}}
    <div class="section-card">
        <div class="section-body">
            <div class="mb-3">
                <label class="field-label">Título *</label>
                <input type="text" name="title" class="form-input" value="{{ old('title') }}" required placeholder="ej. La Mensual de Mayo">
            </div>
            <div class="mb-3">
                <label class="field-label">Mes *</label>
                <input type="month" name="month" class="form-input" value="{{ old('month') }}" required>
            </div>
            <div class="mb-3">
                <label class="field-label">Descripción / intro</label>
                <textarea name="description" class="form-input" rows="3" maxlength="2000" placeholder="Resumen de la edición...">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="field-label">Imagen de portada</label>
                <input type="file" name="cover_image" accept="image/*" class="form-input" style="padding:7px;" onchange="previewCover(this)">
                <img id="coverPreview" src="" style="display:none;width:100%;height:140px;object-fit:cover;border-radius:8px;margin-top:8px;">
            </div>
            <div style="background:#F9FAFB;border:1px solid #E5E7EB;border-radius:8px;padding:10px 12px;font-size:.8rem;color:#6B7280;">
                <iconify-icon icon="solar:info-circle-outline" class="me-1"></iconify-icon>
                Usa los botones de arriba para guardar como borrador o publicar directamente.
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
                    <input type="text" name="podcast_title" class="form-input" value="{{ old('podcast_title') }}" placeholder="ej. La Mensual Podcast — Mayo 2026">
                </div>
                <div>
                    <label class="field-label">Archivo de audio (mp3/m4a/ogg/wav, máx. 100 MB)</label>
                    <input type="file" name="podcast_file" accept=".mp3,.m4a,.ogg,.wav" class="form-input" style="padding:7px;" onchange="checkPodcastSize(this)">
                    <div id="podcastSizeWarning" style="display:none;color:#DC2626;font-size:.75rem;margin-top:4px;">⚠ El archivo supera 100 MB. Por favor usa un archivo más pequeño.</div>
                    <audio id="podcastPreview" class="preview-audio" controls style="display:none;"></audio>
                </div>
            </div>
        </div>
    </div>

</div>{{-- /right --}}

</div>{{-- /grid --}}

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
// ── Sections toggle ──────────────────────────────────────────────────────────
function toggleSection(id) {
    const body = document.getElementById(id + '-body');
    const arrow = document.getElementById(id + '-arrow');
    const collapsed = body.classList.toggle('collapsed');
    arrow.style.transform = collapsed ? 'rotate(-90deg)' : '';
}

// ── Cover & podcast preview ──────────────────────────────────────────────────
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
let chartCount = 0;
let activeChartIndex = null;
const chartInstances = {};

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
                <option value="bar">Barras</option>
                <option value="line">Línea</option>
                <option value="pie">Pastel</option>
                <option value="doughnut">Dona</option>
            </select>
            <input type="text" name="charts[${i}][color]" value="#E85D04" placeholder="#E85D04" class="form-input" style="flex:0 0 90px;" onchange="updateChartPreview(${i})">
            <input type="text" name="charts[${i}][dataset_label]" class="form-input" placeholder="Etiqueta dataset" style="flex:1;min-width:130px;">
            <button type="button" class="btn-csv" onclick="openCSV(${i})">📋 Excel</button>
            <button type="button" onclick="removeChart(${i})" style="background:none;border:none;color:#9CA3AF;cursor:pointer;font-size:1.1rem;" title="Eliminar gráfica">✕</button>
        </div>
        <table class="chart-table">
            <thead><tr><th>Etiqueta</th><th>Valor</th><th></th></tr></thead>
            <tbody id="chart-rows-${i}"></tbody>
        </table>
        <button type="button" class="btn-add-row" onclick="addChartRow(${i})">+ Fila</button>
        <div class="chart-preview-wrap"><canvas id="chart-canvas-${i}"></canvas></div>
    `;
    container.appendChild(div);
    // add 3 empty rows
    for (let j = 0; j < 3; j++) addChartRow(i);
    updateChartPreview(i);
}

function addChartRow(i) {
    const tbody = document.getElementById('chart-rows-' + i);
    const rowIndex = tbody.querySelectorAll('tr').length;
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
    const type = block.querySelector(`select[name="charts[${i}][type]"]`).value;
    const color = block.querySelector(`input[name="charts[${i}][color]"]`).value || '#E85D04';
    const labelInputs = block.querySelectorAll(`input[name="charts[${i}][row_labels][]"]`);
    const valueInputs = block.querySelectorAll(`input[name="charts[${i}][row_values][]"]`);
    const labels = Array.from(labelInputs).map(el => el.value).filter(v => v);
    const values = Array.from(valueInputs).map(el => parseFloat(el.value) || 0);

    const canvas = document.getElementById('chart-canvas-' + i);
    if (chartInstances[i]) chartInstances[i].destroy();
    chartInstances[i] = new Chart(canvas, {
        type: type,
        data: {
            labels,
            datasets: [{ data: values, backgroundColor: color, borderColor: color, borderWidth: 2, fill: false }],
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
    });
}

// ── CSV Import ───────────────────────────────────────────────────────────────
function openCSV(i) { activeChartIndex = i; document.getElementById('csvModal').style.display = 'flex'; document.getElementById('csvInput').value = ''; document.getElementById('csvInput').focus(); }
function closeCSV() { document.getElementById('csvModal').style.display = 'none'; }
function importCSV() {
    const i = activeChartIndex;
    const raw = document.getElementById('csvInput').value.trim();
    if (!raw || i === null) return closeCSV();
    const rows = raw.split('\n').map(r => r.split(/\t|,/).map(c => c.trim())).filter(r => r[0]);
    const block = document.getElementById('chart-block-' + i);
    const tbody = document.getElementById('chart-rows-' + i);
    tbody.innerHTML = '';
    rows.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="charts[${i}][row_labels][]" class="form-input" value="${escHtml(row[0] || '')}" oninput="updateChartPreview(${i})"></td>
            <td><input type="number" step="any" name="charts[${i}][row_values][]" class="form-input" value="${escHtml(row[1] || '')}" oninput="updateChartPreview(${i})"></td>
            <td><button type="button" class="remove-row" onclick="this.closest('tr').remove();updateChartPreview(${i})">✕</button></td>
        `;
        tbody.appendChild(tr);
    });
    updateChartPreview(i);
    closeCSV();
}
function escHtml(s) { return s.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

// ── Notes ────────────────────────────────────────────────────────────────────
const selectedNotes = {};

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

// ── Photos ───────────────────────────────────────────────────────────────────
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
    // Caption hidden input (order matches photos[] order in DOM)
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
let videoCount = 0;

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
let dlCount = 0;

function addDownload() {
    const i = dlCount++;
    const container = document.getElementById('downloads-container');
    const div = document.createElement('div');
    div.className = 'download-row';
    div.innerHTML = `
        <select name="downloads[${i}][icon]" style="border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 8px;font-size:.82rem;outline:none;background:#fff;flex-shrink:0;">
            <option value="pdf">📄 PDF</option>
            <option value="doc">📝 Doc</option>
            <option value="xls">📊 Excel</option>
            <option value="img">🖼 Imagen</option>
            <option value="zip">🗜 ZIP</option>
            <option value="link" selected>🔗 Enlace</option>
        </select>
        <input type="text" name="downloads[${i}][label]" placeholder="Nombre / descripción" style="flex:2;border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 10px;font-size:.82rem;outline:none;">
        <input type="text" name="downloads[${i}][url]" placeholder="URL (si aplica)" style="flex:2;border:1.5px solid #E5E7EB;border-radius:6px;padding:6px 10px;font-size:.82rem;outline:none;">
        <input type="file" name="download_files[${i}]" style="flex:2;font-size:.75rem;min-width:0;">
        <button type="button" class="btn-remove-dl" onclick="this.parentElement.remove()">✕</button>
    `;
    container.appendChild(div);
}

// (captions are kept in sync live via individual event listeners in attachPhotoInput)
</script>
@endsection
