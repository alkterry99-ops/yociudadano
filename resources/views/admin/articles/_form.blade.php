{{-- Shared editor form. Variables expected:
     $formAction  (string)  - route for POST/PUT
     $formMethod  (string)  - 'POST' | 'PUT'
     $categories  (Collection)
     $authors     (Collection)
     $article     (Article|null) - null for create
--}}
@php
    $isEdit  = isset($article);
    $old     = fn(string $k, $def = '') => old($k, $isEdit ? data_get($article, $k, $def) : $def);
    $checked = fn(string $k) => old($k, $isEdit && $article->$k) ? 'checked' : '';
@endphp

<style>
/* ── Editor layout ── */
.editor-page { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
@media(max-width:1100px){ .editor-page{ grid-template-columns:1fr; } }

/* Top bar */
.editor-topbar {
    display:flex; align-items:center; justify-content:space-between;
    gap:12px; margin-bottom:20px; flex-wrap:wrap;
}
.editor-topbar__left{ display:flex; align-items:center; gap:12px; }
.editor-topbar__right{ display:flex; align-items:center; gap:8px; }

/* Status badge select */
.status-select {
    appearance:none;
    border:1.5px solid #E5E7EB; border-radius:6px;
    padding:7px 32px 7px 12px; font-size:.82rem; font-weight:600;
    cursor:pointer; background:#fff;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='%236B7280'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 10px center;
    transition:border-color .2s;
}
.status-select:focus { outline:none; border-color:#E85D04; }
.status-select.published { border-color:#10B981; color:#065F46; background-color:#ECFDF5; }
.status-select.draft     { border-color:#D97706; color:#92400E; background-color:#FFFBEB; }

/* Title input */
.title-input {
    width:100%; border:none; outline:none;
    font-size:1.6rem; font-weight:700; font-family:inherit;
    padding:0; margin-bottom:4px; color:#111;
    background:transparent;
    border-bottom:2px solid #F3F4F6;
    transition:border-color .2s;
}
.title-input:focus { border-color:#E85D04; }
.title-input::placeholder { color:#D1D5DB; }
.slug-preview { font-size:.72rem; color:#9CA3AF; margin-bottom:20px; }
.slug-preview span { color:#E85D04; }

/* Editor.js wrapper */
.editor-wrapper {
    border:1.5px solid #E5E7EB; border-radius:10px;
    min-height:480px; padding:20px 24px;
    background:#fff;
    transition:border-color .2s;
}
.editor-wrapper:focus-within { border-color:#E85D04; }
#editorjs .ce-block__content { max-width:100% !important; }
#editorjs .ce-toolbar__content { max-width:100% !important; }

/* Excerpt */
.excerpt-area {
    width:100%; border:1.5px solid #E5E7EB; border-radius:8px;
    padding:10px 14px; font-size:.875rem; font-family:inherit;
    resize:vertical; min-height:72px; outline:none;
    transition:border-color .2s; color:#374151;
}
.excerpt-area:focus { border-color:#E85D04; }

/* Featured image drop zone */
.img-dropzone {
    border:2px dashed #E5E7EB; border-radius:10px;
    padding:28px 16px; text-align:center; cursor:pointer;
    transition:all .2s; background:#FAFAFA;
    position:relative;
}
.img-dropzone:hover, .img-dropzone.drag-over { border-color:#E85D04; background:#FFF7F0; }
.img-dropzone input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; }
.img-dropzone__icon { font-size:2rem; margin-bottom:8px; }
.img-dropzone__text { font-size:.82rem; color:#6B7280; }
.img-dropzone__text strong { color:#E85D04; }
.img-preview { width:100%; height:160px; object-fit:cover; border-radius:8px; display:block; }

/* Sidebar cards */
.sidebar-card {
    background:#fff; border:1.5px solid #E5E7EB;
    border-radius:10px; padding:16px; margin-bottom:16px;
}
.sidebar-card__title {
    font-size:.7rem; font-weight:700; text-transform:uppercase;
    letter-spacing:.08em; color:#9CA3AF; margin-bottom:12px;
    display:flex; align-items:center; gap:6px;
}

/* Category radio cards */
.cat-options { display:flex; flex-direction:column; gap:6px; }
.cat-option { display:flex; align-items:center; gap:10px; padding:8px 10px; border-radius:7px; border:1.5px solid #F3F4F6; cursor:pointer; transition:all .15s; }
.cat-option:hover { border-color:#E5E7EB; background:#FAFAFA; }
.cat-option input[type=radio] { display:none; }
.cat-option.selected { border-color:var(--c); background:color-mix(in srgb, var(--c) 8%, white); }
.cat-option__dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
.cat-option__name { font-size:.82rem; font-weight:500; flex:1; }
.cat-option__check { opacity:0; transition:opacity .15s; }
.cat-option.selected .cat-option__check { opacity:1; }

/* Author selector */
.author-options { display:flex; flex-direction:column; gap:6px; }
.author-option { display:flex; align-items:center; gap:10px; padding:8px 10px; border-radius:7px; border:1.5px solid #F3F4F6; cursor:pointer; transition:all .15s; }
.author-option:hover { border-color:#E5E7EB; background:#FAFAFA; }
.author-option input[type=radio] { display:none; }
.author-option.selected { border-color:#E85D04; background:#FFF7F0; }
.author-option__avatar { width:30px; height:30px; border-radius:50%; background:#E85D04; color:#fff; font-size:.72rem; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.author-option__name { font-size:.82rem; font-weight:500; flex:1; }

/* Toggle flags */
.flag-row { display:flex; align-items:center; justify-content:space-between; padding:8px 0; border-bottom:1px solid #F9FAFB; }
.flag-row:last-child { border-bottom:none; padding-bottom:0; }
.flag-row__label { font-size:.82rem; font-weight:500; color:#374151; display:flex; align-items:center; gap:7px; }
.toggle-switch { position:relative; width:38px; height:22px; }
.toggle-switch input { opacity:0; width:0; height:0; }
.toggle-slider {
    position:absolute; inset:0; background:#E5E7EB; border-radius:11px; cursor:pointer; transition:.2s;
}
.toggle-slider::before {
    content:''; position:absolute; width:16px; height:16px; left:3px; top:3px;
    background:#fff; border-radius:50%; transition:.2s; box-shadow:0 1px 3px rgba(0,0,0,.15);
}
.toggle-switch input:checked + .toggle-slider { background:#E85D04; }
.toggle-switch input:checked + .toggle-slider::before { transform:translateX(16px); }

/* ── AI Panel ── */
.ai-panel { background: linear-gradient(135deg,#0F0F0F 0%,#1A1A1A 100%); border-radius:10px; padding:16px; color:#fff; border:1.5px solid #2A2A2A; }
.ai-panel__title { font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:rgba(255,255,255,.5); margin-bottom:12px; display:flex; align-items:center; gap:7px; }
.ai-panel__title svg { color:#E85D04; }
.ai-presets { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:12px; }
.ai-preset {
    font-size:.72rem; font-weight:600; padding:5px 10px;
    border-radius:999px; border:1.5px solid rgba(255,255,255,.12);
    background:rgba(255,255,255,.05); color:rgba(255,255,255,.7);
    cursor:pointer; transition:all .2s; white-space:nowrap;
}
.ai-preset:hover { border-color:#E85D04; color:#fff; background:rgba(232,93,4,.15); }
.ai-instruction {
    width:100%; background:rgba(255,255,255,.07); border:1.5px solid rgba(255,255,255,.1);
    border-radius:7px; color:#fff; font-size:.82rem; font-family:inherit;
    padding:9px 12px; resize:none; outline:none; min-height:72px;
    transition:border-color .2s; margin-bottom:10px;
}
.ai-instruction::placeholder { color:rgba(255,255,255,.25); }
.ai-instruction:focus { border-color:#E85D04; }
.ai-submit {
    width:100%; background:#E85D04; color:#fff; border:none; border-radius:7px;
    padding:10px; font-size:.82rem; font-weight:700; font-family:inherit;
    cursor:pointer; transition:background .2s; display:flex; align-items:center; justify-content:center; gap:7px;
}
.ai-submit:hover { background:#CF5200; }
.ai-submit:disabled { opacity:.5; cursor:not-allowed; }
.ai-scope { display:flex; gap:6px; margin-bottom:10px; }
.ai-scope-btn {
    flex:1; font-size:.72rem; font-weight:600; padding:6px 8px; border-radius:6px;
    border:1.5px solid rgba(255,255,255,.12); background:transparent; color:rgba(255,255,255,.5);
    cursor:pointer; transition:all .2s; text-align:center;
}
.ai-scope-btn.active { border-color:#E85D04; color:#fff; background:rgba(232,93,4,.15); }

/* AI response */
.ai-response { display:none; margin-top:14px; }
.ai-response__header { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:rgba(255,255,255,.4); margin-bottom:8px; display:flex; align-items:center; justify-content:space-between; }
.ai-response__text {
    background:rgba(255,255,255,.07); border:1.5px solid rgba(255,255,255,.1); border-radius:7px;
    padding:10px 12px; font-size:.82rem; line-height:1.6; color:rgba(255,255,255,.85);
    max-height:220px; overflow-y:auto; white-space:pre-wrap; word-break:break-word;
    margin-bottom:10px;
}
.ai-response__text::-webkit-scrollbar { width:4px; }
.ai-response__text::-webkit-scrollbar-thumb { background:rgba(255,255,255,.15); border-radius:2px; }
.ai-actions { display:flex; gap:8px; }
.ai-accept {
    flex:1; background:#10B981; color:#fff; border:none; border-radius:6px;
    padding:9px; font-size:.8rem; font-weight:700; font-family:inherit; cursor:pointer; transition:background .2s;
}
.ai-accept:hover { background:#059669; }
.ai-discard {
    flex:1; background:rgba(255,255,255,.08); color:rgba(255,255,255,.6); border:1.5px solid rgba(255,255,255,.12);
    border-radius:6px; padding:9px; font-size:.8rem; font-weight:700; font-family:inherit; cursor:pointer; transition:all .2s;
}
.ai-discard:hover { background:rgba(255,255,255,.12); color:#fff; }
.ai-spinner { display:none; justify-content:center; padding:20px 0; }
.ai-spinner svg { animation:spin 1s linear infinite; color:#E85D04; }
@keyframes spin { to{ transform:rotate(360deg); } }
.ai-error { display:none; background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.3); border-radius:6px; padding:10px; font-size:.78rem; color:#FCA5A5; margin-top:10px; }

/* Btn primary */
.btn-publish {
    background:#E85D04; color:#fff; border:none; border-radius:8px;
    padding:10px 22px; font-size:.875rem; font-weight:700; font-family:inherit;
    cursor:pointer; transition:background .2s; white-space:nowrap;
}
.btn-publish:hover { background:#CF5200; }
.btn-draft {
    background:#fff; color:#374151; border:1.5px solid #E5E7EB; border-radius:8px;
    padding:10px 18px; font-size:.875rem; font-weight:600; font-family:inherit;
    cursor:pointer; transition:all .2s; white-space:nowrap;
}
.btn-draft:hover { border-color:#9CA3AF; }

/* Schedule UI */
.schedule-tabs { display:flex; border:1.5px solid #E5E7EB; border-radius:8px; overflow:hidden; margin-bottom:14px; }
.schedule-tab {
    flex:1; padding:8px 6px; text-align:center; font-size:.75rem; font-weight:600;
    cursor:pointer; border:none; background:#fff; color:#6B7280;
    transition:all .15s; border-right:1.5px solid #E5E7EB;
}
.schedule-tab:last-child { border-right:none; }
.schedule-tab.active-draft     { background:#FFFBEB; color:#D97706; }
.schedule-tab.active-scheduled { background:#EFF6FF; color:#2563EB; }
.schedule-tab.active-published { background:#F0FDF4; color:#16A34A; }
.schedule-tab:hover:not(.active-draft):not(.active-scheduled):not(.active-published) { background:#F9FAFB; }

.schedule-date-row { display:flex; flex-direction:column; gap:4px; }
.schedule-hint { font-size:.7rem; color:#9CA3AF; margin-top:4px; min-height:16px; }

/* Date input */
.date-input {
    width:100%; border:1.5px solid #E5E7EB; border-radius:7px;
    padding:8px 12px; font-size:.82rem; font-family:inherit;
    outline:none; transition:border-color .2s;
}
.date-input:focus { border-color:#E85D04; }
label.field-label { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#9CA3AF; display:block; margin-bottom:6px; }
</style>

<form id="article-form" method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
    @csrf
    @if($formMethod === 'PUT') @method('PUT') @endif

    {{-- Hidden fields serialized from Editor.js --}}
    <input type="hidden" name="content" id="content-input">

    {{-- Top bar --}}
    <div class="editor-topbar">
        <div class="editor-topbar__left">
            <a href="{{ route('admin.articulos.index') }}"
               style="display:flex;align-items:center;gap:6px;font-size:.82rem;color:#6B7280;text-decoration:none;font-weight:500;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
                Notas
            </a>
            <span style="color:#D1D5DB;">/</span>
            <span style="font-size:.82rem;color:#374151;font-weight:600;">{{ $isEdit ? 'Editar nota' : 'Nueva nota' }}</span>
        </div>
        <div class="editor-topbar__right">
            @if($isEdit)
            <a href="{{ route('article', $article->slug) }}" target="_blank"
               style="display:flex;align-items:center;gap:5px;font-size:.78rem;color:#6B7280;text-decoration:none;padding:8px 12px;border:1.5px solid #E5E7EB;border-radius:7px;font-weight:500;transition:all .2s;"
               onmouseover="this.style.borderColor='#9CA3AF'" onmouseout="this.style.borderColor='#E5E7EB'">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                Ver publicada
            </a>
            @endif
            <button type="button" class="btn-draft" id="topbar-save-btn" onclick="submitFromMode()">
                Guardar
            </button>
        </div>
    </div>

    @if($errors->any())
    <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:8px;padding:12px 16px;margin-bottom:20px;">
        <ul style="margin:0;padding-left:16px;font-size:.82rem;color:#DC2626;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="editor-page">

        {{-- ── Main column ── --}}
        <div>
            {{-- Title --}}
            <input
                type="text"
                name="title"
                class="title-input"
                placeholder="Título de la nota..."
                value="{{ $old('title') }}"
                id="title-input"
                required
                autocomplete="off"
            >
            <p class="slug-preview">yociudadano.mx/nota/<span id="slug-preview">{{ $isEdit ? $article->slug : '...' }}</span></p>

            {{-- Excerpt --}}
            <label class="field-label" style="margin-bottom:6px;">Extracto / Lead</label>
            <textarea
                name="excerpt"
                class="excerpt-area"
                placeholder="Resumen de la nota que aparece en las portadas (recomendado: 1-2 oraciones)..."
                maxlength="500"
            >{{ $old('excerpt') }}</textarea>
            <p style="font-size:.7rem;color:#9CA3AF;text-align:right;margin-bottom:20px;">
                <span id="excerpt-count">{{ strlen($old('excerpt')) }}</span>/500
            </p>

            {{-- Editor.js --}}
            <label class="field-label">Contenido</label>
            <div class="editor-wrapper">
                <div id="editorjs"></div>
            </div>

            {{-- Featured image --}}
            <div style="margin-top:20px;">
                <label class="field-label">Imagen destacada (portada)</label>
                <div class="img-dropzone" id="img-dropzone">
                    <input type="file" name="image" id="img-input" accept="image/*" onchange="previewImage(this)">
                    @if($isEdit && $article->image_url)
                        <img src="{{ $article->image_url }}" alt="" class="img-preview" id="img-preview">
                        <p style="font-size:.72rem;color:#9CA3AF;margin-top:8px;">Haz clic para cambiar la imagen</p>
                    @else
                        <div id="img-placeholder">
                            <div class="img-dropzone__icon">🖼️</div>
                            <p class="img-dropzone__text"><strong>Haz clic</strong> o arrastra la imagen aquí</p>
                            <p style="font-size:.7rem;color:#9CA3AF;margin-top:4px;">JPG, PNG, WebP · Máx. 4MB</p>
                        </div>
                        <img src="" alt="" class="img-preview" id="img-preview" style="display:none;">
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Sidebar ── --}}
        <div>

            {{-- Category --}}
            <div class="sidebar-card">
                <div class="sidebar-card__title">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                    Sección
                </div>
                <div class="cat-options" id="cat-options">
                    @foreach($categories as $cat)
                    @php $selCat = old('category_id', $isEdit ? $article->category_id : null) == $cat->id; @endphp
                    <label class="cat-option {{ $selCat ? 'selected' : '' }}" style="--c:{{ $cat->color }}"
                           data-color="{{ $cat->color }}" onclick="selectCat(this)">
                        <input type="radio" name="category_id" value="{{ $cat->id }}" {{ $selCat ? 'checked' : '' }} required>
                        <span class="cat-option__dot" style="background:{{ $cat->color }}"></span>
                        <span class="cat-option__name">{{ $cat->name }}</span>
                        <svg class="cat-option__check" width="14" height="14" viewBox="0 0 24 24" fill="{{ $cat->color }}"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Author --}}
            <div class="sidebar-card">
                <div class="sidebar-card__title">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Autor
                </div>
                <div class="author-options">
                    @foreach($authors as $author)
                    @php $selAuth = old('author_id', $isEdit ? $article->author_id : null) == $author->id; @endphp
                    <label class="author-option {{ $selAuth ? 'selected' : '' }}" onclick="selectAuthor(this)">
                        <input type="radio" name="author_id" value="{{ $author->id }}" {{ $selAuth ? 'checked' : '' }} required>
                        <div class="author-option__avatar">{{ strtoupper(substr($author->name, 0, 1)) }}</div>
                        <span class="author-option__name">{{ $author->name }}</span>
                        @if($selAuth)
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#E85D04"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        @endif
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Publish settings --}}
            <div class="sidebar-card">
                <div class="sidebar-card__title">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Publicación
                </div>

                <input type="hidden" name="status" id="status-input" value="{{ $old('status', 'draft') }}">

                {{-- Mode tabs --}}
                @php
                    $initMode = 'draft';
                    if ($isEdit && $article->status === 'published') {
                        $initMode = $article->published_at?->isFuture() ? 'scheduled' : 'published';
                    } elseif ($old('status') === 'published') {
                        $initMode = 'published';
                    }
                @endphp

                <div class="schedule-tabs" id="schedule-tabs">
                    <button type="button" class="schedule-tab {{ $initMode === 'draft' ? 'active-draft' : '' }}"
                            data-mode="draft" onclick="setPublishMode('draft')">
                        Borrador
                    </button>
                    <button type="button" class="schedule-tab {{ $initMode === 'scheduled' ? 'active-scheduled' : '' }}"
                            data-mode="scheduled" onclick="setPublishMode('scheduled')">
                        Programar
                    </button>
                    <button type="button" class="schedule-tab {{ $initMode === 'published' ? 'active-published' : '' }}"
                            data-mode="published" onclick="setPublishMode('published')">
                        Publicar
                    </button>
                </div>

                {{-- Date picker --}}
                <div class="schedule-date-row" id="date-row">
                    <label class="field-label" id="date-label">Fecha de publicación</label>
                    <input
                        type="datetime-local"
                        name="published_at"
                        id="published-at-input"
                        class="date-input"
                        value="{{ $old('published_at', $isEdit && $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
                        onchange="onDateChange()"
                    >
                    <p class="schedule-hint" id="schedule-hint"></p>
                </div>

                <div class="flag-row" style="margin-top:10px;">
                    <span class="flag-row__label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#F59E0B"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        Nota destacada
                    </span>
                    <label class="toggle-switch">
                        <input type="checkbox" name="is_featured" value="1" id="is_featured" {{ $checked('is_featured') }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="flag-row">
                    <span class="flag-row__label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#EF4444"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        Imperdible (ticker)
                    </span>
                    <label class="toggle-switch">
                        <input type="checkbox" name="is_breaking" value="1" id="is_breaking" {{ $checked('is_breaking') }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>

            {{-- Serie --}}
            @if(isset($series) && $series->count())
            <div class="sidebar-card">
                <div class="sidebar-card__title">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    Serie
                </div>
                @php
                    $currentSerie = $isEdit ? $article->series->first() : null;
                    $currentOrder = $currentSerie ? $currentSerie->pivot->order : 1;
                @endphp
                <select name="serie_id" class="form-select form-select-sm mb-2" style="font-size:.82rem;">
                    <option value="">Sin serie</option>
                    @foreach($series as $s)
                        <option value="{{ $s->id }}" {{ old('serie_id', $currentSerie?->id) == $s->id ? 'selected' : '' }}>
                            {{ $s->title }}
                        </option>
                    @endforeach
                </select>
                <div id="serie-order-wrap" style="{{ (old('serie_id') || $currentSerie) ? '' : 'display:none;' }}">
                    <label style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9CA3AF;display:block;margin-bottom:5px;">Capítulo #</label>
                    <input type="number" name="serie_order" min="1" max="999"
                           value="{{ old('serie_order', $currentOrder) }}"
                           style="width:80px;border:1.5px solid #E5E7EB;border-radius:7px;padding:6px 10px;font-size:.82rem;outline:none;">
                </div>
                <script>
                document.querySelector('[name=serie_id]').addEventListener('change', function() {
                    document.getElementById('serie-order-wrap').style.display = this.value ? '' : 'none';
                });
                </script>
            </div>
            @endif

            {{-- AI Assistant --}}
            <div class="ai-panel">
                <div class="ai-panel__title">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#E85D04"><path d="M12 2a10 10 0 0 1 10 10 10 10 0 0 1-10 10A10 10 0 0 1 2 12 10 10 0 0 1 12 2m0 2a8 8 0 0 0-8 8 8 8 0 0 0 8 8 8 8 0 0 0 8-8 8 8 0 0 0-8-8m1 3v4h4v2h-4v4h-2v-4H7v-2h4V7h2z"/></svg>
                    Asistente IA
                </div>

                {{-- Scope --}}
                <div class="ai-scope">
                    <button type="button" class="ai-scope-btn active" data-scope="full" onclick="setScope(this)">Artículo completo</button>
                    <button type="button" class="ai-scope-btn" data-scope="excerpt" onclick="setScope(this)">Solo extracto</button>
                </div>

                {{-- Quick presets --}}
                <div class="ai-presets">
                    <button type="button" class="ai-preset" onclick="setPreset(this, 'Mejora la redacción general manteniendo el estilo periodístico')">✍️ Mejorar redacción</button>
                    <button type="button" class="ai-preset" onclick="setPreset(this, 'Acorta el texto eliminando redundancias sin perder información')">✂️ Acortar</button>
                    <button type="button" class="ai-preset" onclick="setPreset(this, 'Sugiere 3 posibles titulares alternativos para esta nota')">💡 Sugerir titulares</button>
                    <button type="button" class="ai-preset" onclick="setPreset(this, 'Corrige ortografía y gramática sin cambiar el contenido')">🔍 Revisar ortografía</button>
                    <button type="button" class="ai-preset" onclick="setPreset(this, 'Escribe un lead o extracto de 2 oraciones para esta nota')">📌 Generar extracto</button>
                </div>

                <textarea
                    class="ai-instruction"
                    id="ai-instruction"
                    placeholder="Escribe una instrucción específica (ej: 'Dale un tono más cercano al lector')..."
                    rows="3"
                ></textarea>

                <button type="button" class="ai-submit" id="ai-submit-btn" onclick="requestSuggestion()">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                    Solicitar sugerencia
                </button>

                <div class="ai-spinner" id="ai-spinner">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                </div>

                <div class="ai-error" id="ai-error"></div>

                <div class="ai-response" id="ai-response">
                    <div class="ai-response__header">
                        <span>Sugerencia de Claude</span>
                        <span id="ai-char-count" style="font-variant-numeric:tabular-nums;"></span>
                    </div>
                    <div class="ai-response__text" id="ai-response-text"></div>
                    <div class="ai-actions">
                        <button type="button" class="ai-accept" onclick="applyAiSuggestion()">
                            ✓ Aplicar
                        </button>
                        <button type="button" class="ai-discard" onclick="discardAiSuggestion()">
                            ✕ Descartar
                        </button>
                    </div>
                </div>
            </div>

        </div>{{-- /sidebar --}}
    </div>{{-- /editor-page --}}

</form>

{{-- Delete zone — MUST be outside the main form to avoid _method collision --}}
@if($isEdit)
<div style="margin-top:24px;padding-top:20px;border-top:1px solid #F3F4F6;display:flex;justify-content:flex-end;">
    <form method="POST" action="{{ route('admin.articulos.destroy', $article) }}"
          onsubmit="return confirm('¿Eliminar esta nota permanentemente? Esta acción no se puede deshacer.')">
        @csrf @method('DELETE')
        <button type="submit" style="background:none;border:1.5px solid #FECACA;color:#DC2626;border-radius:7px;padding:8px 16px;font-size:.78rem;font-weight:600;cursor:pointer;transition:all .2s;"
                onmouseover="this.style.background='#FEF2F2'" onmouseout="this.style.background='none'">
            Eliminar nota
        </button>
    </form>
</div>
@endif

{{-- ── Editor.js CDN ── --}}
<script src="https://cdn.jsdelivr.net/npm/@editorjs/editorjs@2.28.2/dist/editorjs.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/header@2.8.1/dist/header.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/list@1.9.0/dist/list.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/image@2.9.0/dist/image.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/embed@2.7.4/dist/embed.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/quote@2.6.0/dist/quote.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/delimiter@1.4.2/dist/delimiter.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@editorjs/raw@2.5.0/dist/raw.umd.min.js"></script>

<script>
// ── Existing content ──────────────────────────────────────────────────────────
const existingContent = @json($isEdit ? $article->content : '');

function contentToEditorBlocks(text) {
    if (!text || !text.trim()) return [];

    // Try JSON first (future articles saved as Editor.js JSON)
    try {
        const parsed = JSON.parse(text);
        if (parsed.blocks) return parsed.blocks;
    } catch(e) {}

    // Decide split strategy: prefer double-newline; fall back to single newline
    const hasParagraphBreaks = /\n\n/.test(text);
    const parts = text.split(hasParagraphBreaks ? /\n\n+/ : /\n/).map(p => p.trim()).filter(Boolean);

    const blocks = [];
    parts.forEach(part => {
        // Markdown heading: ## Title
        const mdH = part.match(/^(#{1,5})\s+(.+)/);
        if (mdH) {
            blocks.push({ type:'header', data:{ text: mdH[2].trim(), level: mdH[1].length } });
            return;
        }
        // HTML heading
        const htmlH = part.match(/^<h([1-5])[^>]*>(.*?)<\/h[1-5]>/i);
        if (htmlH) {
            blocks.push({ type:'header', data:{ text: stripTags(htmlH[2]), level: parseInt(htmlH[1]) } });
            return;
        }
        // Image tag
        if (/<img[^>]+>/i.test(part)) {
            const src = (part.match(/src=["']([^"']+)["']/) || [])[1] || '';
            const alt = (part.match(/alt=["']([^"']*)["']/) || [])[1] || '';
            if (src) {
                blocks.push({ type:'image', data:{ file:{url:src}, caption:alt, withBorder:false, withBackground:false, stretched:false } });
                return;
            }
        }
        // Iframe / raw embed
        if (part.includes('<iframe')) {
            blocks.push({ type:'raw', data:{ html: part } });
            return;
        }
        // Default: paragraph — strip outer <p> tags
        const cleaned = part.replace(/^<p[^>]*>\s*/i, '').replace(/\s*<\/p>$/i, '');
        if (cleaned) blocks.push({ type:'paragraph', data:{ text: cleaned } });
    });

    return blocks.length ? blocks : [{ type:'paragraph', data:{ text: text.trim() } }];
}

function stripTags(str) { return str.replace(/<[^>]+>/g, ''); }

// ── Editor.js init ────────────────────────────────────────────────────────────
const editor = new EditorJS({
    holder: 'editorjs',
    placeholder: 'Empieza a escribir la nota... Usa el botón + para agregar bloques.',
    autofocus: false,
    data: { blocks: contentToEditorBlocks(existingContent) },
    tools: {
        header: {
            class: Header,
            config: { levels:[1,2,3,4,5], defaultLevel:2 },
            shortcut: 'CMD+SHIFT+H',
        },
        list: {
            class: List,
            inlineToolbar: true,
            config: { defaultStyle:'unordered' },
        },
        image: {
            class: ImageTool,
            config: {
                uploader: {
                    uploadByFile(file) {
                        const fd = new FormData();
                        fd.append('image', file);
                        fd.append('_token', '{{ csrf_token() }}');
                        return fetch('{{ route("admin.editor.upload") }}', { method:'POST', body:fd })
                               .then(r => r.json());
                    },
                    uploadByUrl(url) {
                        return Promise.resolve({ success:1, file:{ url } });
                    }
                }
            }
        },
        embed: {
            class: Embed,
            config: {
                services: {
                    youtube: true,
                    vimeo: true,
                    twitter: true,
                    facebook: true,
                    instagram: true,
                }
            }
        },
        quote: { class: Quote, inlineToolbar: true, shortcut: 'CMD+SHIFT+O' },
        delimiter: Delimiter,
        raw: { class: RawTool },
    },
});

// ── Serialize Editor.js → HTML ────────────────────────────────────────────────
async function getEditorHtml() {
    const data = await editor.save();
    return data.blocks.map(block => {
        switch(block.type) {
            case 'header':
                return `<h${block.data.level}>${block.data.text}</h${block.data.level}>`;
            case 'paragraph':
                return `<p>${block.data.text}</p>`;
            case 'image': {
                const cap = block.data.caption ? `<figcaption>${block.data.caption}</figcaption>` : '';
                const cls = block.data.stretched ? ' stretched' : '';
                return `<figure class="article-img${cls}"><img src="${block.data.file.url}" alt="${block.data.caption || ''}"></figure>${cap}`;
            }
            case 'embed':
                return `<div class="embed-container"><iframe src="${block.data.embed}" width="${block.data.width}" height="${block.data.height}" frameborder="0" allowfullscreen></iframe>${block.data.caption ? `<p class="embed-caption">${block.data.caption}</p>` : ''}</div>`;
            case 'list': {
                const tag = block.data.style === 'ordered' ? 'ol' : 'ul';
                const items = block.data.items.map(i => `<li>${i}</li>`).join('');
                return `<${tag}>${items}</${tag}>`;
            }
            case 'quote':
                return `<blockquote><p>${block.data.text}</p>${block.data.caption ? `<cite>${block.data.caption}</cite>` : ''}</blockquote>`;
            case 'delimiter':
                return '<hr>';
            case 'raw':
                return block.data.html;
            default:
                return '';
        }
    }).filter(Boolean).join('\n');
}

// ── Publish mode ─────────────────────────────────────────────────────────────
let currentMode = '{{ $initMode }}';

function setPublishMode(mode) {
    currentMode = mode;

    // Update tab styles
    document.querySelectorAll('.schedule-tab').forEach(btn => {
        btn.classList.remove('active-draft', 'active-scheduled', 'active-published');
    });
    const activeTab = document.querySelector(`.schedule-tab[data-mode="${mode}"]`);
    if (mode === 'draft')      activeTab.classList.add('active-draft');
    if (mode === 'scheduled')  activeTab.classList.add('active-scheduled');
    if (mode === 'published')  activeTab.classList.add('active-published');

    // Update date label & hint
    const label = document.getElementById('date-label');
    const hint  = document.getElementById('schedule-hint');
    const dateInput = document.getElementById('published-at-input');

    if (mode === 'draft') {
        label.textContent = 'Fecha de publicación';
        hint.textContent  = 'Se guardará como borrador.';
        hint.style.color  = '#D97706';
    } else if (mode === 'scheduled') {
        label.textContent = 'Publicar el';
        hint.textContent  = dateInput.value ? formatScheduleHint(dateInput.value) : 'Selecciona la fecha y hora.';
        hint.style.color  = '#ffffffff';
        // If no date set, focus the field
        if (!dateInput.value) dateInput.focus();
    } else {
        label.textContent = 'Fecha de publicación';
        hint.textContent  = 'Se publicará de inmediato.';
        hint.style.color  = '#16A34A';
    }

    // Update topbar button
    const btn = document.getElementById('topbar-save-btn');
    if (mode === 'draft')      { btn.className = 'btn-draft';    btn.textContent = 'Guardar borrador'; }
    if (mode === 'scheduled')  { btn.className = 'btn-draft';    btn.style.borderColor = '#2563EB'; btn.style.color = '#2563EB'; btn.textContent = 'Programar'; }
    if (mode === 'published')  { btn.className = 'btn-publish';  btn.textContent = '{{ $isEdit ? "Actualizar" : "Publicar ahora" }}'; }
}

function onDateChange() {
    if (currentMode !== 'scheduled') return;
    const val = document.getElementById('published-at-input').value;
    const hint = document.getElementById('schedule-hint');
    if (val) {
        const d = new Date(val);
        hint.textContent = d > new Date() ? formatScheduleHint(val) : '⚠️ La fecha es en el pasado — se publicará de inmediato.';
    }
}

function formatScheduleHint(val) {
    const d = new Date(val);
    return '📅 ' + d.toLocaleDateString('es-MX', { weekday:'long', day:'numeric', month:'long' })
           + ' a las ' + d.toLocaleTimeString('es-MX', { hour:'2-digit', minute:'2-digit' });
}

// ── Form submit helpers ───────────────────────────────────────────────────────
async function submitFromMode() {
    const html = await getEditorHtml();
    if (!html.trim()) { alert('El contenido de la nota no puede estar vacío.'); return; }
    document.getElementById('content-input').value = html;

    if (currentMode === 'draft') {
        document.getElementById('status-input').value = 'draft';
    } else if (currentMode === 'scheduled') {
        const dateVal = document.getElementById('published-at-input').value;
        if (!dateVal) { alert('Selecciona la fecha y hora de publicación.'); return; }
        document.getElementById('status-input').value = 'published';
    } else {
        document.getElementById('status-input').value = 'published';
        // If no date set, controller will assign now()
    }

    document.getElementById('article-form').submit();
}

// Keep old aliases just in case
async function submitForm(status) {
    document.getElementById('status-input').value = status;
    const html = await getEditorHtml();
    if (!html.trim()) { alert('El contenido de la nota no puede estar vacío.'); return; }
    document.getElementById('content-input').value = html;
    document.getElementById('article-form').submit();
}
function saveDraft()     { setPublishMode('draft');     submitFromMode(); }
function savePublished() { setPublishMode('published'); submitFromMode(); }

// ── Init publish mode on load ────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => setPublishMode(currentMode));

// ── Slug preview ──────────────────────────────────────────────────────────────
document.getElementById('title-input').addEventListener('input', function() {
    const slug = this.value
        .toLowerCase()
        .normalize('NFD').replace(/[̀-ͯ]/g,'')
        .replace(/[^a-z0-9\s-]/g,'')
        .trim().replace(/\s+/g,'-');
    document.getElementById('slug-preview').textContent = slug || '...';
});

// ── Excerpt counter ───────────────────────────────────────────────────────────
const excerptEl = document.querySelector('textarea[name=excerpt]');
excerptEl.addEventListener('input', () => {
    document.getElementById('excerpt-count').textContent = excerptEl.value.length;
});

// ── Image preview ─────────────────────────────────────────────────────────────
function previewImage(input) {
    if (!input.files[0]) return;
    const url = URL.createObjectURL(input.files[0]);
    const preview = document.getElementById('img-preview');
    const placeholder = document.getElementById('img-placeholder');
    preview.src = url;
    preview.style.display = 'block';
    if (placeholder) placeholder.style.display = 'none';
}

// ── Category / Author radio UX ────────────────────────────────────────────────
function selectCat(label) {
    document.querySelectorAll('.cat-option').forEach(l => l.classList.remove('selected'));
    label.classList.add('selected');
    label.querySelector('input[type=radio]').checked = true;
}
function selectAuthor(label) {
    document.querySelectorAll('.author-option').forEach(l => {
        l.classList.remove('selected');
        const chk = l.querySelector('svg:last-child');
        if (chk) chk.style.opacity = '0';
    });
    label.classList.add('selected');
    label.querySelector('input[type=radio]').checked = true;
    const chk = label.querySelector('svg:last-child');
    if (chk) chk.style.opacity = '1';
}

// ── AI Panel ──────────────────────────────────────────────────────────────────
let aiScope = 'full';
let lastAiSuggestion = '';

function setScope(btn) {
    document.querySelectorAll('.ai-scope-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    aiScope = btn.dataset.scope;
}

function setPreset(btn, text) {
    document.getElementById('ai-instruction').value = text;
    document.getElementById('ai-instruction').focus();
    // brief visual feedback
    btn.style.background = 'rgba(232,93,4,.25)';
    btn.style.borderColor = '#E85D04';
    btn.style.color = '#fff';
    setTimeout(() => {
        btn.style.background = '';
        btn.style.borderColor = '';
        btn.style.color = '';
    }, 600);
}

async function getContentForAi() {
    if (aiScope === 'excerpt') {
        return document.querySelector('textarea[name=excerpt]').value || '';
    }
    return await getEditorHtml();
}

async function requestSuggestion() {
    const instruction = document.getElementById('ai-instruction').value.trim();
    if (!instruction) { document.getElementById('ai-instruction').focus(); return; }

    const content = await getContentForAi();
    if (!content.trim()) { alert('Agrega contenido antes de solicitar sugerencias.'); return; }

    // Show spinner
    const btn = document.getElementById('ai-submit-btn');
    btn.disabled = true;
    document.getElementById('ai-spinner').style.display = 'flex';
    document.getElementById('ai-response').style.display = 'none';
    document.getElementById('ai-error').style.display = 'none';

    try {
        const res = await fetch('{{ route("admin.ai.suggest") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ content, instruction }),
        });

        const data = await res.json();

        if (!res.ok || data.error) {
            throw new Error(data.error || 'Error desconocido');
        }

        lastAiSuggestion = data.suggestion;
        document.getElementById('ai-response-text').textContent = data.suggestion;
        document.getElementById('ai-char-count').textContent = data.suggestion.length + ' chars';
        document.getElementById('ai-response').style.display = 'block';

    } catch(e) {
        const errEl = document.getElementById('ai-error');
        errEl.textContent = e.message;
        errEl.style.display = 'block';
    } finally {
        btn.disabled = false;
        document.getElementById('ai-spinner').style.display = 'none';
    }
}

async function applyAiSuggestion() {
    if (!lastAiSuggestion) return;

    if (aiScope === 'excerpt') {
        document.querySelector('textarea[name=excerpt]').value = lastAiSuggestion;
        document.getElementById('excerpt-count').textContent = lastAiSuggestion.length;
        discardAiSuggestion();
        return;
    }

    // Disable button while applying
    const acceptBtn = document.querySelector('.ai-accept');
    acceptBtn.disabled = true;
    acceptBtn.textContent = 'Aplicando…';

    try {
        const blocks = contentToEditorBlocks(lastAiSuggestion);

        // Wait for editor to be ready before rendering
        await editor.isReady;
        await editor.render({ blocks });

        discardAiSuggestion();
    } catch(err) {
        console.error('Error al aplicar sugerencia:', err);
        // Fallback: put entire text in a single paragraph block
        try {
            await editor.isReady;
            await editor.render({ blocks:[{ type:'paragraph', data:{ text: lastAiSuggestion.trim() } }] });
            discardAiSuggestion();
        } catch(e2) {
            console.error('Fallback también falló:', e2);
            alert('No se pudo aplicar la sugerencia en el editor. Cópiala manualmente.');
        }
    } finally {
        acceptBtn.disabled = false;
        acceptBtn.textContent = '✓ Aplicar';
    }
}

function discardAiSuggestion() {
    document.getElementById('ai-response').style.display = 'none';
    document.getElementById('ai-response-text').textContent = '';
    document.getElementById('ai-instruction').value = '';
    lastAiSuggestion = '';
}
</script>
