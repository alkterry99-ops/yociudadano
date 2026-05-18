@extends('layout.layout')
@section('title', 'Google Analytics')

@php
    $title    = 'Google Analytics';
    $subTitle = 'Analítica';
@endphp

@push('styles')
<style>
    .ga-stat-card .delta-badge {
        font-size: .72rem;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }
    .delta-up   { background: #d1fae5; color: #065f46; }
    .delta-down { background: #fee2e2; color: #991b1b; }
    .delta-none { background: #f3f4f6; color: #6b7280; }
    .setup-step { display: flex; gap: 14px; margin-bottom: 18px; align-items: flex-start; }
    .setup-step .step-num {
        min-width: 30px; height: 30px;
        background: #E85D04; color: #fff;
        border-radius: 50%; display: flex;
        align-items: center; justify-content: center;
        font-weight: 700; font-size: .85rem; flex-shrink: 0;
    }
    .chart-wrap { position: relative; min-height: 240px; }
</style>
@endpush

@section('content')

{{-- ── NOT CONFIGURED: Setup Guide ── --}}
@if (!$configured)
<div class="row justify-content-center">
    <div class="col-12 col-xl-9">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg mb-6">
            <div class="card-header py-4 px-6 border-bottom d-flex align-items-center gap-3">
                <div class="w-[44px] h-[44px] rounded-full flex items-center justify-center flex-shrink-0"
                     style="background:#E85D04;">
                    <iconify-icon icon="solar:chart-square-bold" class="text-white text-xl"></iconify-icon>
                </div>
                <div>
                    <h5 class="mb-0 dark:text-white font-semibold">Conectar Google Analytics 4</h5>
                    <p class="text-sm text-neutral-500 dark:text-neutral-300 mb-0">
                        Sigue estos pasos para activar el dashboard de analítica.
                    </p>
                </div>
            </div>
            <div class="card-body p-6">

                <div class="setup-step">
                    <div class="step-num">1</div>
                    <div>
                        <p class="font-semibold mb-1 dark:text-white">Crear proyecto y habilitar la API</p>
                        <p class="text-sm text-neutral-500 dark:text-neutral-300 mb-0">
                            Ve a <a href="https://console.cloud.google.com" target="_blank"
                                class="text-primary-600 underline">console.cloud.google.com</a>,
                            crea un proyecto (o selecciona uno existente) y habilita
                            <strong>Google Analytics Data API</strong> desde
                            <em>APIs y Servicios → Biblioteca</em>.
                        </p>
                    </div>
                </div>

                <div class="setup-step">
                    <div class="step-num">2</div>
                    <div>
                        <p class="font-semibold mb-1 dark:text-white">Crear cuenta de servicio y descargar JSON</p>
                        <p class="text-sm text-neutral-500 dark:text-neutral-300 mb-0">
                            En <em>APIs y Servicios → Credenciales</em>, crea una
                            <strong>Cuenta de Servicio</strong>. Descarga la clave en formato
                            <strong>JSON</strong> y guárdala en:
                        </p>
                        <code class="d-block mt-2 p-2 rounded"
                              style="background:#1e1e2e;color:#cdd6f4;font-size:.83rem;">
                            storage/app/google-analytics.json
                        </code>
                    </div>
                </div>

                <div class="setup-step">
                    <div class="step-num">3</div>
                    <div>
                        <p class="font-semibold mb-1 dark:text-white">Agregar la cuenta de servicio a GA4</p>
                        <p class="text-sm text-neutral-500 dark:text-neutral-300 mb-0">
                            En Google Analytics → <em>Administrador → Acceso a la propiedad</em>,
                            añade el correo de la cuenta de servicio
                            (<code>...@....iam.gserviceaccount.com</code>) con el rol
                            <strong>Lector</strong>.
                        </p>
                    </div>
                </div>

                <div class="setup-step">
                    <div class="step-num">4</div>
                    <div>
                        <p class="font-semibold mb-1 dark:text-white">Obtener el Property ID</p>
                        <p class="text-sm text-neutral-500 dark:text-neutral-300 mb-0">
                            En GA4 → <em>Administrador → Configuración de la propiedad</em>,
                            copia el <strong>ID de la propiedad</strong> (número de 9 dígitos).
                        </p>
                    </div>
                </div>

                <div class="setup-step">
                    <div class="step-num">5</div>
                    <div>
                        <p class="font-semibold mb-1 dark:text-white">Configurar el archivo <code>.env</code></p>
                        <p class="text-sm text-neutral-500 dark:text-neutral-300 mb-2">
                            Agrega las siguientes variables al archivo <code>.env</code>
                            en la raíz del proyecto:
                        </p>
                        <code class="d-block p-2 rounded"
                              style="background:#1e1e2e;color:#cdd6f4;font-size:.83rem;line-height:1.8;">
                            GA_PROPERTY_ID=123456789<br>
                            GA_CREDENTIALS_PATH=  <span style="color:#6c7086;"># dejar vacío para usar el path por defecto</span>
                        </code>
                        <p class="text-sm text-neutral-500 dark:text-neutral-300 mt-2 mb-0">
                            Luego ejecuta <code>php artisan config:clear</code> y recarga esta página.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ── ERROR ── --}}
@elseif ($error)
<div class="alert alert-danger d-flex align-items-start gap-3 mb-6 rounded-lg" role="alert">
    <iconify-icon icon="solar:danger-triangle-bold" class="text-2xl flex-shrink-0 mt-1"></iconify-icon>
    <div>
        <p class="font-semibold mb-1">Error al conectar con Google Analytics</p>
        <p class="mb-2 text-sm">{{ $error }}</p>
        <p class="mb-0 text-sm">
            Verifica que el archivo de credenciales sea válido, que la cuenta de servicio
            tenga acceso a la propiedad en GA4, y que el Property ID sea correcto.
            Luego ejecuta <code>php artisan config:clear</code>.
        </p>
    </div>
</div>

{{-- ── DASHBOARD ── --}}
@else

{{-- Stat cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">

    {{-- Sessions --}}
    <div class="card ga-stat-card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full bg-gradient-to-r from-orange-500/10 to-white">
        <div class="card-body p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-medium text-neutral-500 dark:text-white mb-1 text-sm">Sesiones</p>
                    <h4 class="mb-0 dark:text-white font-bold">{{ number_format($summary['sessions']['value']) }}</h4>
                </div>
                <div class="w-[52px] h-[52px] rounded-full flex justify-center items-center flex-shrink-0"
                     style="background:#E85D04;">
                    <iconify-icon icon="solar:chart-2-bold" class="text-white text-2xl"></iconify-icon>
                </div>
            </div>
            <p class="text-sm mt-3 mb-0">
                @if ($summary['sessions']['delta'] !== null)
                    @php $d = $summary['sessions']['delta']; @endphp
                    <span class="delta-badge {{ $d >= 0 ? 'delta-up' : 'delta-down' }}">
                        <iconify-icon icon="{{ $d >= 0 ? 'bxs:up-arrow' : 'bxs:down-arrow' }}" class="text-xs"></iconify-icon>
                        {{ abs($d) }}%
                    </span>
                @else
                    <span class="delta-badge delta-none">—</span>
                @endif
                <span class="text-neutral-500 dark:text-neutral-300 ms-1">vs mes anterior</span>
            </p>
        </div>
    </div>

    {{-- Users --}}
    <div class="card ga-stat-card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full bg-gradient-to-r from-blue-600/10 to-white">
        <div class="card-body p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-medium text-neutral-500 dark:text-white mb-1 text-sm">Usuarios activos</p>
                    <h4 class="mb-0 dark:text-white font-bold">{{ number_format($summary['users']['value']) }}</h4>
                </div>
                <div class="w-[52px] h-[52px] bg-blue-600 rounded-full flex justify-center items-center flex-shrink-0">
                    <iconify-icon icon="solar:users-group-rounded-bold" class="text-white text-2xl"></iconify-icon>
                </div>
            </div>
            <p class="text-sm mt-3 mb-0">
                @if ($summary['users']['delta'] !== null)
                    @php $d = $summary['users']['delta']; @endphp
                    <span class="delta-badge {{ $d >= 0 ? 'delta-up' : 'delta-down' }}">
                        <iconify-icon icon="{{ $d >= 0 ? 'bxs:up-arrow' : 'bxs:down-arrow' }}" class="text-xs"></iconify-icon>
                        {{ abs($d) }}%
                    </span>
                @else
                    <span class="delta-badge delta-none">—</span>
                @endif
                <span class="text-neutral-500 dark:text-neutral-300 ms-1">vs mes anterior</span>
            </p>
        </div>
    </div>

    {{-- Pageviews --}}
    <div class="card ga-stat-card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full bg-gradient-to-r from-purple-600/10 to-white">
        <div class="card-body p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-medium text-neutral-500 dark:text-white mb-1 text-sm">Páginas vistas</p>
                    <h4 class="mb-0 dark:text-white font-bold">{{ number_format($summary['pageviews']['value']) }}</h4>
                </div>
                <div class="w-[52px] h-[52px] bg-purple-600 rounded-full flex justify-center items-center flex-shrink-0">
                    <iconify-icon icon="solar:eye-bold" class="text-white text-2xl"></iconify-icon>
                </div>
            </div>
            <p class="text-sm mt-3 mb-0">
                @if ($summary['pageviews']['delta'] !== null)
                    @php $d = $summary['pageviews']['delta']; @endphp
                    <span class="delta-badge {{ $d >= 0 ? 'delta-up' : 'delta-down' }}">
                        <iconify-icon icon="{{ $d >= 0 ? 'bxs:up-arrow' : 'bxs:down-arrow' }}" class="text-xs"></iconify-icon>
                        {{ abs($d) }}%
                    </span>
                @else
                    <span class="delta-badge delta-none">—</span>
                @endif
                <span class="text-neutral-500 dark:text-neutral-300 ms-1">vs mes anterior</span>
            </p>
        </div>
    </div>

    {{-- Avg Session Duration --}}
    <div class="card ga-stat-card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full bg-gradient-to-r from-success-600/10 to-white">
        <div class="card-body p-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="font-medium text-neutral-500 dark:text-white mb-1 text-sm">Duración media</p>
                    @php
                        $sec = $summary['avg_session']['value'];
                        $durStr = ($sec >= 60)
                            ? floor($sec/60) . 'm ' . ($sec % 60) . 's'
                            : $sec . 's';
                    @endphp
                    <h4 class="mb-0 dark:text-white font-bold">{{ $durStr }}</h4>
                </div>
                <div class="w-[52px] h-[52px] bg-success-600 rounded-full flex justify-center items-center flex-shrink-0">
                    <iconify-icon icon="solar:clock-circle-bold" class="text-white text-2xl"></iconify-icon>
                </div>
            </div>
            <p class="text-sm mt-3 mb-0">
                @if ($summary['avg_session']['delta'] !== null)
                    @php $d = $summary['avg_session']['delta']; @endphp
                    <span class="delta-badge {{ $d >= 0 ? 'delta-up' : 'delta-down' }}">
                        <iconify-icon icon="{{ $d >= 0 ? 'bxs:up-arrow' : 'bxs:down-arrow' }}" class="text-xs"></iconify-icon>
                        {{ abs($d) }}%
                    </span>
                @else
                    <span class="delta-badge delta-none">—</span>
                @endif
                <span class="text-neutral-500 dark:text-neutral-300 ms-1">vs mes anterior</span>
            </p>
        </div>
    </div>

</div>

{{-- Charts row --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

    {{-- Line chart: Users & Sessions per day (2/3) --}}
    <div class="xl:col-span-2">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full">
            <div class="card-header py-3 px-5 border-bottom">
                <h6 class="font-semibold mb-0 dark:text-white">Usuarios y sesiones por día (últimos 30 días)</h6>
            </div>
            <div class="card-body p-4">
                <div class="chart-wrap">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Doughnut chart: Traffic channels (1/3) --}}
    <div class="xl:col-span-1">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full">
            <div class="card-header py-3 px-5 border-bottom">
                <h6 class="font-semibold mb-0 dark:text-white">Canales de tráfico</h6>
            </div>
            <div class="card-body p-4">
                <div class="chart-wrap" style="min-height:200px;">
                    <canvas id="doughnutChart"></canvas>
                </div>
                <ul class="list-unstyled mt-3 mb-0" id="channelLegend"></ul>
            </div>
        </div>
    </div>

</div>

{{-- Top pages + Countries row --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

    {{-- Top Pages table (2/3) --}}
    <div class="xl:col-span-2 min-w-0">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full overflow-hidden">
            <div class="card-header flex items-center justify-between py-3 px-5 border-bottom">
                <h6 class="font-semibold mb-0 dark:text-white">Páginas más visitadas</h6>
                <span class="text-xs text-neutral-400">últimos 30 días</span>
            </div>
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-sm align-middle mb-0 w-full" style="font-size:.82rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Página</th>
                            <th class="text-end">Vistas</th>
                            <th class="text-end pe-4">Usuarios</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($topPages as $i => $page)
                        <tr>
                            <td class="ps-4 text-neutral-400">{{ $i + 1 }}</td>
                            <td style="max-width:300px;">
                                <p class="mb-0 font-medium truncate dark:text-white"
                                   title="{{ $page['title'] }}">
                                    {{ $page['title'] ?: $page['path'] }}
                                </p>
                                <span class="text-neutral-400 text-xs">{{ $page['path'] }}</span>
                            </td>
                            <td class="text-end font-semibold dark:text-white">
                                {{ number_format($page['views']) }}
                            </td>
                            <td class="text-end pe-4 text-neutral-500 dark:text-neutral-300">
                                {{ number_format($page['users']) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top Countries (1/3) --}}
    <div class="xl:col-span-1">
        <div class="card shadow-none border border-gray-200 dark:border-neutral-600 dark:bg-neutral-700 rounded-lg h-full">
            <div class="card-header py-3 px-5 border-bottom">
                <h6 class="font-semibold mb-0 dark:text-white">Países principales</h6>
            </div>
            <div class="card-body p-4">
                @php
                    $totalCountryUsers = collect($countries)->sum('users');
                @endphp
                @foreach ($countries as $c)
                @php
                    $pct = $totalCountryUsers > 0 ? round(($c['users'] / $totalCountryUsers) * 100) : 0;
                @endphp
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium dark:text-white">{{ $c['country'] }}</span>
                        <span class="text-xs text-neutral-500 dark:text-neutral-300">
                            {{ number_format($c['users']) }} ({{ $pct }}%)
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-neutral-600 rounded-full" style="height:6px;">
                        <div class="rounded-full" style="height:6px;width:{{ $pct }}%;background:#E85D04;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
@if ($summary && $usersPerDay && $channels)

// ── Detect dark mode ──────────────────────────────────────────────
const isDark = document.documentElement.classList.contains('dark');
const gridColor  = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)';
const tickColor  = isDark ? '#9ca3af' : '#6b7280';
const legendColor = isDark ? '#e5e7eb' : '#374151';

// ── Line Chart ────────────────────────────────────────────────────
const lineData = @json($usersPerDay);
const lineLabels  = lineData.map(r => r.date);
const lineUsers   = lineData.map(r => r.users);
const lineSessions = lineData.map(r => r.sessions);

new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: lineLabels,
        datasets: [
            {
                label: 'Usuarios',
                data: lineUsers,
                borderColor: '#E85D04',
                backgroundColor: 'rgba(232,93,4,0.10)',
                borderWidth: 2,
                pointRadius: 2,
                tension: 0.4,
                fill: true,
            },
            {
                label: 'Sesiones',
                data: lineSessions,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.08)',
                borderWidth: 2,
                pointRadius: 2,
                tension: 0.4,
                fill: true,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { labels: { color: legendColor, font: { size: 12 } } },
            tooltip: { mode: 'index', intersect: false },
        },
        scales: {
            x: {
                ticks: {
                    color: tickColor,
                    maxTicksLimit: 10,
                    font: { size: 11 },
                },
                grid: { color: gridColor },
            },
            y: {
                ticks: { color: tickColor, font: { size: 11 } },
                grid: { color: gridColor },
                beginAtZero: true,
            }
        }
    }
});

// ── Doughnut Chart ────────────────────────────────────────────────
const channelData = @json($channels);
const palette = ['#E85D04','#3b82f6','#8b5cf6','#10b981','#f59e0b','#ef4444','#06b6d4','#84cc16'];

new Chart(document.getElementById('doughnutChart'), {
    type: 'doughnut',
    data: {
        labels: channelData.map(c => c.channel),
        datasets: [{
            data: channelData.map(c => c.sessions),
            backgroundColor: palette.slice(0, channelData.length),
            borderWidth: 2,
            borderColor: isDark ? '#404040' : '#ffffff',
        }]
    },
    options: {
        responsive: true,
        cutout: '68%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label}: ${ctx.formattedValue} sesiones`
                }
            }
        }
    }
});

// custom legend
const total = channelData.reduce((s, c) => s + c.sessions, 0);
const legend = document.getElementById('channelLegend');
channelData.forEach((c, i) => {
    const pct = total > 0 ? Math.round((c.sessions / total) * 100) : 0;
    const li  = document.createElement('li');
    li.className = 'flex items-center justify-between mb-2 text-sm';
    li.innerHTML = `
        <span class="flex items-center gap-2">
            <span style="width:10px;height:10px;border-radius:50%;background:${palette[i] ?? '#ccc'};display:inline-block;flex-shrink:0;"></span>
            <span class="${isDark ? 'text-neutral-300' : 'text-neutral-600'}">${c.channel}</span>
        </span>
        <span class="font-semibold ${isDark ? 'text-white' : 'text-neutral-700'}">${pct}%</span>
    `;
    legend.appendChild(li);
});

@endif
</script>
@endpush
