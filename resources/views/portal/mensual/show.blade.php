@extends('portal.layout')
@section('title', $mensual->title . ' – La Mensual – YoCiudadano')

@section('content')
<style>
/* ── Layout ─────────────────────────────────────────────────────── */
.wrap{max-width:900px;margin:0 auto;padding:0 20px;}
.wrap-wide{max-width:1100px;margin:0 auto;padding:0 20px;}

/* ── Hero ────────────────────────────────────────────────────────── */
.mensual-cover{position:relative;height:320px;overflow:hidden;background:#0F172A;}
.mensual-cover img{width:100%;height:100%;object-fit:cover;opacity:.5;}
.mensual-cover .overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.85) 0%,transparent 60%);}
.mensual-cover .hero-content{position:absolute;bottom:0;left:0;right:0;padding:28px 24px;}
.mensual-cover .wrap-wide{max-width:1100px;margin:0 auto;}
.mensual-label{font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#E85D04;margin-bottom:6px;}
.mensual-title{font-size:clamp(1.5rem,4vw,2.4rem);font-weight:800;color:#fff;line-height:1.2;margin:0;}

/* ── Intro ───────────────────────────────────────────────────────── */
.mensual-intro{background:#fff;border-bottom:1px solid #E5E7EB;padding:24px 0;}
.mensual-intro p{font-size:.95rem;color:#374151;line-height:1.7;margin:0;}

/* ── Section blocks ──────────────────────────────────────────────── */
.block-section{padding:40px 0;border-bottom:1px solid #E5E7EB;}
.block-section:last-child{border-bottom:none;}
.block-label{display:flex;align-items:center;gap:10px;font-size:.72rem;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#E85D04;margin-bottom:20px;}
.block-label::after{content:'';flex:1;height:1px;background:#E5E7EB;}

/* ── Charts ──────────────────────────────────────────────────────── */
.charts-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(380px,1fr));gap:24px;}
.chart-card{background:#fff;border:1px solid #E5E7EB;border-radius:12px;padding:20px;}
.chart-card h3{font-size:.9rem;font-weight:700;color:#111;margin-bottom:14px;}
.chart-card canvas{width:100%!important;height:260px!important;}

/* ── Notes ───────────────────────────────────────────────────────── */
.notes-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;}
.note-card{background:#fff;border:1px solid #E5E7EB;border-radius:10px;overflow:hidden;transition:box-shadow .2s;}
.note-card:hover{box-shadow:0 4px 16px rgba(0,0,0,.1);}
.note-card img{width:100%;aspect-ratio:16/9;object-fit:cover;}
.note-card .no-img{width:100%;aspect-ratio:16/9;background:#F3F4F6;display:flex;align-items:center;justify-content:center;}
.note-card__body{padding:14px;}
.note-card__cat{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:5px;}
.note-card__title{font-size:.88rem;font-weight:700;color:#111;line-height:1.35;margin-bottom:6px;}
.note-card__excerpt{font-size:.78rem;color:#6B7280;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}

/* ── Photo slider ────────────────────────────────────────────────── */
.slider-wrap{position:relative;overflow:hidden;border-radius:12px;background:#000;}
.slider-track{display:flex;transition:transform .4s ease;}
.slider-slide{flex:0 0 100%;aspect-ratio:16/9;position:relative;}
.slider-slide img{width:100%;height:100%;object-fit:cover;}
.slider-caption{position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top,rgba(0,0,0,.7),transparent);color:#fff;font-size:.78rem;padding:12px 14px 10px;}
.slider-btn{position:absolute;top:50%;transform:translateY(-50%);background:rgba(0,0,0,.5);border:none;color:#fff;width:36px;height:36px;border-radius:50%;cursor:pointer;font-size:1rem;z-index:2;display:flex;align-items:center;justify-content:center;transition:background .2s;}
.slider-btn:hover{background:rgba(0,0,0,.8);}
.slider-prev{left:10px;}
.slider-next{right:10px;}
.slider-dots{display:flex;justify-content:center;gap:6px;margin-top:10px;}
.slider-dot{width:7px;height:7px;border-radius:50%;background:#D1D5DB;border:none;cursor:pointer;transition:background .2s;}
.slider-dot.active{background:#E85D04;}

/* ── Videos ──────────────────────────────────────────────────────── */
.videos-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px;}
.video-embed{border-radius:10px;overflow:hidden;aspect-ratio:16/9;}
.video-embed iframe{width:100%;height:100%;border:none;}
.video-title{font-size:.82rem;font-weight:600;color:#374151;margin-top:8px;}

/* ── Downloads ───────────────────────────────────────────────────── */
.downloads-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:12px;}
.download-item{background:#fff;border:1px solid #E5E7EB;border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:12px;text-decoration:none;transition:border-color .2s,box-shadow .2s;}
.download-item:hover{border-color:#E85D04;box-shadow:0 2px 8px rgba(232,93,4,.15);}
.download-icon{width:40px;height:40px;border-radius:8px;background:#F3F4F6;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;}
.download-label{font-size:.85rem;font-weight:600;color:#111;}

@if($mensual->podcast_url)
/* ── Podcast player ──────────────────────────────────────────────── */
.podcast-section{background:#0F172A;padding:0;}
.pod-player{display:grid;grid-template-columns:auto auto 1fr auto;align-items:center;gap:20px;padding:20px 24px;}
.pod-info{min-width:0;}
.pod-label{font-size:.6rem;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:#E85D04;margin-bottom:3px;}
.pod-title{font-size:.88rem;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:260px;}
/* play/pause button */
.pod-play{width:46px;height:46px;border-radius:50%;background:#E85D04;border:none;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background .15s,transform .1s;box-shadow:0 0 0 0 rgba(232,93,4,.4);}
.pod-play:hover{background:#d14d00;transform:scale(1.07);}
.pod-play.playing{box-shadow:0 0 0 6px rgba(232,93,4,.18);}
.pod-play svg{width:18px;height:18px;fill:#fff;}
/* center timeline */
.pod-timeline{display:flex;align-items:center;gap:10px;flex:1;min-width:0;}
.pod-time{font-size:.72rem;font-weight:600;color:#9CA3AF;font-variant-numeric:tabular-nums;white-space:nowrap;min-width:36px;}
.pod-time.dur{text-align:right;}
.pod-bar-wrap{flex:1;position:relative;height:20px;display:flex;align-items:center;cursor:pointer;}
.pod-bar-track{width:100%;height:4px;background:rgba(255,255,255,.12);border-radius:2px;position:relative;overflow:visible;}
.pod-bar-fill{height:100%;background:#E85D04;border-radius:2px;width:0%;transition:width .1s linear;position:relative;}
.pod-bar-fill::after{content:'';position:absolute;right:-6px;top:50%;transform:translateY(-50%);width:12px;height:12px;border-radius:50%;background:#E85D04;box-shadow:0 0 0 2px rgba(232,93,4,.3);opacity:0;transition:opacity .15s;}
.pod-bar-wrap:hover .pod-bar-fill::after{opacity:1;}
/* volume */
.pod-vol{display:flex;align-items:center;gap:8px;flex-shrink:0;}
.pod-vol-btn{background:none;border:none;color:rgba(255,255,255,.5);cursor:pointer;padding:4px;display:flex;align-items:center;transition:color .15s;}
.pod-vol-btn:hover{color:#fff;}
.pod-vol-btn svg{width:18px;height:18px;fill:currentColor;}
.pod-vol-range{-webkit-appearance:none;appearance:none;width:80px;height:4px;border-radius:2px;background:rgba(255,255,255,.15);outline:none;cursor:pointer;}
.pod-vol-range::-webkit-slider-thumb{-webkit-appearance:none;width:12px;height:12px;border-radius:50%;background:#E85D04;cursor:pointer;}
.pod-vol-range::-moz-range-thumb{width:12px;height:12px;border-radius:50%;background:#E85D04;border:none;cursor:pointer;}
/* speed badge */
.pod-speed{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:4px;color:rgba(255,255,255,.6);font-size:.7rem;font-weight:700;padding:3px 7px;cursor:pointer;transition:background .15s,color .15s;white-space:nowrap;}
.pod-speed:hover{background:rgba(232,93,4,.2);color:#E85D04;border-color:#E85D04;}
@media(max-width:640px){
    .pod-player{grid-template-columns:auto 1fr;grid-template-rows:auto auto;row-gap:10px;column-gap:14px;}
    .pod-play{grid-row:1/3;grid-column:1;align-self:center;}
    .pod-info{grid-column:2;grid-row:1;}
    .pod-timeline{grid-column:2;grid-row:2;}
    .pod-vol{display:none;}
    .pod-title{max-width:none;}
}
@endif
</style>

{{-- ── Hero ────────────────────────────────────────────────────────────────── --}}
<div class="mensual-cover">
    @if($mensual->cover_image_url)
    <img src="{{ $mensual->cover_image_url }}" alt="{{ $mensual->title }}">
    @endif
    <div class="overlay"></div>
    <div class="hero-content">
        <div class="wrap-wide">
            <div class="mensual-label">La Mensual · {{ $mensual->month->translatedFormat('F Y') }}</div>
            <h1 class="mensual-title">{{ $mensual->title }}</h1>
        </div>
    </div>
</div>

{{-- ── Podcast player (inline, below hero, above intro) ────────────────────── --}}
@if($mensual->podcast_url)
<div class="podcast-section">
    <div class="wrap-wide">
        <div class="pod-player">

            {{-- Play / Pause --}}
            <button class="pod-play" id="podPlay" onclick="podToggle()" aria-label="Reproducir/Pausar">
                <svg id="podIconPlay" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                <svg id="podIconPause" viewBox="0 0 24 24" style="display:none"><path d="M6 19h4V5H6zm8-14v14h4V5z"/></svg>
            </button>

            {{-- Info --}}
            <div class="pod-info">
                <div class="pod-label">🎙 Podcast</div>
                <div class="pod-title">{{ $mensual->podcast_title ?: $mensual->title }}</div>
            </div>

            {{-- Timeline + time --}}
            <div class="pod-timeline">
                <span class="pod-time" id="podCur">0:00</span>
                <div class="pod-bar-wrap" id="podBarWrap">
                    <div class="pod-bar-track">
                        <div class="pod-bar-fill" id="podFill"></div>
                    </div>
                </div>
                <span class="pod-time dur" id="podDur">0:00</span>
            </div>

            {{-- Volume + speed --}}
            <div class="pod-vol">
                <button class="pod-vol-btn" id="podMuteBtn" onclick="podMute()" aria-label="Silenciar">
                    <svg id="podVolIcon" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                </button>
                <input type="range" class="pod-vol-range" id="podVol" min="0" max="1" step="0.05" value="1" oninput="podVolume(this.value)" aria-label="Volumen">
                <button class="pod-speed" id="podSpeed" onclick="podCycleSpeed()">1×</button>
            </div>

        </div>
    </div>
    <audio id="podcastAudio" src="{{ $mensual->podcast_url }}" preload="auto" autoplay></audio>
</div>
@endif

{{-- ── Intro ────────────────────────────────────────────────────────────────── --}}
@if($mensual->description)
<div class="mensual-intro">
    <div class="wrap"><p>{{ $mensual->description }}</p></div>
</div>
@endif

{{-- ── 1. Gráficas ──────────────────────────────────────────────────────────── --}}
@if($mensual->charts->count())
<section class="block-section">
    <div class="wrap-wide">
        <div class="block-label">📊 Análisis con datos</div>
        <div class="charts-grid">
            @foreach($mensual->charts as $chart)
            <div class="chart-card">
                <h3>{{ $chart->title }}</h3>
                <canvas id="chart-{{ $chart->id }}"></canvas>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── 2. Notas ──────────────────────────────────────────────────────────────── --}}
@if($mensual->notes->count())
<section class="block-section">
    <div class="wrap-wide">
        <div class="block-label">📰 Notas de la edición</div>
        <div class="notes-list">
            @foreach($mensual->notes as $note)
            <a href="{{ route('article', $note->slug) }}" style="text-decoration:none;">
            <article class="note-card">
                @if($note->image)
                    <img src="{{ str_starts_with($note->image,'http') ? $note->image : asset('storage/'.$note->image) }}" alt="{{ $note->title }}" loading="lazy">
                @else
                    <div class="no-img"><iconify-icon icon="solar:document-text-outline" style="font-size:2rem;color:#D1D5DB;"></iconify-icon></div>
                @endif
                <div class="note-card__body">
                    @if($note->category)
                    <div class="note-card__cat" style="color:{{ $note->category->color }};">{{ $note->category->name }}</div>
                    @endif
                    <div class="note-card__title">{{ $note->title }}</div>
                    @if($note->excerpt)
                    <div class="note-card__excerpt">{{ $note->excerpt }}</div>
                    @endif
                </div>
            </article>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── 3. Multimedia ────────────────────────────────────────────────────────── --}}
@if($mensual->photos->count() || $mensual->videos->count())
<section class="block-section">
    <div class="wrap-wide">
        <div class="block-label">🖼️ Multimedia</div>

        @if($mensual->photos->count())
        <div class="slider-wrap" id="photoSlider" style="margin-bottom:{{ $mensual->videos->count() ? '32px' : '0' }};">
            <div class="slider-track" id="sliderTrack">
                @foreach($mensual->photos as $photo)
                <div class="slider-slide">
                    <img src="{{ asset('storage/'.$photo->file) }}" alt="{{ $photo->caption }}" loading="lazy">
                    @if($photo->caption)
                    <div class="slider-caption">{{ $photo->caption }}</div>
                    @endif
                </div>
                @endforeach
            </div>
            @if($mensual->photos->count() > 1)
            <button class="slider-btn slider-prev" onclick="slideTo(-1)" aria-label="Anterior">‹</button>
            <button class="slider-btn slider-next" onclick="slideTo(1)" aria-label="Siguiente">›</button>
            @endif
        </div>
        @if($mensual->photos->count() > 1)
        <div class="slider-dots" id="sliderDots">
            @foreach($mensual->photos as $pi => $photo)
            <button class="slider-dot {{ $pi === 0 ? 'active' : '' }}" onclick="goToSlide({{ $pi }})"></button>
            @endforeach
        </div>
        @endif
        @endif

        @if($mensual->videos->count())
        <div class="videos-grid" style="{{ $mensual->photos->count() ? 'margin-top:32px;' : '' }}">
            @foreach($mensual->videos as $video)
            @php
                $embedUrl = '';
                $url = $video->url;
                if (preg_match('/youtube\.com\/watch\?v=([^&]+)/', $url, $m)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                } elseif (preg_match('/youtu\.be\/([^?]+)/', $url, $m)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
                } elseif (preg_match('/vimeo\.com\/(\d+)/', $url, $m)) {
                    $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
                } else {
                    $embedUrl = $url;
                }
            @endphp
            <div>
                <div class="video-embed">
                    <iframe src="{{ $embedUrl }}" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" loading="lazy"></iframe>
                </div>
                @if($video->title)
                <div class="video-title">{{ $video->title }}</div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

{{-- ── 4. Descargas ──────────────────────────────────────────────────────────── --}}
@if($mensual->downloads->count())
<section class="block-section">
    <div class="wrap-wide">
        <div class="block-label">📎 Descargas</div>
        <div class="downloads-list">
            @foreach($mensual->downloads as $dl)
            @php
                $href = $dl->file ? asset('storage/'.$dl->file) : ($dl->url ?? '#');
                $icons = ['pdf'=>'📄','doc'=>'📝','xls'=>'📊','img'=>'🖼','zip'=>'🗜','link'=>'🔗'];
                $iconChar = $icons[$dl->icon] ?? '📎';
            @endphp
            <a href="{{ $href }}" class="download-item" target="_blank" rel="noopener">
                <div class="download-icon">{{ $iconChar }}</div>
                <div class="download-label">{{ $dl->label }}</div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Share ────────────────────────────────────────────────────────────────── --}}
<section style="padding:32px 0;background:#F9FAFB;border-top:1px solid #E5E7EB;">
    <div class="wrap" style="text-align:center;">
        <p style="font-size:.82rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#9CA3AF;margin-bottom:14px;">Compartir esta edición</p>
        @php
            $shareUrl = urlencode(request()->url());
            $shareTitle = urlencode($mensual->title);
        @endphp
        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
               style="background:#1877F2;color:#fff;padding:8px 20px;border-radius:6px;font-size:.82rem;font-weight:700;text-decoration:none;">Facebook</a>
            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener"
               style="background:#000;color:#fff;padding:8px 20px;border-radius:6px;font-size:.82rem;font-weight:700;text-decoration:none;">X / Twitter</a>
            <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
               style="background:#25D366;color:#fff;padding:8px 20px;border-radius:6px;font-size:.82rem;font-weight:700;text-decoration:none;">WhatsApp</a>
        </div>
    </div>
</section>


{{-- ── Chart.js ─────────────────────────────────────────────────────────────── --}}
@if($mensual->charts->count())
@php
    $chartDataJson = $mensual->charts->map(function($c) {
        return [
            'id'       => $c->id,
            'type'     => $c->chart_type,
            'labels'   => $c->labels,
            'datasets' => $c->datasets,
        ];
    })->toJson();
@endphp
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
const chartData = {!! $chartDataJson !!};

chartData.forEach(({ id, type, labels, datasets }) => {
    const canvas = document.getElementById('chart-' + id);
    if (!canvas || !datasets?.length) return;
    const ds = datasets[0];
    new Chart(canvas, {
        type: type,
        data: {
            labels,
            datasets: [{
                label: ds.label || '',
                data: ds.values || [],
                backgroundColor: ds.color || '#E85D04',
                borderColor: ds.color || '#E85D04',
                borderWidth: 2,
                fill: false,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: type === 'pie' || type === 'doughnut' } },
        },
    });
});
</script>
@endif

{{-- ── Photo slider JS ──────────────────────────────────────────────────────── --}}
@if($mensual->photos->count() > 1)
<script>
let slideIndex = 0;
const totalSlides = {{ $mensual->photos->count() }};

function slideTo(dir) {
    slideIndex = (slideIndex + dir + totalSlides) % totalSlides;
    applySlide();
}
function goToSlide(n) { slideIndex = n; applySlide(); }
function applySlide() {
    document.getElementById('sliderTrack').style.transform = `translateX(-${slideIndex * 100}%)`;
    document.querySelectorAll('.slider-dot').forEach((d, i) => d.classList.toggle('active', i === slideIndex));
}

// touch support
let touchStartX = 0;
const slider = document.getElementById('photoSlider');
slider.addEventListener('touchstart', e => touchStartX = e.touches[0].clientX, { passive: true });
slider.addEventListener('touchend', e => {
    const diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) slideTo(diff > 0 ? 1 : -1);
});
</script>
@endif
{{-- ── Custom podcast player JS ─────────────────────────────────────────────── --}}
@if($mensual->podcast_url)
<script>
(function() {
    const audio   = document.getElementById('podcastAudio');
    const playBtn = document.getElementById('podPlay');
    const iconPlay  = document.getElementById('podIconPlay');
    const iconPause = document.getElementById('podIconPause');
    const fill    = document.getElementById('podFill');
    const barWrap = document.getElementById('podBarWrap');
    const curEl   = document.getElementById('podCur');
    const durEl   = document.getElementById('podDur');
    const volSlider = document.getElementById('podVol');
    const muteBtn   = document.getElementById('podMuteBtn');
    const volIcon   = document.getElementById('podVolIcon');
    const speedBtn  = document.getElementById('podSpeed');

    const speeds = [1, 1.25, 1.5, 1.75, 2];
    let speedIdx = 0;

    function fmt(s) {
        if (isNaN(s)) return '0:00';
        const m = Math.floor(s / 60);
        const sec = Math.floor(s % 60);
        return m + ':' + String(sec).padStart(2, '0');
    }

    // Sync button state if autoplay kicks in
    audio.addEventListener('play', () => {
        iconPlay.style.display = 'none';
        iconPause.style.display = '';
        playBtn.classList.add('playing');
    });
    audio.addEventListener('pause', () => {
        iconPlay.style.display = '';
        iconPause.style.display = 'none';
        playBtn.classList.remove('playing');
    });

    // Duration
    audio.addEventListener('loadedmetadata', () => {
        durEl.textContent = fmt(audio.duration);
    });

    // Progress
    audio.addEventListener('timeupdate', () => {
        const pct = audio.duration ? (audio.currentTime / audio.duration) * 100 : 0;
        fill.style.width = pct + '%';
        curEl.textContent = fmt(audio.currentTime);
    });

    // End of track
    audio.addEventListener('ended', () => {
        iconPlay.style.display = '';
        iconPause.style.display = 'none';
        playBtn.classList.remove('playing');
    });

    // Play / Pause (icons handled by play/pause events above)
    window.podToggle = function() {
        audio.paused ? audio.play() : audio.pause();
    };

    // Seek by clicking the bar
    function seek(e) {
        const rect = barWrap.getBoundingClientRect();
        const pct  = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
        audio.currentTime = pct * audio.duration;
    }
    let dragging = false;
    barWrap.addEventListener('mousedown', e => { dragging = true; seek(e); });
    document.addEventListener('mousemove', e => { if (dragging) seek(e); });
    document.addEventListener('mouseup', () => { dragging = false; });
    // Touch
    barWrap.addEventListener('touchstart', e => seek(e.touches[0]), { passive: true });
    barWrap.addEventListener('touchmove', e => seek(e.touches[0]), { passive: true });

    // Volume
    window.podVolume = function(v) {
        audio.volume = v;
        audio.muted  = (v == 0);
        updateVolIcon(v);
    };

    let mutedBefore = 1;
    window.podMute = function() {
        if (audio.muted || audio.volume === 0) {
            audio.muted  = false;
            audio.volume = mutedBefore || 0.8;
            if (volSlider) volSlider.value = audio.volume;
            updateVolIcon(audio.volume);
        } else {
            mutedBefore  = audio.volume;
            audio.muted  = true;
            if (volSlider) volSlider.value = 0;
            updateVolIcon(0);
        }
    };

    function updateVolIcon(v) {
        // Switch between muted / low / high SVG path
        const paths = {
            mute: 'M16.5 12A4.5 4.5 0 0 0 14 7.97v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51A8.796 8.796 0 0 0 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3 3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06A8.99 8.99 0 0 0 17.73 18l2 2L21 18.73 4.27 3zM12 4 9.91 6.09 12 8.18V4z',
            low:  'M18.5 12A4.5 4.5 0 0 0 16 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM5 9v6h4l5 5V4L9 9H5z',
            high: 'M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z',
        };
        const key = v == 0 ? 'mute' : v < 0.5 ? 'low' : 'high';
        if (volIcon) volIcon.querySelector('path').setAttribute('d', paths[key]);
    }

    // Speed cycle
    window.podCycleSpeed = function() {
        speedIdx = (speedIdx + 1) % speeds.length;
        audio.playbackRate = speeds[speedIdx];
        if (speedBtn) speedBtn.textContent = speeds[speedIdx] + '×';
    };
})();
</script>
@endif

@endsection
