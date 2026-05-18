@extends('portal.layout')
@section('title', 'Inicio')

@push('styles')
<style>
/* ── Hero ── */
.hero {
    position: relative;
    width: 100%;
    height: 90vh;
    min-height: 540px;
    max-height: 820px;
    overflow: hidden;
    background: var(--black);
}
.hero__bg {
    position: absolute; inset: 0;
    background-size: cover;
    background-position: center;
    transition: transform 8s cubic-bezier(.16,1,.3,1);
}
.hero:hover .hero__bg { transform: scale(1.03); }
.hero__overlay {
    position: absolute; inset: 0;
    background: linear-gradient(
        to right,
        rgba(0,0,0,.85) 0%,
        rgba(0,0,0,.55) 55%,
        rgba(0,0,0,.15) 100%
    ),
    linear-gradient(
        to top,
        rgba(0,0,0,.7) 0%,
        transparent 50%
    );
}
.hero__inner {
    position: relative;
    height: 100%;
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 32px;
    align-items: end;
    padding-bottom: 52px;
}
.hero__content { max-width: 640px; }
.hero__eyebrow {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
}
.hero__live {
    background: var(--orange);
    color: white;
    font-size: .65rem;
    font-weight: 800;
    letter-spacing: .1em;
    padding: 3px 10px;
    border-radius: 3px;
}
.hero__cat {
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: rgba(255,255,255,.7);
}
.hero__title {
    font-family: var(--serif);
    font-size: clamp(1.8rem, 3.5vw, 3rem);
    font-weight: 700;
    color: var(--white);
    line-height: 1.15;
    margin-bottom: 16px;
    animation: heroTitle .8s cubic-bezier(.16,1,.3,1) .2s both;
}
@keyframes heroTitle {
    from { opacity:0; transform: translateY(20px); }
    to   { opacity:1; transform: translateY(0); }
}
.hero__excerpt {
    font-size: 1rem;
    color: rgba(255,255,255,.65);
    line-height: 1.6;
    margin-bottom: 24px;
    animation: heroTitle .8s cubic-bezier(.16,1,.3,1) .35s both;
}
.hero__meta {
    font-size: .78rem;
    color: rgba(255,255,255,.45);
    animation: heroTitle .8s cubic-bezier(.16,1,.3,1) .45s both;
}
.hero__meta span + span::before { content: ' · '; }

/* Hero side panel */
.hero__panel {
    display: flex;
    flex-direction: column;
    gap: 1px;
    align-self: end;
    animation: heroTitle .8s cubic-bezier(.16,1,.3,1) .3s both;
}
.hero-side-card {
    background: rgba(10,10,10,.7);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,.08);
    padding: 14px 16px;
    display: flex;
    gap: 12px;
    align-items: flex-start;
    transition: background .2s;
    cursor: pointer;
    border-radius: 4px;
    margin-bottom: 4px;
}
.hero-side-card:hover { background: rgba(232,93,4,.15); border-color: rgba(232,93,4,.3); }
.hero-side-card__img {
    width: 72px; height: 52px;
    border-radius: 3px;
    overflow: hidden;
    flex-shrink: 0;
    background: #1A1A1A;
}
.hero-side-card__img img { width:100%;height:100%;object-fit:cover; }
.hero-side-card__cat { font-size: .62rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--orange); margin-bottom: 4px; }
.hero-side-card__title { font-family: var(--serif); font-size: .85rem; font-weight:700; color:var(--white); line-height:1.3; }
.hero-side-card__date { font-size: .68rem; color: rgba(255,255,255,.35); margin-top: 4px; }

