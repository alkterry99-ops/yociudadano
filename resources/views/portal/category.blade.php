@extends('portal.layout')

@section('title', $category->name)
@section('description', 'Notas de la sección ' . $category->name . ' en YoCiudadano — Periodismo ciudadano de Ciudad Juárez.')

@push('styles')
<style>
/* ── Category hero ── */
.cat-hero {
    background: var(--black);
    padding: 36px 0 32px;
    margin-bottom: 0;
    border-bottom: 3px solid v-color;
    position: relative;
    overflow: hidden;
}
.cat-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 0% 50%, var(--cat-color-glow, rgba(232,93,4,.15)) 0%, transparent 65%);
    pointer-events: none;
}
.cat-hero__inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
    position: relative;
}
.cat-hero__eyebrow {
    font-size: .68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: rgba(255,255,255,.4);
    margin-bottom: 8px;
}
.cat-hero__name {
    font-family: var(--serif);
    font-size: 2.4rem;
    font-weight: 700;
    color: var(--white);
    line-height: 1.1;
    margin-bottom: 10px;
}
.cat-hero__accent {
    display: inline-block;
    width: 40px;
    height: 4px;
    border-radius: 2px;
    margin-bottom: 14px;
}
.cat-hero__count {
    font-size: .82rem;
    color: rgba(255,255,255,.4);
}

/* ── Layout ── */
.cat-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 48px;
    align-items: start;
    padding: 40px 0 60px;
}
@media (max-width: 960px) {
    .cat-layout { grid-template-columns: 1fr; }
    .cat-sidebar { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
}
@media (max-width: 600px) {
    .cat-sidebar { grid-template-columns: 1fr; }
    .cat-hero__name { font-size: 1.8rem; }
}

/* ── Featured first article ── */
.cat-featured {
    display: block;
    text-decoration: none;
    margin-bottom: 32px;
    border-bottom: 1px solid #F3F4F6;
    padding-bottom: 32px;
}
.cat-featured__img {
    width: 100%;
    aspect-ratio: 16/8;
    border-radius: 8px;
    overflow: hidden;
    background: #F3F4F6;
    margin-bottom: 16px;
}
.cat-featured__img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .6s cubic-bezier(.16,1,.3,1);
}
.cat-featured:hover .cat-featured__img img { transform: scale(1.04); }
.cat-featured__badge {
    font-size: .65rem;
    font-weight: 700;
    letter-spacing: .09em;
    text-transform: uppercase;
    margin-bottom: 6px;
    display: inline-block;
}
.cat-featured__title {
    font-family: var(--serif);
    font-size: 1.6rem;
    font-weight: 700;
    line-height: 1.25;
    color: var(--black);
    margin-bottom: 10px;
    transition: color .2s;
}
.cat-featured:hover .cat-featured__title { color: var(--orange); }
.cat-featured__excerpt {
    font-size: .9rem;
    color: var(--gray-600);
    line-height: 1.6;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.cat-featured__meta {
    font-size: .75rem;
    color: var(--gray-400);
}
.cat-featured__meta span + span::before { content: ' · '; }

/* ── Article grid ── */
.cat-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 28px 20px;
}
@media (max-width: 560px) {
    .cat-grid { grid-template-columns: 1fr; }
}

