<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Portal Muat Naik</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@6..144,1..1000&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('style.css') }}">    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <style>
        /* Same palette and card design as Dashboard Aduan ICT (primary #0d3c26). */
        :root {
            --emerald: #0d3c26;
            --emerald-2: #0d4f32;
            --wasabi: #64748b;
            --khaki: #F8D794;
            --gold: #d99a1c;
            --noir: #0f172a;
            --line: #f1f5f9;
        }

        body { background: #f8fafc; }

        .sr-only {
            position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
            overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0;
        }

        .dash-wrap { display: flex; flex-direction: column; gap: 1.25rem; }
        .dash-row { display: grid; gap: 1.25rem; }
        .dash-row-2 { grid-template-columns: 1fr 1fr; }
        .dash-row-1 { grid-template-columns: 1fr; }
        .dash-row > * { min-width: 0; }

        .dash-total-badge {
            background: #eaf3de; color: #27500a;
            font-size: 11px; padding: 6px 14px;
            border-radius: 99px; font-weight: 600;
        }

        /* Cards */
        .dash-card {
            background: #fff; border: 1px solid var(--line);
            border-radius: 14px; padding: 1.25rem 1.25rem 1.4rem;
            box-shadow: 0 1px 3px rgba(15,23,42,0.05);
        }
        .dash-card-title {
            font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;
            color: var(--wasabi); margin-bottom: 1rem;
            display: flex; justify-content: space-between; align-items: center; gap: 8px;
        }
        .dash-card-title span {
            font-size: 18px; font-weight: 600; color: var(--noir); text-transform: none; letter-spacing: 0;
        }
        .chart-box { position: relative; width: 100%; }

        /* Year filter (Permohonan Mengikut Bulan) */
        .year-filter { display: flex; gap: 8px; margin-bottom: 1rem; }
        .year-filter select {
            flex: 0 1 140px; min-width: 0; font: inherit; font-size: 13px; color: var(--noir);
            padding: 8px 10px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer;
        }
        .year-filter select:focus-visible { outline: 2px solid var(--emerald); outline-offset: 1px; }

        /* Category legend: one entry per bar, same colour as the bar */
        .cat-legend {
            list-style: none; margin: 14px 0 0; padding: 0;
            display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 8px 16px;
        }
        .cat-legend li { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--noir); min-width: 0; }
        .cat-legend i { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .cat-legend span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .cat-legend b { margin-left: auto; font-weight: 600; font-variant-numeric: tabular-nums; color: var(--wasabi); }

        /* Donut legends */
        .db-chart-legend { display: flex; flex-direction: column; gap: 10px; flex: 1; min-width: 160px; }
        .db-chart-legend-item {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            font-size: 13px; color: var(--noir);
        }
        .db-chart-legend-name { display: inline-flex; align-items: center; gap: 8px; min-width: 0; }
        .db-chart-legend-name span:last-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .db-chart-legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .db-chart-legend-count { font-variant-numeric: tabular-nums; color: var(--wasabi); white-space: nowrap; }
        .db-chart-legend-count strong { color: var(--noir); font-weight: 600; margin-right: 6px; }

        .donut-row { display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; }
        .donut-box { position: relative; width: 190px; height: 190px; flex-shrink: 0; margin: 0 auto; }
        .donut-center {
            position: absolute; inset: 0; display: flex; flex-direction: column;
            align-items: center; justify-content: center; pointer-events: none;
        }
        .donut-center strong { font-size: 30px; font-weight: 700; color: var(--noir); line-height: 1; font-variant-numeric: tabular-nums; }
        .donut-center span { font-size: 12px; color: var(--wasabi); margin-top: 4px; }

        @media (max-width: 900px) {
            .dash-row-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<x-header />
<x-navbar :breadcrumbs="[['label' => 'Portal Muat Naik', 'url' => '/admin/portal-upload'], ['label' => 'Dashboard']]" />

@php
    // Division names: blank names are shown as "Tidak dinyatakan" and merged into one bar.
    $bahagianRows = $byBahagian
        ->map(fn ($r) => ['label' => trim((string) $r->bahagian_nama) ?: 'Tidak dinyatakan', 'count' => (int) $r->count])
        ->groupBy('label')
        ->map(fn ($g, $label) => ['label' => $label, 'count' => $g->sum('count')])
        ->sortByDesc('count')
        ->values();
@endphp

<div class="dashboard-body">

    <div class="db-greeting" style="margin-bottom:1.5rem;">
        <div>
            <h2 class="db-greeting-title">Dashboard Portal Muat Naik 📊</h2>
            <p class="db-greeting-sub">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <span class="dash-total-badge">{{ $total }} jumlah permohonan</span>
    </div>

    <div class="dash-wrap">

        {{-- Row 1: monthly (with year filter) + jenis pengemaskinian --}}
        <div class="dash-row dash-row-2">

            <div class="dash-card">
                <div class="dash-card-title">
                    Permohonan Mengikut Bulan
                    <span>{{ $months->sum('count') }}</span>
                </div>

                <form method="GET" action="{{ url()->current() }}" class="year-filter">
                    <label class="sr-only" for="tahun">Tahun</label>
                    <select name="tahun" id="tahun" onchange="this.form.submit()">
                        @foreach($yearOptions as $y)
                            <option value="{{ $y }}" {{ $selectedYear === $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                    <noscript><button type="submit">Papar</button></noscript>
                </form>

                <div class="chart-box" style="height:250px;">
                    <canvas id="monthChart" aria-label="Carta permohonan mengikut bulan {{ $selectedYear }}" role="img"></canvas>
                </div>
            </div>

            <div class="dash-card">
                <div class="dash-card-title">
                    Jenis Pengemaskinian
                    <span>{{ array_sum($pengemaskinian) }}</span>
                </div>
                <div class="chart-box" style="height:250px;">
                    <canvas id="pengemaskinianChart" aria-label="Carta jenis pengemaskinian" role="img"></canvas>
                </div>
                <ul class="cat-legend" id="pengemaskinianLegend"></ul>
            </div>

        </div>

        {{-- Row 2: by bahagian (height grows with the number of divisions; names wrap onto two lines) --}}
        <div class="dash-row dash-row-1">
            <div class="dash-card">
                <div class="dash-card-title">
                    Permohonan Mengikut Bahagian
                    <span>{{ $bahagianRows->sum('count') }}</span>
                </div>
                <div class="chart-box" style="height: {{ max(180, $bahagianRows->count() * 52 + 24) }}px;">
                    <canvas id="bahagianChart" aria-label="Carta permohonan mengikut bahagian" role="img"></canvas>
                </div>
            </div>
        </div>

        {{-- Row 3: status + jenis kandungan --}}
        <div class="dash-row dash-row-2">

            <div class="dash-card">
                <div class="dash-card-title">Status Permohonan</div>
                <div class="donut-row">
                    <div class="donut-box">
                        <canvas id="statusChart" aria-label="Carta status permohonan" role="img"></canvas>
                        <div class="donut-center"><strong>{{ array_sum($status) }}</strong><span>permohonan</span></div>
                    </div>
                    <div id="statusLegend" class="db-chart-legend"></div>
                </div>
            </div>

            <div class="dash-card">
                <div class="dash-card-title">Jenis Kandungan</div>
                <div class="donut-row">
                    <div class="donut-box">
                        <canvas id="kandunganChart" aria-label="Carta jenis kandungan" role="img"></canvas>
                        <div class="donut-center"><strong>{{ array_sum($kandungan) }}</strong><span>permohonan</span></div>
                    </div>
                    <div id="kandunganLegend" class="db-chart-legend"></div>
                </div>
            </div>

        </div>

    </div>

</div>

<x-footer />

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const emerald = '#0d3c26';
const green   = '#1f7a4f';
const gold    = '#d99a1c';

/* Chart.js defaults: site font, quiet axis text, no animation if the visitor asks for none */
Chart.defaults.font.family = "'Google Sans Flex', sans-serif";
Chart.defaults.color = '#64748b';
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    Chart.defaults.animation = false;
} else {
    Chart.defaults.animation.duration = 900;
}

/* Fixed colour per item so it never changes between loads */
const pengemaskinianColors = {
    'Maklumat Baru': '#0d3c26', // deep green
    'Pembetulan':    '#d99a1c', // gold
    'Lain-lain':     '#64748b', // slate
};
const statusColorMap = {
    'Pending':       '#d99a1c', // gold
    'Dalam Semakan': '#3b82a6', // blue
    'Diluluskan':    '#0d7a4e', // green
};
const kandunganColorMap = {
    'Pengumuman':     '#0d3c26', // deep green
    'Foto':           '#d99a1c', // gold
    'Event':          '#2563eb', // blue
    'Banner/Poster':  '#7c3aed', // violet
    'Jawatan Kosong': '#db2777', // pink
    'Lain-lain':      '#64748b', // slate
};
const fallbackPalette = [emerald, green, gold, '#7fb59a', '#e3b04b', '#64748b'];
const colorsFor = (labels, map) => labels.map((l, i) => map[l] || fallbackPalette[i % fallbackPalette.length]);

/* Split a long name into lines of at most `max` characters, breaking between words */
function wrapLabel(text, max) {
    const lines = [];
    let line = '';
    String(text).split(' ').forEach(word => {
        if (line && (line + ' ' + word).length > max) {
            lines.push(line);
            line = word;
        } else {
            line = line ? line + ' ' + word : word;
        }
    });
    if (line) lines.push(line);
    return lines;
}

const tooltipStyle = {
    backgroundColor: '#ffffff', titleColor: '#0f172a', bodyColor: '#475569',
    borderColor: '#e2e8f0', borderWidth: 1, padding: 10, cornerRadius: 8, displayColors: false,
    callbacks: {
        label: c => {
            const v = typeof c.parsed === 'number' ? c.parsed : (c.chart.options.indexAxis === 'y' ? c.parsed.x : c.parsed.y);
            return ' ' + v + ' permohonan';
        }
    }
};
const barDefaults = { borderRadius: 8, borderSkipped: false };
const gridColor = '#eef2f0';

/* Donut: the total is in the HTML (centre), the legend shows count and percent */
function makePie(canvasId, legendId, labels, counts, colors) {
    new Chart(document.getElementById(canvasId), {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                label: 'Jumlah',
                data: counts,
                backgroundColor: colors,
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 6,
            }]
        },
        options: {
            cutout: '66%',
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: tooltipStyle }
        }
    });

    const total = counts.reduce((a, b) => a + b, 0) || 1;
    const legend = document.getElementById(legendId);
    legend.innerHTML = '';
    labels.forEach((label, i) => {
        const pct = Math.round(counts[i] / total * 100);
        const item = document.createElement('div');
        item.className = 'db-chart-legend-item';
        item.innerHTML =
            `<span class="db-chart-legend-name"><span class="db-chart-legend-dot" style="background:${colors[i]};"></span><span>${label}</span></span>` +
            `<span class="db-chart-legend-count"><strong>${counts[i]}</strong>${pct}%</span>`;
        legend.appendChild(item);
    });
}