/* ── Grid sections ── */
.grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 28px; }
.grid-4 { display: grid; grid-template-columns: repeat(4,1fr); gap: 24px; }
.section-block { padding: 52px 0; }
.section-block + .section-block { border-top: 1px solid #F0F0F0; }

/* ── Dark section ── */
.dark-section {
    background: var(--dark);
    padding: 52px 0;
    margin-top: 52px;
}
.dark-section .article-card__title { color: rgba(255,255,255,.9); }
.dark-section .article-card:hover .article-card__title { color: var(--orange); }
.dark-section .article-card__meta { color: rgba(255,255,255,.35); }
.dark-section .section-label__title { color: rgba(255,255,255,.9); }

/* ── Divider ── */
.orange-divider { width: 40px; height: 3px; background: var(--orange); border-radius: 2px; margin-bottom: 20px; }

/* ── Agenda Cultural ── */
.agenda-section {
    padding: 52px 0;
    border-top: 1px solid #F0F0F0;
}
.agenda-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-top: 4px;
}
.event-card {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    padding: 20px;
    border: 1px solid #EBEBEB;
    border-radius: 6px;
    background: #FAFAFA;
    transition: border-color .2s, box-shadow .2s;
}
.event-card:hover {
    border-color: var(--orange);
    box-shadow: 0 4px 16px rgba(232,93,4,.08);
}
.event-card--featured {
    grid-column: span 2;
    background: var(--black);
    border-color: transparent;
}
.event-card--featured .event-card__time,
.event-card--featured .event-card__title,
.event-card--featured .event-card__location,
.event-card--featured .event-card__org { color: rgba(255,255,255,.85); }
.event-card--featured .event-card__month { color: rgba(255,255,255,.45); }
.event-card--featured .event-card__day { color: var(--white); }
.event-card--featured:hover { border-color: var(--orange); }

.event-card__date-block {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 44px;
    padding: 8px 12px;
    background: var(--orange);
    border-radius: 4px;
    flex-shrink: 0;
}
.event-card__day {
    font-size: 1.6rem;
    font-weight: 800;
    color: var(--white);
    line-height: 1;
}
.event-card__month {
    font-size: .62rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: rgba(255,255,255,.75);
    margin-top: 2px;
}
.event-card__body { flex: 1; min-width: 0; }
.event-card__time {
    font-size: .72rem;
    font-weight: 600;
    color: var(--orange);
    letter-spacing: .04em;
    margin-bottom: 6px;
}
.event-card__title {
    font-family: var(--serif);
    font-size: .95rem;
    font-weight: 700;
    color: var(--black);
    line-height: 1.3;
    margin-bottom: 8px;
}
.event-card__title a { color: inherit; text-decoration: none; }
.event-card__title a:hover { color: var(--orange); }
.event-card__location {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: .72rem;
    color: #777;
    margin-bottom: 4px;
}
.event-card__org {
    font-size: .68rem;
    color: #999;
    font-style: italic;
}

@media (max-width: 960px) {
    .agenda-grid { grid-template-columns: repeat(2, 1fr); }
    .event-card--featured { grid-column: span 2; }
}
@media (max-width: 600px) {
    .agenda-grid { grid-template-columns: 1fr; }
    .event-card--featured { grid-column: span 1; }
}

@media (max-width: 960px) {
    .hero__inner { grid-template-columns: 1fr; }
    .hero__panel { display: none; }
    .grid-3 { grid-template-columns: repeat(2,1fr); }
    .grid-4 { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 600px) {
    .grid-3, .grid-4 { grid-template-columns: 1fr; }
    .hero { height: 70vh; }
}
</style>
@endpush

@section('content')

{{-- ── HERO ── --}}
@if($featured)
<section class="hero">
    @if($featured->image)
        <div class="hero__bg" style="background-image:url('{{ asset('storage/'.$featured->image) }}')"></div>
    @else
        <div class="hero__bg" style="background: linear-gradient(135deg,#1a1a2e,#16213e,#0f3460)"></div>
    @endif
    <div class="hero__overlay"></div>

    <div class="hero__inner">
        <a href="{{ route('article', $featured->slug) }}" class="hero__content">
            <div class="hero__eyebrow">
                <span class="hero__live">Destacado</span>
                <span class="hero__cat">{{ $featured->category->name }}</span>
            </div>
            <h1 class="hero__title">{{ $featured->title }}</h1>
            @if($featured->excerpt)
                <p class="hero__excerpt">{{ Str::limit($featured->excerpt, 140) }}</p>
            @endif
            <div class="hero__meta">
                <span>{{ $featured->author->name }}</span>
                <span>{{ $featured->published_at->locale('es')->isoFormat('D [de] MMMM, YYYY') }}</span>
            </div>
        </a>

        <div class="hero__panel">
            @foreach($heroSide as $article)
            <a href="{{ route('article', $article->slug) }}" class="hero-side-card">
                <div class="hero-side-card__img">
                    @if($article->image)
                        <img src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->title }}" loading="lazy">
                    @endif
                </div>
                <div>
                    <div class="hero-side-card__cat">{{ $article->category->name }}</div>
                    <div class="hero-side-card__title">{{ Str::limit($article->title, 72) }}</div>
                    <div class="hero-side-card__date">{{ $article->published_at->locale('es')->isoFormat('D MMM') }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Últimas noticias ── --}}