.cat-card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
}
.cat-card__img {
    aspect-ratio: 3/2;
    border-radius: 6px;
    overflow: hidden;
    background: #F3F4F6;
    margin-bottom: 10px;
    flex-shrink: 0;
}
.cat-card__img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .5s cubic-bezier(.16,1,.3,1);
}
.cat-card:hover .cat-card__img img { transform: scale(1.05); }
.cat-card__title {
    font-family: var(--serif);
    font-size: .95rem;
    font-weight: 700;
    line-height: 1.35;
    color: var(--black);
    margin-bottom: 6px;
    transition: color .2s;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.cat-card:hover .cat-card__title { color: var(--orange); }
.cat-card__meta {
    font-size: .7rem;
    color: var(--gray-400);
    margin-top: auto;
    padding-top: 6px;
}
.cat-card__meta span + span::before { content: ' · '; }

/* ── Placeholder ── */
.img-empty {
    width: 100%; height: 100%;
    background: #F9FAFB;
    display: flex; align-items: center; justify-content: center;
}

/* ── Pagination ── */
.cat-pagination {
    margin-top: 36px;
    display: flex;
    justify-content: flex-start;
    flex-wrap: wrap;
    gap: 6px;
}
.cat-pagination nav { display: flex; gap: 6px; flex-wrap: wrap; }
.cat-pagination span[aria-current="page"] span,
.cat-pagination a {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 36px; height: 36px; padding: 0 10px;
    border-radius: 6px; font-size: .82rem; font-weight: 500;
    border: 1.5px solid #E5E7EB; color: var(--gray-600);
    background: var(--white); text-decoration: none; transition: all .2s;
}
.cat-pagination a:hover { border-color: var(--orange); color: var(--orange); }
.cat-pagination span[aria-current="page"] span {
    background: var(--orange); border-color: var(--orange); color: var(--white);
}
.cat-pagination span[aria-disabled="true"] span {
    opacity: .35; display: inline-flex; align-items: center;
    min-width: 36px; height: 36px; padding: 0 10px;
    border-radius: 6px; font-size: .82rem;
    border: 1.5px solid #E5E7EB; color: var(--gray-600);
}

/* ── Sidebar ── */
.cat-sidebar { position: sticky; top: 80px; }
.sidebar-block { margin-bottom: 36px; }
.sidebar-block__title {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: var(--black);
    padding-bottom: 8px;
    margin-bottom: 16px;
    border-bottom: 2px solid;
}
.sidebar-row {
    display: flex;
    gap: 12px;
    margin-bottom: 14px;
    align-items: flex-start;
    text-decoration: none;
}
.sidebar-row:last-child { margin-bottom: 0; }
.sidebar-row__num {
    font-size: 1.05rem;
    font-weight: 800;
    color: #E5E7EB;
    min-width: 22px;
    line-height: 1;
    padding-top: 2px;
    flex-shrink: 0;
}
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
.sidebar-row__meta { font-size: .68rem; color: var(--gray-400); margin-top: 3px; }

/* Other categories */
.other-cats { display: flex; flex-wrap: wrap; gap: 8px; }
.other-cat-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: .72rem;
    font-weight: 600;
    border: 1.5px solid #E5E7EB;
    color: var(--gray-600);
    text-decoration: none;
    transition: all .2s;
    white-space: nowrap;
}
.other-cat-chip__dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.other-cat-chip:hover { border-color: currentColor; }

