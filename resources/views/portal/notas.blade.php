@extends('portal.layout')

@section('title', 'Todas las notas')
@section('description', 'Archivo completo de notas y reportajes de YoCiudadano — Ciudad Juárez.')

@push('styles')
<style>
    .notas-header {
        padding: 40px 0 32px;
        border-bottom: 1px solid #E5E7EB;
        margin-bottom: 36px;
    }
    .notas-header__eyebrow {
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        color: var(--orange);
        margin-bottom: 6px;
    }
    .notas-header__title {
        font-family: var(--serif);
        font-size: 2rem;
        font-weight: 700;
        color: var(--black);
        margin-bottom: 8px;
    }
    .notas-header__count {
        font-size: .85rem;
        color: var(--gray-400);
    }

    /* Filter bar */
    .filter-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 36px;
    }
    .filter-bar__label {
        font-size: .72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--gray-400);
        margin-right: 4px;
    }
    .filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: .75rem;
        font-weight: 600;
        border: 1.5px solid #E5E7EB;
        color: var(--gray-600);
        background: var(--white);
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
    }
    .filter-chip:hover { border-color: var(--orange); color: var(--orange); }
    .filter-chip.active { background: var(--orange); border-color: var(--orange); color: var(--white); }
    .filter-chip__dot {
        width: 7px; height: 7px;
        border-radius: 50%;
        background: currentColor;
        opacity: .6;
    }

    /* Two-column layout */
    .notas-layout {
        display: grid;
        grid-template-columns: 1fr 260px;
        gap: 40px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .notas-layout { grid-template-columns: 1fr 220px; gap: 28px; }
    }
    @media (max-width: 768px) {
        .notas-layout { grid-template-columns: 1fr; }
        .notas-sidebar { order: -1; }
    }

    /* Grid */
    .notas-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px 20px;
    }
    @media (max-width: 1100px) {
        .notas-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 560px) {
        .notas-grid { grid-template-columns: 1fr; gap: 20px; }
    }

    /* ── Sidebar ── */
    .notas-sidebar {
        position: sticky;
        top: 90px;
    }
    .sidebar-widget {
        background: #FAFAFA;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        overflow: hidden;
    }
    .sidebar-widget__head {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 14px 18px;
        background: var(--black);
        color: var(--white);
    }
    .sidebar-widget__head svg { opacity: .7; flex-shrink: 0; }
    .sidebar-widget__head span {
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
    }

    /* Year rows */
    .archive-year {
        border-bottom: 1px solid #E5E7EB;
    }
    .archive-year:last-child { border-bottom: none; }

    .archive-year__btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 18px;
        background: none;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s;
        color: var(--black);
    }
    .archive-year__btn:hover { background: #F3F4F6; }
    .archive-year__btn.active {
        background: #FFF7F0;
        color: var(--orange);
    }

    .archive-year__label {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: .88rem;
        font-weight: 700;
    }
    .archive-year__chevron {
        transition: transform .2s;
        opacity: .4;
    }
    .archive-year__btn.active .archive-year__chevron {
        transform: rotate(90deg);
        opacity: 1;
    }
    .archive-year__count {
        font-size: .72rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 999px;
        background: #E5E7EB;
        color: var(--gray-600);
    }
    .archive-year__btn.active .archive-year__count {
        background: #FFE5D0;
        color: var(--orange);
    }

    /* Month rows */
    .archive-months {
        display: none;
        background: #F9FAFB;
        border-top: 1px solid #E5E7EB;
    }
    .archive-months.open { display: block; }

    .archive-month {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 18px 7px 34px;
        font-size: .82rem;
        color: var(--gray-600);
        text-decoration: none;
        border-bottom: 1px solid #F0F1F2;
        transition: background .15s, color .15s;
    }
    .archive-month:last-child { border-bottom: none; }
    .archive-month:hover { background: #F0F1F2; color: var(--black); }
    .archive-month.active {
        color: var(--orange);
        font-weight: 600;
        background: #FFF7F0;
    }
    .archive-month__count {
        font-size: .7rem;
        color: #9CA3AF;
    }
    .archive-month.active .archive-month__count { color: var(--orange); opacity: .7; }

    /* Active year label pill */
    .year-filter-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        padding: 6px 12px 6px 10px;
        background: #FFF7F0;
        border: 1.5px solid #FFD0A8;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 600;
        color: var(--orange);
        text-decoration: none;
    }
    .year-filter-label svg { flex-shrink: 0; }

    /* Pagination */
    .pagination-wrap {
        margin-top: 44px;
        display: flex;
        justify-content: center;
    }
    .pagination-wrap nav { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
    .pagination-wrap span[aria-current="page"] span,
    .pagination-wrap a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border-radius: 6px;
        font-size: .82rem;
        font-weight: 500;
        border: 1.5px solid #E5E7EB;
        color: var(--gray-600);
        background: var(--white);
        text-decoration: none;
        transition: all .2s;
    }
    .pagination-wrap a:hover { border-color: var(--orange); color: var(--orange); }
    .pagination-wrap span[aria-current="page"] span {
        background: var(--orange); border-color: var(--orange); color: var(--white);
    }
    .pagination-wrap span[aria-disabled="true"] span {
        opacity: .35;
        display: inline-flex; align-items: center;
        min-width: 36px; height: 36px; padding: 0 10px;
        border-radius: 6px; font-size: .82rem;
        border: 1.5px solid #E5E7EB; color: var(--gray-600);
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 80px 0;
        color: var(--gray-400);
    }
    .empty-state svg { margin: 0 auto 16px; opacity: .25; }
    .empty-state p { font-size: .95rem; }
</style>
@endpush

@php
    $monthNames = [
        1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',
        5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',
        9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre',
    ];
    $activeYear = request('year');
    $activeMes  = request('mes');
@endphp

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="notas-header">
        <p class="notas-header__eyebrow">Archivo</p>
        <h1 class="notas-header__title">Todas las notas</h1>
        <p class="notas-header__count">{{ number_format($articles->total()) }} {{ $articles->total() === 1 ? 'nota publicada' : 'notas publicadas' }}</p>
    </div>

    {{-- Filter by category --}}
    @if($categories->count())
    <div class="filter-bar">
        <span class="filter-bar__label">Sección:</span>
        <a href="{{ route('notas', array_filter(['year' => $activeYear, 'mes' => $activeMes])) }}"
           class="filter-chip {{ !request('categoria') ? 'active' : '' }}">
            Todas
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('notas', array_filter(['categoria' => $cat->slug, 'year' => $activeYear, 'mes' => $activeMes])) }}"
           class="filter-chip {{ request('categoria') === $cat->slug ? 'active' : '' }}">
            <span class="filter-chip__dot" style="background:{{ $cat->color }};opacity:1;"></span>
            {{ $cat->name }}
        </a>
        @endforeach
    </div>
    @endif

    {{-- Active year / month indicator --}}
    @if($activeYear)
    <a href="{{ route('notas', array_filter(['categoria' => request('categoria')])) }}" class="year-filter-label">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
        {{ $activeYear }}{{ $activeMes ? ' — ' . $monthNames[(int)$activeMes] : '' }}
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
    </a>
    @endif

    {{-- Two-column layout --}}
    <div class="notas-layout">

        {{-- ── Main content ── --}}
        <div class="notas-main">
            @if($articles->count())
            <div class="notas-grid">
                @foreach($articles as $article)
                <a href="{{ route('article', $article->slug) }}" class="article-card">
                    <div class="article-card__img">
                        @if($article->image)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                        @else
                            <div class="img-placeholder">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="white"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="article-card__body">
                        <span class="cat-badge" style="color:{{ $article->category->color ?? 'var(--orange)' }}">
                            {{ $article->category->name }}
                        </span>
                        <h3 class="article-card__title">{{ $article->title }}</h3>
                        @if($article->excerpt)
                            <p style="font-size:.82rem;color:var(--gray-600);line-height:1.5;margin-bottom:8px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                {{ $article->excerpt }}
                            </p>
                        @endif
                        <div class="article-card__meta">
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

            <div class="pagination-wrap">
                {{ $articles->appends(request()->query())->links() }}
            </div>

            @else
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="#9CA3AF"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg>
                <p>No hay notas para este período.</p>
            </div>
            @endif
        </div>

        {{-- ── Sidebar archivo ── --}}
        <aside class="notas-sidebar">
            <div class="sidebar-widget">
                <div class="sidebar-widget__head">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
                    <span>Archivo por año</span>
                </div>

                @foreach($archiveYears as $yearRow)
                @php
                    $isActiveYear = (string)$yearRow->year === (string)$activeYear;
                @endphp
                <div class="archive-year">
                    <a href="{{ route('notas', array_filter(['year' => $yearRow->year, 'categoria' => request('categoria')])) }}"
                       class="archive-year__btn {{ $isActiveYear ? 'active' : '' }}">
                        <span class="archive-year__label">
                            <svg class="archive-year__chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                            {{ $yearRow->year }}
                        </span>
                        <span class="archive-year__count">{{ number_format($yearRow->total) }}</span>
                    </a>

                    {{-- Months sub-list (visible when this year is active) --}}
                    @if($isActiveYear && $archiveMonths->count())
                    <div class="archive-months open">
                        @foreach($archiveMonths as $monthRow)
                        @php $isActiveMes = (string)$monthRow->month === (string)$activeMes; @endphp
                        <a href="{{ route('notas', array_filter(['year' => $yearRow->year, 'mes' => $monthRow->month, 'categoria' => request('categoria')])) }}"
                           class="archive-month {{ $isActiveMes ? 'active' : '' }}">
                            {{ $monthNames[$monthRow->month] }}
                            <span class="archive-month__count">{{ $monthRow->total }}</span>
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach

                @if($archiveYears->isEmpty())
                <p style="padding:16px 18px;font-size:.82rem;color:var(--gray-400);">Sin registros aún.</p>
                @endif
            </div>
        </aside>

    </div>{{-- /.notas-layout --}}

</div>
@endsection