<div class="section-block">
    <div class="container">
        <div class="section-label">
            <div class="section-label__line"></div>
            <span class="section-label__text">Últimas</span>
            <span class="section-label__title">Noticias recientes</span>
        </div>
        <div class="grid-3">
            @forelse($latest->take(6) as $article)
            <a href="{{ route('article', $article->slug) }}" class="article-card">
                <div class="article-card__img">
                    @if($article->image)
                        <img src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->title }}" loading="lazy">
                    @else
                        <div class="img-placeholder">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="white"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
                        </div>
                    @endif
                </div>
                <div class="article-card__body">
                    <span class="cat-badge">{{ $article->category->name }}</span>
                    <h3 class="article-card__title">{{ $article->title }}</h3>
                    <div class="article-card__meta">
                        <span>{{ $article->author->name }}</span>
                        <span>{{ $article->published_at->locale('es')->isoFormat('D MMM, YYYY') }}</span>
                    </div>
                </div>
            </a>
            @empty
            <p style="color:var(--gray-400);grid-column:span 3;text-align:center;padding:40px 0;">No hay notas publicadas aún.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ── Agenda Cultural ── --}}
@if($events->count())
<div class="agenda-section">
    <div class="container">
        <div class="section-label">
            <div class="section-label__line"></div>
            <span class="section-label__text">Próximos</span>
            <span class="section-label__title">Agenda Cultural</span>
        </div>
        <div class="agenda-grid">
            @foreach($events as $event)
            <div class="event-card {{ $loop->first ? 'event-card--featured' : '' }}">
                <div class="event-card__date-block">
                    <span class="event-card__day">{{ $event->starts_at->format('d') }}</span>
                    <span class="event-card__month">{{ $event->starts_at->locale('es')->isoFormat('MMM') }}</span>
                </div>
                <div class="event-card__body">
                    <div class="event-card__time">
                        {{ $event->starts_at->format('H:i') }}
                        @if($event->ends_at) — {{ $event->ends_at->format('H:i') }}@endif hrs
                    </div>
                    <h3 class="event-card__title">
                        @if($event->link)
                            <a href="{{ $event->link }}" target="_blank" rel="noopener">{{ $event->title }}</a>
                        @else
                            {{ $event->title }}
                        @endif
                    </h3>
                    @if($event->location)
                        <div class="event-card__location">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            {{ $event->location }}
                        </div>
                    @endif
                    @if($event->organizer)
                        <div class="event-card__org">{{ $event->organizer }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ── Más noticias (dark section) ── --}}
@if($latest->count() > 6)
<div class="dark-section">
    <div class="container">
        <div class="section-label">
            <div class="section-label__line"></div>
            <span class="section-label__text" style="color:rgba(255,255,255,.5);">Más</span>
            <span class="section-label__title">Continúa leyendo</span>
        </div>
        <div class="grid-4">
            @foreach($latest->skip(6) as $article)
            <a href="{{ route('article', $article->slug) }}" class="article-card">
                <div class="article-card__img">
                    @if($article->image)
                        <img src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->title }}" loading="lazy">
                    @else
                        <div class="img-placeholder">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
                        </div>
                    @endif
                </div>
                <div class="article-card__body">
                    <span class="cat-badge">{{ $article->category->name }}</span>
                    <h3 class="article-card__title">{{ $article->title }}</h3>
                    <div class="article-card__meta">
                        <span>{{ $article->author->name }}</span>
                        <span>{{ $article->published_at->locale('es')->isoFormat('D MMM') }}</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