function initCharts() {
    // ── monthly column chart (12 months of the selected year) ──
    new Chart(document.getElementById('monthChart'), {
        type: 'bar',
        data: {
            labels: @json($months->pluck('label')),
            datasets: [{
                label: 'Permohonan',
                data:  @json($months->pluck('count')),
                backgroundColor: green,
                hoverBackgroundColor: emerald,
                maxBarThickness: 28,
                ...barDefaults,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: tooltipStyle },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: gridColor }, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });

    // ── jenis pengemaskinian: same design as Kategori Masalah (Dashboard ICT) ──
    const pengLabels = @json(array_keys($pengemaskinian));
    const pengCounts = @json(array_values($pengemaskinian));
    const pengColors = colorsFor(pengLabels, pengemaskinianColors);

    new Chart(document.getElementById('pengemaskinianChart'), {
        type: 'bar',
        data: {
            labels: pengLabels,
            datasets: [{
                label: 'Bilangan',
                data: pengCounts,
                backgroundColor: pengColors,
                maxBarThickness: 44,
                ...barDefaults,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: tooltipStyle },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: gridColor }, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });

    const pengLegend = document.getElementById('pengemaskinianLegend');
    pengLegend.innerHTML = '';
    pengLabels.forEach((label, i) => {
        const li = document.createElement('li');
        li.innerHTML = `<i style="background:${pengColors[i]};"></i><span>${label}</span><b>${pengCounts[i]}</b>`;
        pengLegend.appendChild(li);
    });

    // ── bahagian bar chart (horizontal): long names wrap onto more lines instead of being cut off ──
    const narrow = window.innerWidth < 640;
    const lineLength = narrow ? 20 : 30;
    new Chart(document.getElementById('bahagianChart'), {
        type: 'bar',
        data: {
            labels: @json($bahagianRows->pluck('label')),
            datasets: [{
                label: 'Permohonan',
                data:  @json($bahagianRows->pluck('count')),
                backgroundColor: green,
                hoverBackgroundColor: emerald,
                barThickness: 18,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: false,
            layout: { padding: { right: 16 } },
            plugins: { legend: { display: false }, tooltip: tooltipStyle },
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: gridColor }, border: { display: false } },
                y: {
                    grid: { display: false }, border: { display: false },
                    ticks: {
                        color: '#334155', padding: 8,
                        callback: function (value) {
                            return wrapLabel(this.getLabelForValue(value), lineLength);
                        }
                    }
                }
            }
        }
    });

    // ── donuts ──
    const statusLabels = @json(array_keys($status));
    makePie('statusChart', 'statusLegend',
        statusLabels, @json(array_values($status)), colorsFor(statusLabels, statusColorMap));

    const kandunganLabels = @json(array_keys($kandungan));
    makePie('kandunganChart', 'kandunganLegend',
        kandunganLabels, @json(array_values($kandungan)), colorsFor(kandunganLabels, kandunganColorMap));
}

/* Draw after the page font has loaded, so axis labels are measured with the real font */
(document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve()).then(initCharts);
</script>

</body>
</html>
