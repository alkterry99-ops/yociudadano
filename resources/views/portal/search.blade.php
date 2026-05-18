@extends('portal.layout')

@section('title', $q ? 'Búsqueda: ' . $q : 'Buscar')
@section('description', 'Resultados de búsqueda en YoCiudadano')

@push('styles')
<style>
/* ── Layout ── */
.search-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 48px;
    align-items: start;
    padding: 40px 0 60px;
}
@media (max-width: 900px) {
    .search-layout { grid-template-columns: 1fr; gap: 36px; }
    .search-sidebar { order: -1; }
}

/* ── Search header ── */
.search-header { margin-bottom: 28px; }
.search-header__label {
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--gray-400);
    margin-bottom: 6px;
}
.search-header__title {
    font-family: var(--serif);
    font-size: 1.9rem;
    font-weight: 700;
    color: var(--black);
    line-height: 1.2;
}
.search-header__title em {
    font-style: normal;
    color: var(--orange);
}
.search-header__count {
    margin-top: 6px;
    font-size: .82rem;
    color: var(--gray-400);
}

/* ── New search bar ── */
.search-bar {
    display: flex;
    gap: 0;
    margin-bottom: 32px;
    border: 1.5px solid #E5E7EB;
    border-radius: 8px;
    overflow: hidden;
    transition: border-color .2s;
}
.search-bar:focus-within { border-color: var(--orange); }
.search-bar input {
    flex: 1;
    border: none;
    outline: none;
    padding: 12px 16px;
    font-size: .9rem;
    font-family: var(--sans);
    color: var(--black);
    background: var(--white);
}
.search-bar button {
    background: var(--orange);
    border: none;
    padding: 0 20px;
    cursor: pointer;
    color: white;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .82rem;
    font-weight: 700;
    font-family: var(--sans);
    transition: background .2s;
}
.search-bar button:hover { background: #CF5200; }

/* ── Result list item ── */
.result-item {
    display: flex;
    gap: 16px;
    padding: 20px 0;
    border-bottom: 1px solid #F3F4F6;
    text-decoration: none;
    align-items: flex-start;
    transition: background .15s;
}
.result-item:first-child { padding-top: 0; }
.result-item:last-child { border-bottom: none; }
.result-item__img {
    width: 120px;
    height: 80px;
    flex-shrink: 0;
    border-radius: 6px;
    overflow: hidden;
    background: #F3F4F6;
}
.result-item__img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s cubic-bezier(.16,1,.3,1);
}
.result-item:hover .result-item__img img { transform: scale(1.06); }
.result-item__body { flex: 1; min-width: 0; }
.result-item__cat {
    font-size: .65rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--orange);
    margin-bottom: 4px;
    display: block;
}
.result-item__title {
    font-family: var(--serif);
    font-size: 1.05rem;
    font-weight: 700;
    line-height: 1.35;
    color: var(--black);
    margin-bottom: 6px;
    transition: color .2s;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.result-item:hover .result-item__title { color: var(--orange); }
.result-item__excerpt {
    font-size: .82rem;
    color: var(--gray-600);
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 8px;
}
.result-item__meta {
    font-size: .72rem;
    color: var(--gray-400);
}
.result-item__meta span + span::before { content: ' · '; }

/* ── Placeholder img ── */
.result-placeholder {
    width: 100%; height: 100%;
    background: linear-gradient(135deg, #E5E7EB 0%, #F9FAFB 100%);
    display: flex; align-items: center; justify-content: center;
}

/* ── Pagination ── */
.search-pagination {
    margin-top: 32px;
    display: flex;
    justify-content: flex-start;
}
.search-pagination nav { display: flex; gap: 6px; flex-wrap: wrap; }
.search-pagination span[aria-current="page"] span,
.search-pagination a {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 36px; height: 36px; padding: 0 10px;
    border-radius: 6px; font-size: .82rem; font-weight: 500;
    border: 1.5px solid #E5E7EB; color: var(--gray-600);
    background: var(--white); text-decoration: none; transition: all .2s;
}
.search-pagination a:hover { border-color: var(--orange); color: var(--orange); }
.search-pagination span[aria-current="page"] span {
    background: var(--orange); border-color: var(--orange); color: var(--white);
}
.search-pagination span[aria-disabled="true"] span {
    opacity: .35; display: inline-flex; align-items: center;
    min-width: 36px; height: 36px; padding: 0 10px;
    border-radius: 6px; font-size: .82rem;
    border: 1.5px solid #E5E7EB; color: var(--gray-600);
}

/* ── Empty state ── */
.search-empty {
    text-align: center;
    padding: 60px 0;
    color: var(--gray-400);
}
.search-empty svg { margin: 0 auto 16px; opacity: .2; }
.search-empty h3 { font-family: var(--serif); font-size: 1.2rem; color: var(--gray-600); margin-bottom: 8px; }
.search-empty p { font-size: .875rem; }

/* ── Sidebar ── */
.search-sidebar { position: sticky; top: 80px; }
.sidebar-block { margin-bottom: 36px; }
.sidebar-block__title {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--black);
    border-bottom: 2px solid var(--orange);
    padding-bottom: 8px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.sidebar-block__title::before {
    content: '';
    width: 3px; height: 14px;
    background: var(--orange);
    border-radius: 2px;
    display: none;
}

/* Sidebar article row */
.sidebar-row {
    display: flex;
    gap: 12px;
    margin-bottom: 14px;
    align-items: flex-start;
    text-decoration: none;
}
.sidebar-row:last-child { margin-bottom: 0; }
.sidebar-row__num {
    font-size: 1.1rem;
    font-weight: 800;
    color: #E5E7EB;
    min-width: 24px;
    line-height: 1;
    padding-top: 2px;
}
.sidebar-row__img {
    width: 72px; height: 50px;
    border-radius: 4px; overflow: hidden;
    background: #F3F4F6; flex-shrink: 0;
}
.sidebar-row__img img { width:100%; height:100%; object-fit:cover; }
.sidebar-row__title {
    font-family: var(--serif);
    font-size: .83rem;
    font-weight: 700;
    line-height: 1.35;
    color: var(--black);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color .2s;
}
.sidebar-row:hover .sidebar-row__title { color: var(--orange); }
.sidebar-row__date { font-size: .68rem; color: var(--gray-400); margin-top: 3px; }

/* Newsletter sidebar card */
.sidebar-newsletter {
    background: var(--black);
    border-radius: 8px;
    padding: 20px;
    color: white;
}
.sidebar-newsletter__icon {
    width: 38px; height: 38px;
    background: var(--orange);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 12px;
}
.sidebar-newsletter h4 {
    font-family: var(--serif);
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 6px;
    line-height: 1.3;
}
.sidebar-newsletter p {
    font-size: .78rem;
    color: rgba(255,255,255,.5);
    margin-bottom: 14px;
    line-height: 1.5;
}
.sidebar-newsletter input {
    width: 100%;
    background: rgba(255,255,255,.08);
    border: 1.5px solid rgba(255,255,255,.12);
    border-radius: 6px;
    color: white;
    font-size: .8rem;
    font-family: var(--sans);
    padding: 9px 12px;
    outline: none;
    margin-bottom: 8px;
    transition: border-color .2s;
}
.sidebar-newsletter input::placeholder { color: rgba(255,255,255,.3); }
.sidebar-newsletter input:focus { border-color: var(--orange); }
.sidebar-newsletter button {
    width: 100%;
    background: var(--orange);
    color: white;
    border: none;
    border-radius: 6px;
    padding: 10px;
    font-size: .82rem;
    font-weight: 700;
    font-family: var(--sans);
    cursor: pointer;
    transition: background .2s;
}
.sidebar-newsletter button:hover { background: #CF5200; }
.sidebar-newsletter__success {
    display: none;
    align-items: center;
    gap: 8px;
    font-size: .82rem;
    color: #4ADE80;
    font-weight: 600;
    padding-top: 4px;
}
</style>
@endpush

@section('content')
<div class="container">
<div class="search-layout">

    {{-- ── Columna principal ── --}}
    <div>
        {{-- Header --}}
        <div class="search-header">
            <p class="search-header__label">Búsqueda</p>
            @if($q)
                <h1 class="search-header__title">Resultados para: <em>{{ $q }}</em></h1>
                <p class="search-header__count">
                    {{ $articles->total() }} {{ $articles->total() === 1 ? 'nota encontrada' : 'notas encontradas' }}
                </p>
            @else
                <h1 class="search-header__title">¿Qué quieres leer?</h1>
            @endif
        </div>

        {{-- Barra de búsqueda --}}
        <form class="search-bar" action="{{ route('search') }}" method="GET">
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Busca una nota, tema o persona..."
                autofocus
                autocomplete="off"
            >
            <button type="submit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                Buscar
            </button>
        </form>

        {{-- Resultados --}}
        @if($q && $articles->count())

            <div class="result-list">
                @foreach($articles as $article)
                <a href="{{ route('article', $article->slug) }}" class="result-item">
                    <div class="result-item__img">
                        @if($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                        @else
                            <div class="result-placeholder">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="#D1D5DB"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="result-item__body">
                        <span class="result-item__cat" style="color:{{ $article->category->color ?? 'var(--orange)' }}">
                            {{ $article->category->name }}
                        </span>
                        <div class="result-item__title">{{ $article->title }}</div>
                        @if($article->excerpt)
                            <p class="result-item__excerpt">{{ $article->excerpt }}</p>
                        @endif
                        <div class="result-item__meta">
                            <span>{{ $article->author->name }}</span>
                            <span>{{ $article->published_at->locale('es')->isoFormat('D MMM, YYYY') }}</span>
                            @if($article->views > 0)
                                <span>{{ number_format($article->views) }} vistas</span>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="search-pagination">
                {{ $articles->appends(['q' => $q])->links() }}
            </div>

        @elseif($q)
            <div class="search-empty">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="#9CA3AF"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                <h3>Sin resultados para "{{ $q }}"</h3>
                <p>Intenta con otras palabras clave o explora las secciones del portal.</p>
            </div>
        @endif
    </div>

    {{-- ── Sidebar ── --}}
    <aside class="search-sidebar">

        {{-- Notas recientes --}}
        @if(isset($recent) && $recent->count())
        <div class="sidebar-block">
            <h3 class="sidebar-block__title">Recientes</h3>
            @foreach($recent as $i => $art)
            <a href="{{ route('article', $art->slug) }}" class="sidebar-row">
                <span class="sidebar-row__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div class="sidebar-row__img">
                    @if($art->image_url)
                        <img src="{{ $art->image_url }}" alt="{{ $art->title }}" loading="lazy">
                    @else
                        <div style="width:100%;height:100%;background:#F3F4F6;"></div>
                    @endif
                </div>
                <div>
                    <div class="sidebar-row__title">{{ $art->title }}</div>
                    <div class="sidebar-row__date">{{ $art->published_at->locale('es')->isoFormat('D MMM, YYYY') }}</div>
                </div>
            </a>
            @endforeach
        </div>
        @endif

        {{-- Más leídas --}}
        @if(isset($popular) && $popular->count())
        <div class="sidebar-block">
            <h3 class="sidebar-block__title">Más leídas</h3>
            @foreach($popular as $i => $art)
            <a href="{{ route('article', $art->slug) }}" class="sidebar-row">
                <span class="sidebar-row__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div>
                    <div class="sidebar-row__title">{{ $art->title }}</div>
                    <div class="sidebar-row__date">
                        {{ $art->category->name }}
                        &nbsp;·&nbsp;
                        {{ number_format($art->views) }} vistas
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif

        {{-- Newsletter --}}
        <div class="sidebar-newsletter">
            <div class="sidebar-newsletter__icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="white"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </div>
            <h4>Recibe nuestras investigaciones</h4>
            <p>Sin spam. Solo periodismo ciudadano de Juárez.</p>
            <form onsubmit="handleSidebarNewsletter(event)">
                <input type="email" placeholder="tu@correo.com" required autocomplete="email" id="sidebar-nl-email">
                <button type="submit">Suscribirme</button>
            </form>
            <div class="sidebar-newsletter__success" id="sidebar-nl-success">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="#4ADE80"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                ¡Listo! Te tenemos en cuenta.
            </div>
        </div>

    </aside>

</div>
</div>
@endsection

@push('scripts')
<script>
    function handleSidebarNewsletter(e) {
        e.preventDefault();
        e.currentTarget.style.display = 'none';
        document.getElementById('sidebar-nl-success').style.display = 'flex';
        // TODO: conectar con endpoint / Mailchimp / ConvertKit
    }
</script>
@endpush
