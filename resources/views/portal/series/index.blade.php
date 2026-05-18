@extends('portal.layout')

@section('title', 'Series')
@section('description', 'Narrativas en profundidad: series de reportajes sobre Ciudad Juárez.')

@push('styles')
<style>
    .series-header {
        padding: 40px 0 32px;
        border-bottom: 1px solid #E5E7EB;
        margin-bottom: 40px;
    }
    .series-header__eyebrow {
        font-size: .72rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .1em; color: var(--orange); margin-bottom: 6px;
    }
    .series-header__title {
        font-family: var(--serif); font-size: 2rem; font-weight: 700;
        color: var(--black); margin-bottom: 8px;
    }
    .series-header__desc { font-size: .95rem; color: #6B7280; max-width: 560px; }

    .series-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 28px;
        margin-bottom: 60px;
    }

    .serie-card {
        text-decoration: none;
        display: flex;
        flex-direction: column;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #E5E7EB;
        transition: transform .2s, box-shadow .2s;
        background: #fff;
    }
    .serie-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0,0,0,.08);
    }
    .serie-card__cover {
        aspect-ratio: 16/9;
        overflow: hidden;
        background: #F3F4F6;
        position: relative;
    }
    .serie-card__cover img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform .4s;
    }
    .serie-card:hover .serie-card__cover img { transform: scale(1.04); }
    .serie-card__cover-placeholder {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #F3F4F6 0%, #E5E7EB 100%);
    }
    .serie-card__badge {
        position: absolute; top: 12px; left: 12px;
        background: var(--orange); color: #fff;
        font-size: .65rem; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; padding: 4px 10px; border-radius: 4px;
    }
    .serie-card__body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
    .serie-card__title {
        font-family: var(--serif); font-size: 1.1rem; font-weight: 700;
        color: var(--black); margin-bottom: 8px; line-height: 1.35;
    }
    .serie-card:hover .serie-card__title { color: var(--orange); }
    .serie-card__desc {
        font-size: .82rem; color: #6B7280; line-height: 1.6; flex: 1;
        margin-bottom: 14px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .serie-card__footer {
        display: flex; align-items: center; justify-content: space-between;
        font-size: .75rem; color: #9CA3AF;
    }
    .serie-card__count {
        display: flex; align-items: center; gap: 5px;
    }
    .serie-card__cta {
        color: var(--orange); font-weight: 600;
        display: flex; align-items: center; gap: 4px;
    }
</style>
@endpush

@section('content')
<div class="container">

    <div class="series-header">
        <div class="series-header__eyebrow">Periodismo en profundidad</div>
        <h1 class="series-header__title">Series</h1>
        <p class="series-header__desc">
            Narrativas que van más allá de la nota del día. Cada serie sigue una historia a lo largo del tiempo.
        </p>
    </div>

    @if($series->isEmpty())
        <p style="color:#9CA3AF;text-align:center;padding:60px 0;">Próximamente.</p>
    @else
    <div class="series-grid">
        @foreach($series as $serie)
        <a href="{{ route('portal.series.show', $serie->slug) }}" class="serie-card">
            <div class="serie-card__cover">
                @if($serie->cover_image_url)
                    <img src="{{ $serie->cover_image_url }}" alt="{{ $serie->title }}">
                @else
                    <div class="serie-card__cover-placeholder">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#D1D5DB" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    </div>
                @endif
                <span class="serie-card__badge">Serie</span>
            </div>
            <div class="serie-card__body">
                <div class="serie-card__title">{{ $serie->title }}</div>
                @if($serie->description)
                    <div class="serie-card__desc">{{ $serie->description }}</div>
                @endif
                <div class="serie-card__footer">
                    <span class="serie-card__count">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        {{ $serie->articles_count }} {{ $serie->articles_count === 1 ? 'capítulo' : 'capítulos' }}
                    </span>
                    <span class="serie-card__cta">
                        Leer serie
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @endif

</div>
@endsection
