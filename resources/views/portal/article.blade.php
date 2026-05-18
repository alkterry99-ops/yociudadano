@extends('portal.layout')

@section('title', $article->title)
@section('description', $article->excerpt)

@push('styles')
<style>

/* ── Newsletter strip ── */
.newsletter-strip {
    background: #0F0F0F;
    border-bottom: 1px solid rgba(255,255,255,.07);
    padding: 18px 0;
}
.newsletter-strip__inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
    display: flex;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
}
.newsletter-strip__copy {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
    min-width: 220px;
}
.newsletter-strip__icon {
    width: 36px;
    height: 36px;
    background: var(--orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.newsletter-strip__text strong {
    display: block;
    font-size: .88rem;
    font-weight: 700;
    color: #fff;
    line-height: 1.2;
}
.newsletter-strip__text span {
    font-size: .75rem;
    color: rgba(255,255,255,.45);
}
.newsletter-strip__form {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.newsletter-strip__input {
    background: rgba(255,255,255,.07);
    border: 1.5px solid rgba(255,255,255,.12);
    border-radius: 6px;
    color: #fff;
    font-size: .82rem;
    font-family: var(--sans);
    padding: 9px 16px;
    width: 240px;
    outline: none;
    transition: border-color .2s, background .2s;
}
.newsletter-strip__input::placeholder { color: rgba(255,255,255,.3); }
.newsletter-strip__input:focus {
    border-color: var(--orange);
    background: rgba(255,255,255,.1);
}
.newsletter-strip__btn {
    background: var(--orange);
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: .82rem;
    font-weight: 700;
    font-family: var(--sans);
    padding: 9px 20px;
    cursor: pointer;
    white-space: nowrap;
    transition: background .2s, transform .1s;
    letter-spacing: .02em;
}
.newsletter-strip__btn:hover { background: #CF5200; }
.newsletter-strip__btn:active { transform: scale(.97); }
.newsletter-strip__dismiss {
    background: none;
    border: none;
    color: rgba(255,255,255,.3);
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    transition: color .2s;
    flex-shrink: 0;
}
.newsletter-strip__dismiss:hover { color: rgba(255,255,255,.7); }
.newsletter-strip__success {
    display: none;
    align-items: center;
    gap: 8px;
    font-size: .82rem;
    color: #4ADE80;
    font-weight: 600;
}
.newsletter-strip__success svg { flex-shrink: 0; }

@media (max-width: 640px) {
    .newsletter-strip__input { width: 100%; }
    .newsletter-strip__form { width: 100%; }
    .newsletter-strip__btn  { flex: 1; }
}

/* ── Article top spacing ── */
.article-top-spacer { height: 40px; }

.article-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 48px;
    align-items: start;
}
.article-header { margin-bottom: 28px; }
.article-header .cat-badge { font-size: .75rem; }
.article-title {
    font-family: var(--serif);
    font-size: 2.2rem;
    font-weight: 700;
    line-height: 1.2;
    margin: 12px 0 16px;
    color: var(--black);
}
.article-meta {
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: .82rem;
    color: var(--gray-600);
    padding: 14px 0;
    border-top: 1px solid var(--gray-100);
    border-bottom: 1px solid var(--gray-100);
}
.article-meta__author { display: flex; align-items: center; gap: 8px; font-weight: 600; color: var(--black); }
.article-meta__author img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
.article-meta__author span { width: 32px; height: 32px; border-radius: 50%; background: var(--orange); color: white; display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem; }
.article-featured-img { width: 100%; border-radius: 6px; overflow: hidden; margin: 24px 0; aspect-ratio: 16/9; background: var(--gray-100); }
.article-featured-img img { width: 100%; height: 100%; object-fit: cover; }
.article-excerpt {
    font-size: 1.12rem;
    color: var(--gray-600);
    font-style: italic;
    border-left: 3px solid var(--orange);
    padding-left: 16px;
    margin-bottom: 24px;
    line-height: 1.6;
}
.article-content {
    font-size: 1rem;
    line-height: 1.8;
    color: #1F2937;
}
.article-content p { margin-bottom: 1.25em; }
.article-content h2 { font-family: var(--serif); font-size: 1.4rem; font-weight: 700; margin: 1.8em 0 .6em; }
.article-content h3 { font-family: var(--serif); font-size: 1.2rem; font-weight: 700; margin: 1.6em 0 .5em; }
.article-content img { max-width:100%; border-radius:6px; }
.article-content figure.article-img { margin:24px 0; }
.article-content figure.article-img img { width:100%; border-radius:8px; }
.article-content figcaption { font-size:.78rem; color:var(--gray-400); text-align:center; margin-top:6px; font-style:italic; }
.article-content .embed-container { margin:28px 0; border-radius:8px; overflow:hidden; aspect-ratio:16/9; background:#000; }
.article-content .embed-container iframe { width:100%; height:100%; border:none; }
.article-content .embed-caption { font-size:.78rem; color:var(--gray-400); margin-top:6px; text-align:center; }
.article-content ul, .article-content ol { padding-left:24px; margin-bottom:1.25em; }
.article-content li { margin-bottom:.4em; }
.article-content hr { border:none; border-top:2px solid #E5E7EB; margin:32px 0; }
.article-content blockquote {
    border-left: 3px solid var(--orange);
    padding: 12px 20px;
    margin: 24px 0;
    background: var(--gray-100);
    font-style: italic;
    color: var(--gray-600);
    border-radius: 0 4px 4px 0;
}

/* Sidebar */
.sidebar-widget { margin-bottom: 36px; }
.sidebar-widget .section-title { font-size: 1rem; }
.sidebar-article { display: flex; gap: 12px; margin-bottom: 16px; align-items: flex-start; }
.sidebar-article__img { width: 80px; height: 56px; flex-shrink: 0; border-radius: 3px; overflow: hidden; background: var(--gray-100); }
.sidebar-article__img img { width: 100%; height: 100%; object-fit: cover; }
.sidebar-article__title { font-family: var(--serif); font-size: .85rem; font-weight: 700; line-height: 1.3; color: var(--black); }
.sidebar-article:hover .sidebar-article__title { color: var(--orange); }
.sidebar-article__date { font-size: .72rem; color: var(--gray-400); margin-top: 3px; }

@media (max-width: 900px) {
    .article-layout { grid-template-columns: 1fr; }
    .article-title { font-size: 1.7rem; }
}
</style>
@endpush

@section('content')

{{-- ── Newsletter strip ── --}}
<div class="newsletter-strip" id="newsletter-strip">
    <div class="newsletter-strip__inner">
        <div class="newsletter-strip__copy">
            <div class="newsletter-strip__icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="white"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </div>
            <div class="newsletter-strip__text">
                <strong>Recibe nuestras investigaciones en tu correo</strong>
                <span>Sin spam. Solo periodismo ciudadano.</span>
            </div>
        </div>

        <form class="newsletter-strip__form" id="newsletter-form" onsubmit="handleNewsletterSubmit(event)">
            <input
                class="newsletter-strip__input"
                type="email"
                name="email"
                placeholder="tu@correo.com"
                required
                autocomplete="email"
            >
            <button type="submit" class="newsletter-strip__btn">Suscribirme</button>
        </form>

        <div class="newsletter-strip__success" id="newsletter-success">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#4ADE80"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            ¡Listo! Te avisaremos de cada nueva nota.
        </div>

        <button class="newsletter-strip__dismiss" onclick="dismissStrip()" aria-label="Cerrar">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
        </button>
    </div>
</div>

<div class="article-top-spacer"></div>
<div class="container">
    <div class="article-layout">

        {{-- ── Artículo ── --}}
        <article>
            <div class="article-header">
                <a href="{{ route('category', $article->category->slug) }}" class="cat-badge">
                    {{ $article->category->name }}
                </a>
                <h1 class="article-title">{{ $article->title }}</h1>
                <div class="article-meta">
                    <div class="article-meta__author">
                        @if($article->author->photo)
                            <img src="{{ asset('storage/'.$article->author->photo) }}" alt="{{ $article->author->name }}">
                        @else
                            <span>{{ strtoupper(substr($article->author->name, 0, 1)) }}</span>
                        @endif
                        {{ $article->author->name }}
                    </div>
                    <span>{{ $article->published_at->locale('es')->isoFormat('D [de] MMMM, YYYY') }}</span>
                    <span>{{ number_format($article->views) }} vistas</span>
                </div>
            </div>

            @if($article->image)
            <div class="article-featured-img">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}">
            </div>
            @endif

            @if($article->excerpt)
            <p class="article-excerpt">{{ $article->excerpt }}</p>
            @endif

            <div class="article-content">
                {!! $article->content !!}
            </div>
        </article>

        {{-- ── Sidebar ── --}}
        <aside>
            @if($related->count())
            <div class="sidebar-widget">
                <h3 class="section-title">Más de {{ $article->category->name }}</h3>
                @foreach($related as $rel)
                <a href="{{ route('article', $rel->slug) }}" class="sidebar-article">
                    <div class="sidebar-article__img">
                        @if($rel->image)
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" loading="lazy">
                        @else
                            <div style="width:100%;height:100%;background:#F3F4F6;"></div>
                        @endif
                    </div>
                    <div>
                        <div class="sidebar-article__title">{{ $rel->title }}</div>
                        <div class="sidebar-article__date">{{ $rel->published_at->locale('es')->isoFormat('D MMM, YYYY') }}</div>
                    </div>
                </a>
                @endforeach
            </div>
            @endif

            <div class="sidebar-widget">
                <h3 class="section-title">Secciones</h3>
                <ul style="list-style:none;">
                    @foreach($categories as $cat)
                    <li style="border-bottom:1px solid var(--gray-100);padding:8px 0;">
                        <a href="{{ route('category', $cat->slug) }}"
                           style="font-size:.875rem;font-weight:500;color:var(--gray-600);transition:color .2s;"
                           onmouseover="this.style.color='var(--orange)'"
                           onmouseout="this.style.color='var(--gray-600)'">
                            {{ $cat->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </aside>

    </div>
</div>
@endsection

@push('scripts')
<script>
    if (sessionStorage.getItem('nl_dismissed')) {
        document.getElementById('newsletter-strip').style.display = 'none';
    }

    function dismissStrip() {
        const strip = document.getElementById('newsletter-strip');
        strip.style.transition = 'opacity .3s, max-height .4s ease';
        strip.style.overflow   = 'hidden';
        strip.style.maxHeight  = strip.offsetHeight + 'px';
        strip.style.opacity    = '0';
        requestAnimationFrame(() => { strip.style.maxHeight = '0'; strip.style.padding = '0'; });
        setTimeout(() => { strip.style.display = 'none'; }, 420);
        sessionStorage.setItem('nl_dismissed', '1');
    }

    function handleNewsletterSubmit(e) {
        e.preventDefault();
        document.getElementById('newsletter-form').style.display    = 'none';
        document.getElementById('newsletter-success').style.display = 'flex';
        // TODO: conectar con endpoint / Mailchimp / ConvertKit
    }
</script>
@endpush