/* Newsletter sidebar */
.sidebar-newsletter {
    background: var(--black);
    border-radius: 8px;
    padding: 20px;
    color: white;
}
.sidebar-newsletter__icon {
    width: 36px; height: 36px;
    background: var(--orange);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 12px;
}
.sidebar-newsletter h4 {
    font-family: var(--serif);
    font-size: .95rem;
    font-weight: 700;
    margin-bottom: 6px;
    line-height: 1.3;
}
.sidebar-newsletter p {
    font-size: .75rem;
    color: rgba(255,255,255,.45);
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
.sidebar-nl-success {
    display: none;
    align-items: center;
    gap: 8px;
    font-size: .8rem;
    color: #4ADE80;
    font-weight: 600;
    padding-top: 4px;
}
</style>
@endpush

@section('content')

{{-- ── Category hero ── --}}
<div class="cat-hero" style="border-bottom-color: {{ $category->color }};">
    <div class="cat-hero__inner">
        <p class="cat-hero__eyebrow">Sección</p>
        <h1 class="cat-hero__name">{{ $category->name }}</h1>
        <div class="cat-hero__accent" style="background: {{ $category->color }};"></div>
        <p class="cat-hero__count">{{ $articles->total() }} {{ $articles->total() === 1 ? 'nota publicada' : 'notas publicadas' }}</p>
    </div>
</div>

<div class="container">
<div class="cat-layout">

    {{-- ── Main column ── --}}
    <div>
        @if($articles->count())

            @php $first = $articles->first(); @endphp

            {{-- Featured first article --}}
            <a href="{{ route('article', $first->slug) }}" class="cat-featured">
                <div class="cat-featured__img">
                    @if($first->image_url)
                        <img src="{{ $first->image_url }}" alt="{{ $first->title }}" loading="eager">
                    @else
                        <div class="img-empty">
                            <svg width="36" height="36" viewBox="0 0 24 24" fill="#D1D5DB"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
                        </div>
                    @endif
                </div>
                <span class="cat-featured__badge" style="color: {{ $category->color }}">{{ $category->name }}</span>
                <h2 class="cat-featured__title">{{ $first->title }}</h2>
                @if($first->excerpt)
                    <p class="cat-featured__excerpt">{{ $first->excerpt }}</p>
                @endif
                <div class="cat-featured__meta">
                    <span>{{ $first->author->name }}</span>
                    <span>{{ $first->published_at->locale('es')->isoFormat('D [de] MMMM, YYYY') }}</span>
                    @if($first->views > 0)
                        <span>{{ number_format($first->views) }} vistas</span>
                    @endif
                </div>
            </a>

            {{-- Rest in 2-col grid --}}
            @if($articles->count() > 1)
            <div class="cat-grid">
                @foreach($articles->skip(1) as $article)
                <a href="{{ route('article', $article->slug) }}" class="cat-card">
                    <div class="cat-card__img">
                        @if($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                        @else
                            <div class="img-empty">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="#D1D5DB"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
                            </div>
                        @endif
                    </div>
                    <h3 class="cat-card__title">{{ $article->title }}</h3>
                    <div class="cat-card__meta">
                        <span>{{ $article->author->name }}</span>
                        <span>{{ $article->published_at->locale('es')->isoFormat('D MMM, YYYY') }}</span>
                    </div>
                </a>
                @endforeach
            </div>
            @endif

            <div class="cat-pagination">
                {{ $articles->links() }}
            </div>

        @else
            <div style="text-align:center;padding:60px 0;color:var(--gray-400);">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="#D1D5DB" style="margin:0 auto 12px;display:block;"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg>
                <p style="font-size:.9rem;">No hay notas publicadas en esta sección aún.</p>
            </div>
        @endif
    </div>

    {{-- ── Sidebar ── --}}
    <aside class="cat-sidebar">

        {{-- Más leídas de esta sección --}}
        @if(isset($popular) && $popular->count())
        <div class="sidebar-block">
            <h3 class="sidebar-block__title" style="border-color: {{ $category->color }}; color: {{ $category->color }};">
                Lo más leído
            </h3>
            @foreach($popular as $i => $art)
            <a href="{{ route('article', $art->slug) }}" class="sidebar-row">
                <span class="sidebar-row__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div>
                    <div class="sidebar-row__title">{{ $art->title }}</div>
                    <div class="sidebar-row__meta">
                        {{ number_format($art->views) }} vistas
                        · {{ $art->published_at->locale('es')->isoFormat('D MMM') }}
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif

        {{-- Otras secciones --}}
        @if(isset($otherCategories) && $otherCategories->count())
        <div class="sidebar-block">
            <h3 class="sidebar-block__title" style="border-color:#E5E7EB;">Otras secciones</h3>
            <div class="other-cats">
                @foreach($otherCategories as $cat)
                <a href="{{ route('category', $cat->slug) }}"
                   class="other-cat-chip"
                   style="color: {{ $cat->color }}; border-color: {{ $cat->color }}22;">
                    <span class="other-cat-chip__dot" style="background: {{ $cat->color }};"></span>
                    {{ $cat->name }}
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Newsletter --}}
        <div class="sidebar-newsletter">
            <div class="sidebar-newsletter__icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="white"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </div>
            <h4>Recibe nuestras investigaciones</h4>
            <p>Sin spam. Solo periodismo ciudadano de Juárez.</p>
            <form onsubmit="handleCatNewsletter(event)">
                <input type="email" placeholder="tu@correo.com" required autocomplete="email">
                <button type="submit">Suscribirme</button>
            </form>
            <div class="sidebar-nl-success" id="cat-nl-success">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="#4ADE80"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                ¡Listo! Te tenemos en cuenta.
            </div>
        </div>

    </aside>

</div>
</div>
@endsection

@push('scripts')
<script>
    function handleCatNewsletter(e) {
        e.preventDefault();
        e.currentTarget.style.display = 'none';
        document.getElementById('cat-nl-success').style.display = 'flex';
        // TODO: conectar con endpoint / Mailchimp / ConvertKit
    }
</script>
@endpush
