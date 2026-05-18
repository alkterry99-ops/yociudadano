@extends('portal.layout')
@section('title', 'La Mensual – YoCiudadano')

@section('content')
<style>
.mensual-hero{background:linear-gradient(135deg,#0F172A 0%,#1E293B 100%);padding:56px 0 40px;text-align:center;}
.mensual-hero h1{font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;color:#fff;margin-bottom:10px;}
.mensual-hero p{color:rgba(255,255,255,.65);font-size:.95rem;max-width:520px;margin:0 auto;}
.mensual-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px;padding:40px 0;}
.mensual-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #E5E7EB;transition:transform .2s,box-shadow .2s;display:flex;flex-direction:column;}
.mensual-card:hover{transform:translateY(-4px);box-shadow:0 8px 24px rgba(0,0,0,.12);}
.mensual-card__cover{aspect-ratio:16/9;overflow:hidden;background:#F3F4F6;position:relative;}
.mensual-card__cover img{width:100%;height:100%;object-fit:cover;transition:transform .3s;}
.mensual-card:hover .mensual-card__cover img{transform:scale(1.04);}
.mensual-card__cover .no-cover{width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#1E293B,#334155);}
.mensual-card__body{padding:20px;flex:1;display:flex;flex-direction:column;}
.mensual-card__month{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#E85D04;margin-bottom:6px;}
.mensual-card__title{font-size:1.05rem;font-weight:700;color:#111;margin-bottom:8px;line-height:1.35;}
.mensual-card__desc{font-size:.83rem;color:#6B7280;line-height:1.55;flex:1;margin-bottom:14px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;}
.mensual-card__meta{display:flex;align-items:center;justify-content:space-between;gap:8px;}
.mensual-card__badges{display:flex;gap:5px;flex-wrap:wrap;}
.badge-sm{font-size:.65rem;padding:2px 6px;border-radius:4px;font-weight:600;}
.mensual-card__link{font-size:.8rem;font-weight:700;color:#E85D04;text-decoration:none;white-space:nowrap;}
.mensual-card__link:hover{text-decoration:underline;}
.section-wrap{max-width:1200px;margin:0 auto;padding:0 20px;}
.empty-state{text-align:center;padding:80px 20px;color:#9CA3AF;}
</style>

<div class="mensual-hero">
    <div class="section-wrap">
        <h1>La Mensual</h1>
        <p>Ediciones temáticas mensuales con análisis de datos, notas destacadas, multimedia y más.</p>
    </div>
</div>

<div class="section-wrap">
    @if($mensuales->isEmpty())
    <div class="empty-state">
        <iconify-icon icon="solar:calendar-mark-outline" style="font-size:3rem;margin-bottom:12px;display:block;"></iconify-icon>
        <p>Aún no hay ediciones publicadas.</p>
    </div>
    @else
    <div class="mensual-grid">
        @foreach($mensuales as $m)
        <a href="{{ route('portal.mensual.show', $m->slug) }}" style="text-decoration:none;">
        <article class="mensual-card">
            <div class="mensual-card__cover">
                @if($m->cover_image_url)
                    <img src="{{ $m->cover_image_url }}" alt="{{ $m->title }}" loading="lazy">
                @else
                    <div class="no-cover">
                        <iconify-icon icon="solar:calendar-mark-outline" style="font-size:3rem;color:rgba(255,255,255,.3);"></iconify-icon>
                    </div>
                @endif
            </div>
            <div class="mensual-card__body">
                <div class="mensual-card__month">{{ $m->month->translatedFormat('F Y') }}</div>
                <h2 class="mensual-card__title">{{ $m->title }}</h2>
                @if($m->description)
                <p class="mensual-card__desc">{{ $m->description }}</p>
                @endif
                <div class="mensual-card__meta">
                    <div class="mensual-card__badges">
                        @php
                            $chartsCnt = $m->charts()->count();
                            $notesCnt  = $m->notes()->count();
                            $mediaCnt  = $m->media()->count();
                            $dlCnt     = $m->downloads()->count();
                        @endphp
                        @if($chartsCnt) <span class="badge-sm" style="background:#EFF6FF;color:#2563EB;">{{ $chartsCnt }} gráf.</span> @endif
                        @if($notesCnt)  <span class="badge-sm" style="background:#F0FDF4;color:#16A34A;">{{ $notesCnt }} notas</span> @endif
                        @if($mediaCnt)  <span class="badge-sm" style="background:#FFF7ED;color:#C2410C;">{{ $mediaCnt }} media</span> @endif
                        @if($dlCnt)     <span class="badge-sm" style="background:#F5F3FF;color:#7C3AED;">{{ $dlCnt }} desc.</span> @endif
                        @if($m->podcast_file) <span class="badge-sm" style="background:#FDF4FF;color:#9333EA;">🎙 podcast</span> @endif
                    </div>
                    <span class="mensual-card__link">Ver edición →</span>
                </div>
            </div>
        </article>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
