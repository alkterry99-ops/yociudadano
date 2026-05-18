@extends('portal.layout')

@section('title', $serie->title . ' — Serie')
@section('description', $serie->description ?: 'Serie de reportajes: ' . $serie->title)

@push('styles')
<style>
    /* ── Hero ── */
    .serie-hero {
        padding: 48px 0 36px;
        border-bottom: 1px solid #E5E7EB;
        margin-bottom: 48px;
    }
    .serie-hero__eyebrow {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: .7rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .1em; color: var(--orange); margin-bottom: 14px;
        text-decoration: none;
    }
    .serie-hero__eyebrow:hover { text-decoration: underline; }
    .serie-hero__layout {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 32px;
        align-items: start;
    }
    @media(max-width:640px){ .serie-hero__layout { grid-template-columns: 1fr; } }
    .serie-hero__title {
        font-family: var(--serif); font-size: clamp(1.8rem, 4vw, 2.6rem);
        font-weight: 700; color: var(--black); line-height: 1.2; margin-bottom: 14px;
    }
    .serie-hero__desc { font-size: 1rem; color: #4B5563; line-height: 1.75; max-width: 600px; }
    .serie-hero__cover {
        width: 220px; border-radius: 10px; overflow: hidden;
        box-shadow: 0 8px 24px rgba(0,0,0,.1); flex-shrink: 0;
    }
    .serie-hero__cover img { width: 100%; display: block; object-fit: cover; }
    .serie-stats {
        display: flex; align-items: center; gap: 20px;
        margin-top: 20px; padding-top: 20px;
        border-top: 1px solid #F3F4F6;
    }
    .serie-stat { font-size: .78rem; color: #6B7280; }
    .serie-stat strong { color: var(--black); font-size: 1.1rem; display: block; }

    /* ── Chapters ── */
    .chapters-label {
        font-size: .72rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .1em; color: #9CA3AF; margin-bottom: 20px;
    }
    .chapter-list { display: flex; flex-direction: column; gap: 0; }

    .chapter-item {
        display: grid;
        grid-template-columns: 48px 1fr auto;
        gap: 0;
        text-decoration: none;
        align-items: stretch;
        border-bottom: 1px solid #F3F4F6;
        transition: background .15s;
    }
    .chapter-item:first-child { border-top: 1px solid #F3F4F6; }
    .chapter-item:hover { background: #FFFBF7; }

    .chapter-item__num {
        display: flex; align-items: center; justify-content: center;
        font-size: .75rem; font-weight: 800; color: #D1D5DB;
        padding: 20px 0;
        border-right: 1px solid #F3F4F6;
        transition: color .15s;
    }
    .chapter-item:hover .chapter-item__num { color: var(--orange); }

    .chapter-item__body { padding: 18px 20px; }
    .chapter-item__cat {
        font-size: .65rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .08em; margin-bottom: 5px;
    }
    .chapter-item__title {
        font-family: var(--serif); font-size: 1rem; font-weight: 600;
        color: var(--black); line-height: 1.35; margin-bottom: 6px;
    }
    .chapter-item:hover .chapter-item__title { color: var(--orange); }
    .chapter-item__excerpt {
        font-size: .8rem; color: #9CA3AF; line-height: 1.55;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
    }
    .chapter-item__meta { font-size: .72rem; color: #9CA3AF; margin-top: 8px; }

    .chapter-item__img {
        width: 100px; flex-shrink: 0;
        display: flex; align-items: center; padding: 12px 12px 12px 0;
    }
    .chapter-item__img img {
        width: 100%; aspect-ratio: 3/2; object-fit: cover; border-radius: 6px;
    }
    @media(max-width:540px){
        .chapter-item { grid-template-columns: 40px 1fr; }
        .chapter-item__img { display: none; }
    }

    /* ── Current reading badge ── */
    .chapter-item.current .chapter-item__num {
        color: var(--orange);
    }
    .chapter-item.current .chapter-item__body { background: #FFFBF7; }

    /* ── Share ── */
    .serie-share {
        margin-top: 48px; padding: 24px; background: #F9FAFB;
        border-radius: 10px; display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap; gap: 16px;
    }
    .serie-share__text { font-size: .875rem; font-weight: 600; color: var(--black); }
    .serie-share__buttons { display: flex; gap: 8px; }
    .share-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 14px; border-radius: 7px; border: 1.5px solid #E5E7EB;
        font-size: .75rem; font-weight: 600; text-decoration: none;
        background: #fff; color: #374151; transition: all .15s;
    }
    .share-btn:hover { border-color: #9CA3AF; background: #F9FAFB; }
    .share-btn--fb:hover { border-color: #1877F2; color: #1877F2; }
    .share-btn--tw:hover { border-color: #000; color: #000; }
    .share-btn--wa:hover { border-color: #25D366; color: #25D366; }
</style>
@endpush

@section('content')
<div class="container">

    {{-- Hero --}}
    <div class="serie-hero">
        <a href="{{ route('portal.series.index') }}" class="serie-hero__eyebrow">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
            Series
        </a>
        <div class="serie-hero__layout">
            <div>
                <h1 class="serie-hero__title">{{ $serie->title }}</h1>
                @if($serie->description)
                    <p class="serie-hero__desc">{{ $serie->description }}</p>
                @endif
                <div class="serie-stats">
                    <div class="serie-stat">
                        <strong>{{ $chapters->count() }}</strong>
                        {{ $chapters->count() === 1 ? 'capítulo' : 'capítulos' }}
                    </div>
                    @if($chapters->isNotEmpty())
                    <div class="serie-stat">
                        <strong>{{ $chapters->first()->published_at?->format('M Y') }}</strong>
                        inicio
                    </div>
                    <div class="serie-stat">
                        <strong>{{ $chapters->last()->published_at?->format('M Y') }}</strong>
                        último capítulo
                    </div>
                    @endif
                </div>
            </div>
            @if($serie->cover_image_url)
            <div class="serie-hero__cover">
                <img src="{{ $serie->cover_image_url }}" alt="{{ $serie->title }}">
            </div>
            @endif
        </div>
    </div>

    {{-- Chapters --}}
    <div class="chapters-label">Capítulos de la serie</div>

    @if($chapters->isEmpty())
        <p style="color:#9CA3AF;padding:40px 0;">Esta serie aún no tiene capítulos publicados.</p>
    @else
    <div class="chapter-list">
        @foreach($chapters as $chapter)
        <a href="{{ route('article', $chapter->slug) }}" class="chapter-item">
            <div class="chapter-item__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="chapter-item__body">
                <div class="chapter-item__cat" style="color:{{ $chapter->category->color }};">
                    {{ $chapter->category->name }}
                </div>
                <div class="chapter-item__title">{{ $chapter->title }}</div>
                @if($chapter->excerpt)
                    <div class="chapter-item__excerpt">{{ $chapter->excerpt }}</div>
                @endif
                <div class="chapter-item__meta">
                    {{ $chapter->author->name }}
                    @if($chapter->published_at)
                        &nbsp;·&nbsp; {{ $chapter->published_at->translatedFormat('d \d\e F \d\e Y') }}
                    @endif
                </div>
            </div>
            @if($chapter->image_url)
            <div class="chapter-item__img">
                <img src="{{ $chapter->image_url }}" alt="">
            </div>
            @endif
        </a>
        @endforeach
    </div>
    @endif

    {{-- Share --}}
    <div class="serie-share">
        <span class="serie-share__text">Comparte esta serie</span>
        <div class="serie-share__buttons">
            @php $url = urlencode(url()->current()); $text = urlencode($serie->title . ' — Serie de YoCiudadano'); @endphp
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank" class="share-btn share-btn--fb">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                Facebook
            </a>
            <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $text }}" target="_blank" class="share-btn share-btn--tw">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                X
            </a>
            <a href="https://wa.me/?text={{ $text }}%20{{ $url }}" target="_blank" class="share-btn share-btn--wa">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                WhatsApp
            </a>
        </div>
    </div>

</div>
@endsection
