<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Aduan ICT</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@6..144,1..1000&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('style.css') }}">    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <style>
        /* Forest green + gold palette (primary #0d3c26). Change --emerald to re-colour the page. */
        :root {
            --emerald: #0d3c26;
            --emerald-2: #0d4f32;
            --wasabi: #64748b;
            --khaki: #F8D794;
            --gold: #d99a1c;
            --earth: #B86830;
            --noir: #0f172a;
            --line: #f1f5f9;
        }

        body { background: #f8fafc; }

        .dash-wrap { display: flex; flex-direction: column; gap: 1.25rem; }
        .dash-row { display: grid; gap: 1.25rem; }
        .dash-row-2 { grid-template-columns: 1fr 1fr; }
        .dash-row-1 { grid-template-columns: 1fr; }
        .dash-row > * { min-width: 0; }

        /* Title band (the summary tiles overlap its lower edge) */
        .dash-hero {
            background: linear-gradient(180deg, var(--emerald) 0%, var(--emerald-2) 100%);
            color: #fff; border-radius: 16px;
            padding: 1.5rem 1.5rem 5.25rem;
            display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;
        }
        .dash-hero h2 { margin: 0; font-size: 1.75rem; font-weight: 700; letter-spacing: -0.01em; color: #fff; }
        .dash-hero p { margin: 4px 0 0; font-size: 14px; color: rgba(255,255,255,0.72); }
        .dash-hero-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .dash-btn {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,0.12); color: #fff;
            border: 1px solid rgba(255,255,255,0.22); border-radius: 99px;
            font: inherit; font-size: 12px; font-weight: 600; padding: 6px 14px; cursor: pointer;
        }
        .dash-btn:hover { background: rgba(255,255,255,0.2); }
        .dash-total-badge {
            background: var(--khaki); color: var(--emerald);
            font-size: 11px; padding: 6px 14px; border-radius: 99px;
            font-weight: 700; letter-spacing: 0.04em;
        }

        /* Summary tiles */
        .dash-kpis {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem;
            margin: -3.75rem 1.25rem 0; position: relative;
        }
        .dash-kpi {
            display: flex; flex-direction: column; gap: 10px; min-width: 0;
            text-decoration: none; color: inherit;
            background: #fff; border: 1px solid var(--line);
            border-radius: 14px; padding: 1.1rem 1.25rem;
            box-shadow: 0 1px 3px rgba(15,23,42,0.06), 0 8px 24px rgba(15,23,42,0.04);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }
        a.dash-kpi:hover {
            border-color: var(--emerald); transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(13,60,38,0.12);
        }
        .dash-kpi-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
        .dash-kpi-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--wasabi); }
        .dash-kpi-value { font-size: 36px; font-weight: 700; line-height: 1; color: var(--noir); font-variant-numeric: tabular-nums; }
        .dash-kpi-note { font-size: 12px; line-height: 1.4; color: var(--wasabi); }

        .dash-badge {
            display: inline-flex; align-items: center; white-space: nowrap;
            border: 1px solid; border-radius: 99px; padding: 2px 10px;
            font-size: 11px; font-weight: 600;
        }
        .dash-badge-warn { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .dash-badge-ok   { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .dash-badge-crit { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }

        /* Chart cards */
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
        .dash-card-note { font-size: 12px; color: var(--wasabi); margin: -0.4rem 0 0.9rem; }
        .chart-box { position: relative; width: 100%; }

        /* Legends */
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
        .group-legend { display: flex; flex-wrap: wrap; gap: 4px 16px; margin: 12px 0 0; padding: 0; list-style: none; font-size: 12px; color: var(--wasabi); }
        .group-legend li { display: inline-flex; align-items: center; gap: 6px; }
        .group-legend i { width: 10px; height: 10px; border-radius: 3px; display: inline-block; }

        .donut-row { display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; }
        .donut-box { position: relative; width: 190px; height: 190px; flex-shrink: 0; margin: 0 auto; }
        .donut-center {
            position: absolute; inset: 0; display: flex; flex-direction: column;
            align-items: center; justify-content: center; pointer-events: none;
        }
        .donut-center strong { font-size: 30px; font-weight: 700; color: var(--noir); line-height: 1; font-variant-numeric: tabular-nums; }
        .donut-center span { font-size: 12px; color: var(--wasabi); margin-top: 4px; }

        @media (max-width: 900px) {
            .dash-kpis { grid-template-columns: 1fr 1fr; margin-left: 0.75rem; margin-right: 0.75rem; }
            .dash-row-2 { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .dash-kpis { grid-template-columns: 1fr; }
            .dash-hero h2 { font-size: 1.4rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .dash-kpi { transition: none; }
            a.dash-kpi:hover { transform: none; }
        }

        /* Print report: only the dashboard itself */
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .dash-hero { background: #fff !important; color: #000; padding-bottom: 1rem; border: 1px solid #ccc; }
            .dash-hero h2, .dash-hero p { color: #000; }
            .dash-kpis { margin-top: 1rem; }
            .dash-card, .dash-kpi { box-shadow: none; break-inside: avoid; }
            .dash-row-2 { grid-template-columns: 1fr 1fr; }
            .dash-kpis { grid-template-columns: repeat(4, 1fr); }
        }
    </style>
</head>
<body>

<div class="no-print">
    <x-header />
    <x-navbar :breadcrumbs="[['label' => 'Aduan ICT', 'url' => '/admin/ict-aduan'], ['label' => 'Dashboard']]" />
</div>

<div class="dashboard-body" style="padding: 1.5rem;">
    <div class="dash-wrap">

        {{-- Title band --}}
        <div style="display:flex; flex-direction:column;">
            <div class="dash-hero">
                <div>
                    <h2>Dashboard Aduan ICT</h2>
                    <p>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="dash-hero-actions">
                    <button type="button" class="dash-btn no-print" onclick="window.print()">Cetak Laporan</button>
                    <span class="dash-total-badge">{{ $total }} JUMLAH ADUAN</span>
                </div>
            </div>

            {{-- Summary tiles: every tile opens the matching complaint list --}}
            <div class="dash-kpis">
                <a class="dash-kpi" href="/admin/ict-aduan">
                    <div class="dash-kpi-top"><div class="dash-kpi-label">Jumlah Aduan</div></div>
                    <div class="dash-kpi-value">{{ $total }}</div>
                    <div class="dash-kpi-note">Papar semua senarai aduan</div>
                </a>
                <a class="dash-kpi" href="/admin/ict-aduan?status={{ urlencode('Belum Selesai') }}">
                    <div class="dash-kpi-top">
                        <div class="dash-kpi-label">Belum Selesai</div>
                        <span class="dash-badge dash-badge-warn">Perlu tindakan</span>
                    </div>
                    <div class="dash-kpi-value">{{ $belumSelesai }}</div>
                    <div class="dash-kpi-note">Aduan baharu belum diambil tindakan</div>
                </a>
                <a class="dash-kpi" href="/admin/ict-aduan?status={{ urlencode('Selesai') }}">
                    <div class="dash-kpi-top">
                        <div class="dash-kpi-label">Selesai</div>
                        <span class="dash-badge dash-badge-ok">Selesai</span>
                    </div>
                    <div class="dash-kpi-value">{{ $selesai }}</div>
                    <div class="dash-kpi-note">Aduan yang telah diselesaikan</div>
                </a>
                <a class="dash-kpi" href="/admin/ict-aduan?lewat=1">
                    <div class="dash-kpi-top">
                        <div class="dash-kpi-label">Lewat &gt;7 Hari</div>
                        <span class="dash-badge dash-badge-crit">Kritikal</span>
                    </div>
                    <div class="dash-kpi-value">{{ $lewat7Hari }}</div>
                    <div class="dash-kpi-note">Belum selesai &gt; 7 hari (kecuali KIV)</div>
                </a>
            </div>
        </div>

        {{-- Row 1: monthly + kategori --}}
        <div class="dash-row dash-row-2">
            <div class="dash-card">
                <div class="dash-card-title">
                    Aduan Mengikut Bulan
                    <span>{{ $months->sum('count') }}</span>
                </div>
                <div class="dash-card-note">Jumlah 3 bulan terkini. Jumlah keseluruhan: {{ $total }}.</div>
                <div class="chart-box" style="height:240px;"><canvas id="monthChart" aria-label="Carta aduan mengikut bulan" role="img"></canvas></div>
            </div>

            <div class="dash-card">
                <div class="dash-card-title">
                    Kategori Masalah
                    <span>{{ array_sum($kategori) }}</span>
                </div>
                <div class="chart-box" style="height:240px;"><canvas id="kategoriChart" aria-label="Carta kategori masalah" role="img"></canvas></div>
                <ul class="group-legend" id="kategoriLegend"></ul>
            </div>
        </div>

        {{-- Row 2: by bahagian (height grows with the number of divisions) --}}
        <div class="dash-row dash-row-1">
            <div class="dash-card">
                <div class="dash-card-title">
                    Aduan Mengikut Bahagian
                    <span>{{ $byBahagian->sum('count') }}</span>
                </div>
                <div class="chart-box" style="height: {{ max(160, $byBahagian->count() * 40 + 24) }}px;">
                    <canvas id="bahagianChart" aria-label="Carta aduan mengikut bahagian" role="img"></canvas>
                </div>
            </div>
        </div>

        {{-- Row 3: status + wilayah --}}
        <div class="dash-row dash-row-2">
            <div class="dash-card">
                <div class="dash-card-title">Status Aduan</div>
                <div class="donut-row">
                    <div class="donut-box">
                        <canvas id="statusChart" aria-label="Carta status aduan" role="img"></canvas>
                        <div class="donut-center"><strong>{{ array_sum($status) }}</strong><span>aduan</span></div>
                    </div>
                    <div id="statusLegend" class="db-chart-legend"></div>
                </div>
            </div>

            <div class="dash-card">
                <div class="dash-card-title">Aduan Mengikut Wilayah</div>
                <div class="donut-row">
                    <div class="donut-box">
                        <canvas id="wilayahChart" aria-label="Carta aduan mengikut wilayah" role="img"></canvas>
                        <div class="donut-center"><strong>{{ array_sum($wilayah) }}</strong><span>aduan</span></div>
                    </div>
                    <div id="wilayahLegend" class="db-chart-legend"></div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="no-print"><x-footer /></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const emerald = '#0d3c26';
const gold    = '#d99a1c';

/* Chart.js defaults: site font, quiet axis text, no animation if the visitor asks for none */
Chart.defaults.font.family = "'Google Sans Flex', sans-serif";
Chart.defaults.color = '#64748b';
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    Chart.defaults.animation = false;
} else {
    Chart.defaults.animation.duration = 900; // change only the duration, keep Chart.js's easing and other defaults
}

/* Enough colours for any number of items (cycles if there are more) */
const basePalette = [emerald, '#1f7a4f', gold, '#7fb59a', '#e3b04b', '#64748b', '#5B6C8F', '#8C5A3C'];
function palette(n) {
    return Array.from({ length: n }, (_, i) => basePalette[i % basePalette.length]);
}

/* Fixed colour per status so it never changes between loads */
const statusColorMap = {
    'Selesai':                      '#0d7a4e',
    'Belum Selesai':                gold,
    'Dalam Tindakan':               '#3b82a6',
    'Tindakan Pembekal SAINS/Luar': '#6d5aa6',
    'Tangguh/KIV':                  '#94a3b8',
};
function statusColors(labels) {
    return labels.map((l, i) => statusColorMap[l] || basePalette[i % basePalette.length]);
}

/* Category colour follows the kind of problem */
const groupColors = { Perkakasan: emerald, Perisian: '#2563eb', Rangkaian: '#0e7490', 'Lain-lain': '#64748b' };
const categoryGroup = { CPU: 'Perkakasan', Monitor: 'Perkakasan', Printer: 'Perkakasan', Scanner: 'Perkakasan', Perisian: 'Perisian', Internet: 'Rangkaian' };
const groupOf = key => categoryGroup[key] || 'Lain-lain';
const categoryLabel = key => key === 'lain' ? 'Lain-lain' : key;

function truncate(text, max) {
    return text.length > max ? text.slice(0, max - 1).trimEnd() + '…' : text;
}

function verticalGradient(chart, from, to) {
    const area = chart.chartArea;
    if (!area) return to;
    const g = chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
    g.addColorStop(0, from);
    g.addColorStop(1, to);
    return g;
}

const tooltipStyle = {
    backgroundColor: '#ffffff', titleColor: '#0f172a', bodyColor: '#475569',
    borderColor: '#e2e8f0', borderWidth: 1, padding: 10, cornerRadius: 8, displayColors: false,
    callbacks: {
        label: c => {
            const v = typeof c.parsed === 'number' ? c.parsed : (c.chart.options.indexAxis === 'y' ? c.parsed.x : c.parsed.y);
            return ' ' + v + ' aduan';
        }
    }
};
const barDefaults = { borderRadius: 8, borderSkipped: false };
const gridColor = '#eef2f0';

/* Click a bar/slice -> open the complaint list filtered to it */
function makeClickable(canvasId, buildUrl) {
    const chart = Chart.getChart(canvasId);
    if (!chart) return;
    chart.options.onClick = (evt, elements) => {
        if (!elements.length) return;
        const i = elements[0].index;
        const url = buildUrl(chart.data.labels[i], i);
        if (url) window.location.href = url;
    };
    chart.options.onHover = (evt, elements) => {
        evt.native.target.style.cursor = elements.length ? 'pointer' : 'default';
    };
    chart.update('none');
}

// ── monthly column chart (green gradient) ──
new Chart(document.getElementById('monthChart'), {
    type: 'bar',
    data: {
        labels: @json($months->pluck('label')),
        datasets: [{
            label: 'Aduan',
            data:  @json($months->pluck('count')),
            backgroundColor: ctx => verticalGradient(ctx.chart, '#2f9566', emerald),
            maxBarThickness: 72,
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

// ── kategori chart (colour by kind of problem) ──
const kategoriKeys = @json(array_keys($kategori));
new Chart(document.getElementById('kategoriChart'), {
    type: 'bar',
    data: {
        labels: kategoriKeys.map(categoryLabel),
        datasets: [{
            label: 'Bilangan',
            data: @json(array_values($kategori)),
            backgroundColor: kategoriKeys.map(k => groupColors[groupOf(k)]),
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

// Small legend explaining the category colours (only groups that appear)
(function () {
    const legend = document.getElementById('kategoriLegend');
    const used = [...new Set(kategoriKeys.map(groupOf))];
    used.forEach(g => {
        const li = document.createElement('li');
        li.innerHTML = `<i style="background:${groupColors[g]};"></i>${g}`;
        legend.appendChild(li);
    });
})();

// ── bahagian bar chart (horizontal, sorted by the controller) ──
new Chart(document.getElementById('bahagianChart'), {
    type: 'bar',
    data: {
        labels: @json($byBahagian->pluck('bahagian_label')),
        datasets: [{
            label: 'Aduan',
            data:  @json($byBahagian->pluck('count')),
            backgroundColor: '#1f7a4f',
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
                        return truncate(this.getLabelForValue(value), window.innerWidth < 640 ? 17 : 38);
                    }
                }
            }
        }
    }
});

// ── donut helper: centred total is in the HTML, legend shows count and percent ──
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

makePie(
    'statusChart', 'statusLegend',
    @json(array_keys($status)),
    @json(array_values($status)),
    statusColors(@json(array_keys($status)))
);

makePie(
    'wilayahChart', 'wilayahLegend',
    @json(array_keys($wilayah)),
    @json(array_values($wilayah)),
    palette({{ count($wilayah) }})
);

/* Clickable charts -> filtered complaint list */
const listUrl = '/admin/ict-aduan';
const notStated = 'Tidak dinyatakan';
makeClickable('kategoriChart', (label, i) => `${listUrl}?search=${encodeURIComponent(kategoriKeys[i])}`);
makeClickable('bahagianChart', label => label === notStated ? null : `${listUrl}?search=${encodeURIComponent(label)}`);
makeClickable('statusChart',   label => `${listUrl}?status=${encodeURIComponent(label)}`);
makeClickable('wilayahChart',  label => label === notStated ? null : `${listUrl}?wilayah=${encodeURIComponent(label)}`);
</script>
</body>
</html>
