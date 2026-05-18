<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'YoCiudadano') — YoCiudadano</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}" sizes="32x32">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <meta name="description" content="@yield('description', 'Portal de investigación y análisis ciudadano de Ciudad Juárez.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;0,8..60,700;1,8..60,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --orange:     #E85D04;
            --orange-glow:#E85D0440;
            --black:      #0A0A0A;
            --dark:       #111111;
            --dark2:      #1A1A1A;
            --white:      #FFFFFF;
            --gray-100:   #F5F5F5;
            --gray-400:   #9CA3AF;
            --gray-600:   #4B5563;
            --serif:      'Source Serif 4', Georgia, serif;
            --sans:       'Inter', system-ui, sans-serif;
        }

        html { scroll-behavior: smooth; }
        body { font-family: var(--sans); background: var(--white); color: var(--black); overflow-x: hidden; }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }

        /* ── Page transition ── */
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .page-enter { animation: pageFadeIn .6s cubic-bezier(.16,1,.3,1) both; }

        /* ── Breaking bar ── */
        .breaking-bar {
            background: var(--orange);
            color: var(--white);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            height: 32px;
            overflow: hidden;
            position: relative;
            z-index: 200;
        }
        .breaking-bar__label {
            background: var(--black);
            padding: 0 18px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .breaking-bar__ticker {
            flex: 1;
            overflow: hidden;
            mask-image: linear-gradient(to right, transparent 0%, black 4%, black 96%, transparent 100%);
        }
        .breaking-bar__ticker ul {
            list-style: none;
            display: flex;
            gap: 60px;
            white-space: nowrap;
            animation: ticker 50s linear infinite;
        }
        .breaking-bar__ticker ul li { display: inline-flex; align-items: center; gap: 8px; }
        .breaking-bar__ticker ul li::before { content: '◆'; font-size: .5rem; opacity: .6; }
        @keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .breaking-bar__date {
            padding: 0 18px;
            white-space: nowrap;
            flex-shrink: 0;
            font-weight: 400;
            font-size: .68rem;
            border-left: 1px solid rgba(255,255,255,.25);
            letter-spacing: .03em;
        }

        /* ── Header ── */
        .site-header {
            background: var(--black);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .site-header__inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .site-logo { display: flex; align-items: center; gap: 10px; }
        .site-logo__icon {
            width: 36px; height: 36px;
            background: var(--orange);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .site-logo__icon svg { width: 20px; height: 20px; fill: var(--white); }
        .site-logo__name {
            font-family: var(--serif);
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: -.01em;
            line-height: 1;
        }
        .site-logo__name span { color: var(--orange); }

        /* ── Nav ── */
        .site-nav { background: var(--dark2); border-bottom: 1px solid rgba(255,255,255,.06); }
        .site-nav__inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 0;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .site-nav__inner::-webkit-scrollbar { display: none; }
        .site-nav a {
            color: rgba(255,255,255,.65);
            font-size: .8rem;
            font-weight: 500;
            padding: 12px 16px;
            display: block;
            white-space: nowrap;
            transition: color .2s;
            letter-spacing: .02em;
            text-transform: uppercase;
            position: relative;
        }
        .site-nav a::after {
            content: '';
            position: absolute;
            bottom: 0; left: 16px; right: 16px;
            height: 2px;
            background: var(--orange);
            transform: scaleX(0);
            transition: transform .25s cubic-bezier(.16,1,.3,1);
        }
        .site-nav a:hover, .site-nav a.active { color: var(--white); }
        .site-nav a:hover::after, .site-nav a.active::after { transform: scaleX(1); }

        /* ── Live data chips ── */
        .live-data {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
            justify-content: center;
        }
        .live-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 20px;
            padding: 4px 10px;
            font-size: .72rem;
            color: rgba(255,255,255,.75);
            white-space: nowrap;
            transition: background .2s;
            cursor: default;
        }
        .live-chip:hover { background: rgba(255,255,255,.12); }
        .live-chip__icon { font-size: .78rem; line-height: 1; flex-shrink: 0; }
        .live-chip__label { color: rgba(255,255,255,.4); font-size: .65rem; text-transform: uppercase; letter-spacing: .04em; }
        .live-chip__value { color: var(--white); font-weight: 600; }
        .live-chip--loading .live-chip__value {
            display: inline-block;
            width: 40px; height: 10px;
            background: rgba(255,255,255,.12);
            border-radius: 4px;
            animation: shimmer 1.4s infinite;
        }
        @keyframes shimmer {
            0%,100% { opacity: .4; }
            50%      { opacity: .9; }
        }
        .live-chip--bridge { cursor: default; }
        .live-chip--bridge .live-chip__wait {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            font-size: .68rem;
        }
        .wait-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }
        .wait-low    { background: #22C55E; }
        .wait-medium { background: #F59E0B; }
        .wait-high   { background: #EF4444; }
        @media (max-width: 900px) { .live-data { display: none; } }

        /* ── Search ── */
        .header-search { position: relative; }
        .header-search input {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 999px;
            color: var(--white);
            font-size: .82rem;
            padding: 7px 36px 7px 16px;
            width: 200px;
            outline: none;
            transition: all .25s;
            font-family: var(--sans);
        }
        .header-search input::placeholder { color: rgba(255,255,255,.35); }
        .header-search input:focus { border-color: var(--orange); background: rgba(255,255,255,.12); width: 240px; }
        .header-search button {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: rgba(255,255,255,.4);
            display: flex;
        }

        /* ── Container ── */
        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }

        /* ── Section label ── */
        .section-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .section-label__line {
            width: 3px; height: 18px;
            background: var(--orange);
            border-radius: 2px;
        }
        .section-label__text {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--orange);
        }
        .section-label__title {
            font-family: var(--serif);
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin-left: 4px;
        }

        /* ── Category badge ── */
        .cat-badge {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--orange);
            display: inline-block;
        }

        /* ── Glass card ── */
        .glass-card {
            background: rgba(255,255,255,.06);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 8px;
            overflow: hidden;
        }

        /* ── Article card (light) ── */
        .article-card {
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .article-card { animation: cardIn .5s cubic-bezier(.16,1,.3,1) both; }
        .article-card:nth-child(2) { animation-delay: .08s; }
        .article-card:nth-child(3) { animation-delay: .16s; }
        .article-card:nth-child(4) { animation-delay: .24s; }
        .article-card:nth-child(5) { animation-delay: .32s; }
        .article-card:nth-child(6) { animation-delay: .40s; }

        .article-card__img {
            aspect-ratio: 16/9;
            overflow: hidden;
            border-radius: 6px;
            background: #E5E7EB;
        }
        .article-card__img img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform .6s cubic-bezier(.16,1,.3,1);
        }
        .article-card:hover .article-card__img img { transform: scale(1.05); }
        .article-card__body { padding-top: 12px; }
        .article-card__title {
            font-family: var(--serif);
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.35;
            color: var(--black);
            margin: 5px 0 8px;
            transition: color .2s;
        }
        .article-card:hover .article-card__title { color: var(--orange); }
        .article-card__meta { font-size: .72rem; color: var(--gray-400); }
        .article-card__meta span + span::before { content: ' · '; }

        /* ── Placeholder image ── */
        .img-placeholder {
            width: 100%; height: 100%;
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .img-placeholder svg { opacity: .2; }

        /* ── Footer ── */
        .site-footer {
            background: var(--black);
            color: rgba(255,255,255,.45);
            margin-top: 80px;
            padding: 48px 0 24px;
            font-size: .82rem;
        }
        .site-footer__grid {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 40px;
        }
        .site-footer h4 {
            color: rgba(255,255,255,.9);
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: 16px;
        }
        .site-footer ul { list-style: none; }
        .site-footer ul li + li { margin-top: 10px; }
        .site-footer ul li a { transition: color .2s; }
        .site-footer ul li a:hover { color: var(--orange); }
        .site-footer__bottom {
            max-width: 1280px;
            margin: 0 auto;
            padding: 20px 24px 0;
            border-top: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: .72rem;
        }

        @media (max-width: 900px) {
            .site-footer__grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 600px) {
            .site-footer__grid { grid-template-columns: 1fr; gap: 28px; }
            .site-footer__bottom { flex-direction: column; gap: 8px; text-align: center; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Breaking bar --}}
<div class="breaking-bar">
    <div class="breaking-bar__label">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
        Imperdible
    </div>
    <div class="breaking-bar__ticker">
        <ul id="ticker-list">
            @if(isset($breaking) && $breaking->count())
                @foreach($breaking as $b)
                    <li><a href="{{ route('article', $b->slug) }}">{{ $b->title }}</a></li>
                @endforeach
                @foreach($breaking as $b)
                    <li><a href="{{ route('article', $b->slug) }}">{{ $b->title }}</a></li>
                @endforeach
            @else
                <li>Bienvenido a YoCiudadano — Investigación y análisis ciudadano de Ciudad Juárez</li>
                <li>Bienvenido a YoCiudadano — Investigación y análisis ciudadano de Ciudad Juárez</li>
            @endif
        </ul>
    </div>
    <div class="breaking-bar__date">
        {{ \Carbon\Carbon::now()->locale('es')->isoFormat('D MMM YYYY') }}
    </div>
</div>

{{-- Header --}}
<header class="site-header">
    <div class="site-header__inner">
        <a href="{{ route('home') }}" class="site-logo">
            <img src="{{ asset('assets/images/logoblanco.png') }}" alt="YoCiudadano" style="height:36px;width:auto;display:block;">
        </a>

        {{-- Live data: dólar + puentes --}}
        <div class="live-data" id="live-data">
            {{-- Dólar --}}
            <div class="live-chip live-chip--loading" id="chip-dolar" title="Tipo de cambio USD/MXN">
                <span class="live-chip__icon">💵</span>
                <span class="live-chip__label">USD</span>
                <span class="live-chip__value" id="dolar-value"></span>
            </div>
            {{-- Puentes (se insertan dinámicamente) --}}
            <div id="chips-puentes" style="display:contents;"></div>
        </div>

        <form class="header-search" action="{{ route('search') }}" method="GET">
            <input type="text" name="q" placeholder="Buscar notas..." value="{{ request('q') }}">
            <button type="submit">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>
        </form>
    </div>
</header>

{{-- Nav --}}
<nav class="site-nav">
    <div class="site-nav__inner">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a>
        <a href="{{ route('notas') }}" class="{{ request()->routeIs('notas') ? 'active' : '' }}">Todas las notas</a>
        <a href="{{ route('portal.series.index') }}" class="{{ request()->routeIs('portal.series.*') ? 'active' : '' }}">Series</a>
        <a href="{{ route('portal.mensual.index') }}" class="{{ request()->routeIs('portal.mensual.*') ? 'active' : '' }}">La Mensual</a>
        @if(isset($categories))
            @foreach($categories as $cat)
                <a href="{{ route('category', $cat->slug) }}"
                   class="{{ request()->is('categoria/'.$cat->slug) ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        @endif
    </div>
</nav>

{{-- Content --}}
<div class="page-enter">
    @yield('content')
</div>

{{-- Footer --}}
<footer class="site-footer">
    <div class="site-footer__grid">
        <div>
            <div style="margin-bottom:16px;">
                <img src="{{ asset('assets/images/logoblanco.png') }}" alt="YoCiudadano" style="height:28px;width:auto;display:block;">
            </div>
            <p style="line-height:1.7;max-width:280px;">Periodismo de investigación y análisis ciudadano de Ciudad Juárez, Chihuahua.</p>
        </div>
        <div>
            <h4>Secciones</h4>
            <ul>
                @if(isset($categories))
                    @foreach($categories as $cat)
                        <li><a href="{{ route('category', $cat->slug) }}">{{ $cat->name }}</a></li>
                    @endforeach
                @endif
            </ul>
        </div>
        <div>
            <h4>Portal</h4>
            <ul>
                <li><a href="{{ route('home') }}">Inicio</a></li>
                <li><a href="{{ route('notas') }}">Todas las notas</a></li>
                <li><a href="{{ route('search') }}">Buscar</a></li>
                <li><a href="{{ route('portal.series.index') }}">Series</a></li>
                <li><a href="{{ route('portal.mensual.index') }}">La Mensual</a></li>
                <li><a href="{{ route('admin.dashboard') }}">Administración</a></li>
            </ul>
        </div>
    </div>
    <div class="site-footer__bottom">
        <span>© {{ date('Y') }} YoCiudadano. Todos los derechos reservados.</span>
        <span>Investigación y análisis ciudadano</span>
    </div>
</footer>

{{-- Live data: dólar y puentes --}}
<script>
(function () {
    // ── helpers ────────────────────────────────────────────────────────────────
    function waitColor(min) {
        if (!min || min === 'N/A') return '';
        const n = parseInt(min, 10);
        if (isNaN(n))       return '';
        if (n <= 20)        return 'wait-low';
        if (n <= 45)        return 'wait-medium';
        return 'wait-high';
    }
    function dot(cls) {
        return cls ? `<span class="wait-dot ${cls}"></span>` : '';
    }
    function fmtMin(val) {
        if (!val || val === '0' || val === 'N/A') return null;
        return parseInt(val, 10) + ' min';
    }
    function bridgeName(nombre) {
        // Shorten long names
        return nombre
            .replace('Bridge of the Americas', 'Americas')
            .replace('Paso del Norte', 'PDN')
            .replace('Ysleta / Zaragoza', 'Zaragoza')
            .replace('Stanton Street', 'Stanton')
            .replace('El Paso ', '');
    }

    // ── Dólar ──────────────────────────────────────────────────────────────────
    fetch('/api/portada/dolar')
        .then(r => r.json())
        .then(data => {
            const chip = document.getElementById('chip-dolar');
            const val  = document.getElementById('dolar-value');
            if (!chip) return;
            chip.classList.remove('live-chip--loading');
            if (data && data.rate) {
                val.textContent = '$' + data.rate.toFixed(2) + ' MXN';
                chip.title = 'Tipo de cambio USD/MXN · ' + (data.date || '');
            } else {
                chip.style.display = 'none';
            }
        })
        .catch(() => {
            const chip = document.getElementById('chip-dolar');
            if (chip) chip.style.display = 'none';
        });

    // ── Puentes ────────────────────────────────────────────────────────────────
    // Placeholder skeleton mientras carga
    const pContainer = document.getElementById('chips-puentes');
    if (pContainer) {
        for (let i = 0; i < 3; i++) {
            const sk = document.createElement('div');
            sk.className = 'live-chip live-chip--loading live-chip--bridge';
            sk.innerHTML = '<span class="live-chip__icon">🚗</span><span class="live-chip__value"></span>';
            pContainer.appendChild(sk);
        }
    }

    fetch('/api/portada/puentes')
        .then(r => r.json())
        .then(bridges => {
            if (!pContainer) return;
            pContainer.innerHTML = '';
            if (!bridges || !bridges.length) return;

            // Mostrar máx. 4 puentes con espera en vehículos
            const sorted = bridges
                .filter(b => b.vehiculos && b.vehiculos !== '0' && b.vehiculos !== 'N/A')
                .slice(0, 4);

            if (!sorted.length) {
                // Sin datos de espera: mostrar sólo nombres
                bridges.slice(0, 3).forEach(b => {
                    const chip = document.createElement('div');
                    chip.className = 'live-chip live-chip--bridge';
                    chip.title = 'Tiempo de espera no disponible';
                    chip.innerHTML = `
                        <span class="live-chip__icon">🚗</span>
                        <span class="live-chip__label">${bridgeName(b.nombre)}</span>
                        <span class="live-chip__value" style="font-size:.65rem;color:rgba(255,255,255,.4);">Sin datos</span>
                    `;
                    pContainer.appendChild(chip);
                });
                return;
            }

            sorted.forEach(b => {
                const mins  = fmtMin(b.vehiculos);
                const color = waitColor(b.vehiculos);
                const pedMins = fmtMin(b.peatones);
                const chip = document.createElement('div');
                chip.className = 'live-chip live-chip--bridge';
                chip.title = [
                    b.nombre,
                    mins   ? '🚗 Vehículos: '  + mins   : null,
                    pedMins? '🚶 Peatones: ' + pedMins : null,
                ].filter(Boolean).join(' · ');
                chip.innerHTML = `
                    <span class="live-chip__icon">🚗</span>
                    <span class="live-chip__label">${bridgeName(b.nombre)}</span>
                    <span class="live-chip__value live-chip__wait">
                        ${dot(color)}${mins || '—'}
                    </span>
                `;
                pContainer.appendChild(chip);
            });
        })
        .catch(() => {
            if (pContainer) pContainer.innerHTML = '';
        });
}());
</script>

@stack('scripts')
</body>
</html>
