<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Muat Naik — Admin</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <style>
        /* Page-only styles. Colours match the dashboard so one status always looks the same. */
        :root { --emerald: #0d3c26; --ink: #0f172a; --muted: #64748b; --line: #e8edf2; --soft: #f8fafc; }
        .mohon-page {
            display: flex; flex-direction: column; gap: 1rem;
        }
        .mohon-page * { box-sizing: border-box; }
        .mohon-page > * { flex-shrink: 0; }

        /* Heading: what this page is, how much is in it, and the two things you can do with it */
        .lst-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
        .lst-head h1 { margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--ink); letter-spacing: -0.01em; }
        .lst-head p { margin: 4px 0 0; font-size: 13px; color: var(--muted); }
        .lst-head-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .lst-btn {
            display: inline-flex; align-items: center; gap: 6px; text-decoration: none; cursor: pointer;
            font: inherit; font-size: 13px; font-weight: 600; padding: 8px 14px; border-radius: 8px;
            border: 1px solid var(--line); background: #fff; color: var(--ink); min-height: 38px;
        }
        .lst-btn:hover { border-color: var(--emerald); color: var(--emerald); }
        .lst-btn-primary { background: var(--emerald); border-color: var(--emerald); color: #fff; }
        .lst-btn-primary:hover { background: #0d4f32; color: #fff; }
        .lst-btn-danger { background: #b42318; border-color: #b42318; color: #fff; }
        .lst-btn-danger:hover { background: #912018; border-color: #912018; color: #fff; }
        .lst-btn:focus-visible, .lst-chip:focus-visible, .lst-search input:focus-visible, .lst-search select:focus-visible,
        .lst-view:focus-visible { outline: 2px solid var(--emerald); outline-offset: 2px; }

        /* Status quick filters: one click instead of a dropdown */
        .lst-chips { display: flex; gap: 8px; flex-wrap: wrap; }
        .lst-chip {
            display: inline-flex; align-items: center; gap: 7px; text-decoration: none;
            font-size: 13px; font-weight: 600; color: var(--muted);
            padding: 7px 14px; border-radius: 99px; background: #fff; border: 1px solid var(--line);
            min-height: 36px;
        }
        .lst-chip:hover { border-color: var(--emerald); color: var(--emerald); }
        .lst-chip.is-active { background: var(--emerald); border-color: var(--emerald); color: #fff; }
        .lst-chip i { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }

        /* Search row + active filters */
        .lst-search { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .lst-search input[type=text] { flex: 1 1 260px; }
        .lst-search input[type=text], .lst-search select {
            font: inherit; font-size: 14px; color: var(--ink); min-height: 40px; padding: 8px 12px;
            background: #fff; border: 1px solid var(--line); border-radius: 8px; min-width: 0;
        }
        .lst-active { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; font-size: 13px; color: var(--muted); }
        .lst-pill {
            display: inline-flex; align-items: center; gap: 6px; background: #ecfdf5; color: #065f46;
            border: 1px solid #a7f3d0; border-radius: 99px; padding: 3px 6px 3px 12px; font-weight: 600; font-size: 12px;
        }
        .lst-pill a { color: inherit; text-decoration: none; font-size: 16px; line-height: 1; padding: 0 6px; border-radius: 99px; }
        .lst-pill a:hover { background: #a7f3d0; }

        /* Selection bar appears only when rows are ticked, so "Padam" is never sitting there by accident */
        .lst-selbar {
            display: none; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
            background: #fef3f2; border: 1px solid #fecdca; border-radius: 10px; padding: 8px 14px; font-size: 13px;
            color: #7a271a; font-weight: 600;
        }
        .lst-selbar.is-on { display: flex; }
        .lst-selbar-actions { display: flex; gap: 8px; }

        /* Table */
        .lst-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; overflow: hidden;
                   box-shadow: 0 1px 3px rgba(15,23,42,0.05); }
        .lst-wrap { overflow-x: auto; }
        .lst-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .lst-table th {
            text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;
            color: var(--muted); background: var(--soft); padding: 10px 14px; border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }
        .lst-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: var(--ink); }
        .lst-table tbody tr:last-child td { border-bottom: 0; }
        .lst-table tbody tr.row-link { cursor: pointer; transition: background .15s ease; }
        .lst-table tbody tr.row-link:hover { background: #f3f8f5; }
        .lst-table .check-col { width: 40px; padding-right: 0; }
        .lst-table input[type=checkbox] { width: 18px; height: 18px; cursor: pointer; accent-color: var(--emerald); }

        .lst-ticket { font-weight: 600; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .lst-who strong { display: block; font-weight: 600; }
        .lst-who span { display: block; font-size: 12px; color: var(--muted); margin-top: 2px; max-width: 280px; }
        .lst-cat { display: inline-flex; align-items: center; gap: 8px; white-space: nowrap; }
        .lst-cat i { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }
        .lst-date { white-space: nowrap; font-variant-numeric: tabular-nums; }
        .lst-date small { display: block; font-size: 12px; color: var(--muted); margin-top: 2px; }
        .lst-late { color: #b42318; font-weight: 600; }

        .lst-status {
            display: inline-flex; align-items: center; gap: 7px; white-space: nowrap;
            font-size: 12px; font-weight: 600; padding: 4px 11px; border-radius: 99px; border: 1px solid;
        }
        .lst-status::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .st-pending  { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .st-progress { background: #eff6ff; border-color: #bfdbfe; color: #1e5a7a; }
        .st-vendor   { background: #f5f3ff; border-color: #ddd6fe; color: #4c3d85; }
        .st-kiv      { background: #f1f5f9; border-color: #e2e8f0; color: #475569; }
        .st-done     { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }

        .lst-view { white-space: nowrap; }
        .lst-empty { text-align: center; padding: 3rem 1rem !important; color: var(--muted); }
        .lst-empty strong { display: block; color: var(--ink); font-size: 16px; margin-bottom: 6px; }
        .lst-foot { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;
                   font-size: 13px; color: var(--muted); }

        .lst-pager { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
        .lst-page {
            display: inline-flex; align-items: center; justify-content: center; min-width: 36px; min-height: 36px;
            padding: 0 12px; border-radius: 8px; border: 1px solid var(--line); background: #fff;
            color: var(--ink); text-decoration: none; font-size: 13px; font-weight: 600;
        }
        a.lst-page:hover { border-color: var(--emerald); color: var(--emerald); }
        .lst-page.is-current { background: var(--emerald); border-color: var(--emerald); color: #fff; }
        .lst-page.is-off { color: #cbd5e1; background: transparent; border-color: transparent; }

        /* ---------- The Lihat popup: wider, calmer, with an always-visible save bar ---------- */
        #modalOverlay .ticket-modal { width: 94%; max-width: 860px; max-height: 92vh; }
        #modalOverlay .ticket-modal-header { padding: 1rem 1.75rem; gap: 16px; }
        #modalOverlay .ticket-modal-header h3 { font-size: 1.15rem; margin: 0; }
        #modalOverlay .ticket-modal-body { padding: 1.5rem 1.75rem 1.75rem; gap: 1.25rem; }
        #modalOverlay .detail-group { background: #fff; border-radius: 12px; padding: 1.25rem 1.5rem; }
        #modalOverlay .detail-section-label {
            padding-bottom: 0.7rem; margin-bottom: 1.1rem; border-bottom: 1px solid #eef2f0;
        }
        #modalOverlay .detail-row { gap: 1.1rem 1.75rem; margin-bottom: 1.1rem; }
        #modalOverlay .detail-row:last-child { margin-bottom: 0; }
        #modalOverlay .detail-field label { font-size: 0.72rem; letter-spacing: 0.05em; margin-bottom: 0.4rem; }
        #modalOverlay .detail-field p { font-size: 0.97rem; }
        #modalOverlay .detail-field-spaced { margin: 1.1rem 0; }

        .lst-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .lst-btn { white-space: nowrap; justify-content: center; }
        .lst-tajuk { max-width: 340px; }
        .lst-tajuk span { display: block; }
        .lst-tajuk small { display: block; font-size: 12px; color: var(--muted); margin-top: 2px; }

        @media (max-width: 640px) {
            #modalOverlay .ticket-modal { width: 100%; max-width: 100%; max-height: 100vh; border-radius: 0; }
            #modalOverlay .ticket-modal-header { padding: 0.9rem 1rem; }
            #modalOverlay .ticket-modal-body { padding: 1rem 1rem 1.25rem; }
            #modalOverlay .detail-group { padding: 1rem; }
            #modalOverlay .detail-row { grid-template-columns: 1fr; }
        }

        @media (max-width: 700px) {
            .lst-head h1 { font-size: 1.3rem; }
            .lst-hide-sm { display: none; }
        }
        @media (prefers-reduced-motion: reduce) { .lst-table tbody tr.row-link { transition: none; } }
    </style>
</head>
<body>

<x-header />

<x-navbar :breadcrumbs="[['label' => 'Portal Muat Naik', 'url' => '/admin/portal-upload'], ['label' => 'Senarai Permohonan']]" />

@php
    $listUrl = url('/admin/portal-upload');
    // Keep search and bahagian when a status chip is clicked; drop the paging
    $keep = request()->except(['status', 'page']);
    $chipUrl = fn ($status) => $listUrl . (($q = http_build_query(array_filter(array_merge($keep, ['status' => $status]), fn ($v) => $v !== null && $v !== ''))) ? '?' . $q : '');

    $chips = [
        ''              => ['Semua', null],
        'Pending'       => ['Pending', '#d99a1c'],
        'Dalam Semakan' => ['Dalam Semakan', '#3b82a6'],
        'Diluluskan'    => ['Diluluskan', '#0d7a4e'],
    ];
    $statusLook = [
        'Pending'       => 'st-pending',
        'Dalam Semakan' => 'st-progress',
        'Diluluskan'    => 'st-done',
    ];
    $hasFilter = request()->filled('search') || request()->filled('status') || request()->filled('bahagian');
    $currentStatus = (string) request('status', '');
@endphp

<div class="dashboard-body">
<div class="mohon-page">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    {{-- 1. Heading --}}
    <div class="lst-head">
        <div>
            <h1>Senarai Permohonan Muat Naik</h1>
            <p>
                @if($requests->total() > 0)
                    {{ $hasFilter ? 'Dijumpai' : 'Jumlah' }} <strong>{{ $requests->total() }}</strong> permohonan
                @else
                    Tiada permohonan
                @endif
            </p>
        </div>
        <div class="lst-head-actions">
            <a href="/admin/dashboard-mohon" class="lst-btn">Dashboard</a>
        </div>
    </div>

    {{-- 2. Status quick filters --}}
    <div class="lst-chips" role="group" aria-label="Tapis mengikut status">
        @foreach($chips as $value => [$label, $dot])
            @php $active = $currentStatus === (string) $value; @endphp
            <a class="lst-chip {{ $active ? 'is-active' : '' }}" href="{{ $chipUrl($value) }}" {{ $active ? 'aria-current=page' : '' }}>
                @if($dot)<i style="background: {{ $dot }};"></i>@endif{{ $label }}
            </a>
        @endforeach
    </div>

    {{-- 3. Search --}}
    <form method="GET" action="/admin/portal-upload" class="lst-search">
        @if(request()->filled('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif

        <input type="text" name="search" placeholder="Cari nama atau tajuk…" value="{{ request('search') }}" aria-label="Cari">

        <select name="bahagian" onchange="this.form.submit()" aria-label="Bahagian">
            <option value="">Semua Bahagian</option>
            @foreach($bahagianList as $b)
                <option value="{{ $b->nama_bahagian }}" {{ request('bahagian') == $b->nama_bahagian ? 'selected' : '' }}>{{ $b->nama_bahagian }}</option>
            @endforeach
        </select>

        <button type="submit" class="lst-btn">Cari</button>
        @if($hasFilter)
            <a href="/admin/portal-upload" class="lst-btn">Set Semula</a>
        @endif
    </form>

    <form id="deleteForm" method="POST" action="{{ route('admin.portal-upload.delete') }}">
        @csrf
        <div id="deleteInputs"></div>
    </form>
    <form id="resendForm" method="POST" action="{{ route('admin.portal-upload.resend') }}">
        @csrf
        <div id="resendInputs"></div>
    </form>

    {{-- 4. Appears only while rows are ticked --}}
    <div class="lst-selbar" id="selBar" role="status" aria-live="polite">
        <span><span id="selCount">0</span> permohonan dipilih</span>
        <span class="lst-selbar-actions">
            <button type="button" class="lst-btn" onclick="clearSelection()">Batal pilihan</button>
            <button type="button" class="lst-btn lst-btn-primary" id="resendBtn" onclick="submitResend()" disabled>Hantar Semula</button>
            <button type="button" class="lst-btn lst-btn-danger" onclick="submitDelete()">Padam</button>
        </span>
    </div>

    {{-- 5. The list. Click anywhere on a row to open it. --}}
    <div class="lst-card">
        <div class="lst-wrap">
            <table class="lst-table">
                <thead>
                    <tr>
                        <th class="check-col"><input type="checkbox" id="checkAll" onclick="toggleAll(this)" aria-label="Pilih semua"></th>
                        <th>No. Rujukan</th>
                        <th>Pemohon</th>
                        <th>Tajuk</th>
                        <th>Tarikh Hantar</th>
                        <th class="lst-hide-sm">Terakhir Dihantar</th>
                        <th>Status</th>
                        <th><span style="position:absolute;left:-9999px;">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requests as $item)
                    <tr class="row-link">
                        <td class="check-col"><input type="checkbox" class="row-check" value="{{ $item->id }}" data-status="{{ $item->status }}" onchange="updateSelection()" aria-label="Pilih {{ $item->no_tiket }}"></td>
                        <td class="lst-ticket">{{ $item->no_tiket }}</td>
                        <td class="lst-who">
                            <strong>{{ $item->nama }}</strong>
                            <span>{{ $item->bahagian_nama ?? '-' }}</span>
                        </td>
                        <td class="lst-tajuk">
                            <span>{{ $item->tajuk_maklumat }}</span>
                            <small>{{ $item->jenis_kandungan }}</small>
                        </td>
                        <td class="lst-date">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>
                        <td class="lst-date lst-hide-sm">{{ $item->last_resent_at ? \Carbon\Carbon::parse($item->last_resent_at)->diffForHumans() : '-' }}</td>
                        <td><span class="lst-status {{ $statusLook[$item->status] ?? 'st-kiv' }}">{{ $item->status }}</span></td>
                        <td>
                            <button type="button" class="lst-btn lst-view js-view"
                                data-nama="{{ $item->nama }}"
                                data-jawatan="{{ $item->jawatan ?? '-' }}"
                                data-bahagian="{{ $item->bahagian_nama ?? '-' }}"
                                data-telefon="{{ $item->telefon_email ?? '-' }}"
                                data-tajuk="{{ $item->tajuk_maklumat }}"
                                data-isi="{{ $item->isi_kandungan ?? '-' }}"
                                data-jenis="{{ $item->jenis_kandungan }}"
                                data-klain="{{ $item->kandungan_lain ?? '-' }}"
                                data-pengemaskinian="{{ $item->jenis_pengemaskinian }}"
                                data-plain="{{ $item->pengemaskinian_lain ?? '-' }}"
                                data-catatan="{{ $item->catatan_semakan ?? '' }}"
                                data-mula="{{ $item->tarikh_mula ? \Carbon\Carbon::parse($item->tarikh_mula)->format('d/m/Y') : '-' }}"
                                data-akhir="{{ $item->tarikh_akhir ? \Carbon\Carbon::parse($item->tarikh_akhir)->format('d/m/Y') : '-' }}"
                                data-status="{{ $item->status }}"
                                data-files="{{ json_encode($item->fail_paths ?? []) }}"
                                onclick="openModal(this)">Lihat</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="lst-empty">
                            <strong>Tiada permohonan ditemui</strong>
                            @if($hasFilter)
                                Cuba tukar atau buang tapisan. <a href="/admin/portal-upload">Set semula</a>
                            @else
                                Permohonan baharu akan dipaparkan di sini.
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="lst-foot">
        <span>
            @if($requests->total() > 0)
                Menunjukkan {{ $requests->firstItem() }}–{{ $requests->lastItem() }} daripada {{ $requests->total() }}
            @endif
        </span>
        @if($requests->hasPages())
            @php
                $cur = $requests->currentPage();
                $last = $requests->lastPage();
                $pages = collect(range(1, $last))->filter(fn ($n) => $n === 1 || $n === $last || abs($n - $cur) <= 2)->values();
            @endphp
            <div class="lst-pager" role="group" aria-label="Halaman">
                @if($requests->onFirstPage())
                    <span class="lst-page is-off">&lsaquo; Sebelum</span>
                @else
                    <a class="lst-page" href="{{ $requests->previousPageUrl() }}">&lsaquo; Sebelum</a>
                @endif

                @foreach($pages as $i => $n)
                    @if($i > 0 && $n - $pages[$i - 1] > 1)<span class="lst-page is-off">&hellip;</span>@endif
                    @if($n === $cur)
                        <span class="lst-page is-current" aria-current="page">{{ $n }}</span>
                    @else
                        <a class="lst-page" href="{{ $requests->url($n) }}">{{ $n }}</a>
                    @endif
                @endforeach

                @if($requests->hasMorePages())
                    <a class="lst-page" href="{{ $requests->nextPageUrl() }}">Seterusnya &rsaquo;</a>
                @else
                    <span class="lst-page is-off">Seterusnya &rsaquo;</span>
                @endif
            </div>
        @endif
    </div>

</div>
</div>

<x-footer />

{{-- Detail Modal --}}
<div class="ticket-modal-overlay" id="modalOverlay" onclick="closeOnOverlay(event)">
    <div class="ticket-modal">
        <div class="ticket-modal-header">
            <h3>Borang Permohonan Muat Naik Portal</h3>
            <button class="ticket-modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="ticket-modal-body">

            <div class="detail-group">
                <div class="detail-section-label">Bahagian A — Maklumat Pemohon</div>
                <div class="detail-row">
                    <div class="detail-field"><label>Nama</label><p id="d-nama"></p></div>
                    <div class="detail-field"><label>Jawatan</label><p id="d-jawatan"></p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Bahagian / Unit</label><p id="d-bahagian"></p></div>
                    <div class="detail-field"><label>No Telefon / Email</label><p id="d-telefon"></p></div>
                </div>
            </div>

            <div class="detail-group">
                <div class="detail-section-label">Bahagian B — Maklumat Bahan</div>

                <div class="detail-field detail-field-spaced">
                    <label>Tajuk Maklumat</label><p id="d-tajuk"></p>
                </div>

                <div class="detail-field detail-field-spaced">
                    <label>Isi Kandungan</label>
                    <p id="d-isi" class="text-pre-wrap"></p>
                </div>

                <div class="detail-row">
                    <div class="detail-field"><label>Jenis Kandungan</label><p id="d-jenis"></p></div>
                    <div class="detail-field"><label>Kandungan Lain-lain</label><p id="d-klain"></p></div>
                </div>

                <div class="detail-row">
                    <div class="detail-field"><label>Jenis Pengemaskinian</label><p id="d-pengemaskinian"></p></div>
                    <div class="detail-field"><label>Pengemaskinian Lain-lain</label><p id="d-plain"></p></div>
                </div>

                <div class="detail-row">
                    <div class="detail-field"><label>Tarikh Mula Paparan</label><p id="d-mula"></p></div>
                    <div class="detail-field"><label>Tarikh Akhir Paparan</label><p id="d-akhir"></p></div>
                </div>
            </div>

            <div class="detail-group">
                <div class="detail-section-label">Lampiran</div>
                <div id="file-preview-container" class="attachment-list"></div>
            </div>

            <div class="detail-group">
                <div class="detail-section-label">Status</div>
                <div id="d-status" class="status-display"></div>

                <div id="d-catatan-wrap" class="detail-group is-hidden">
                    <div class="detail-field">
                        <label>Catatan Penyelia</label>
                        <p id="d-catatan" class="text-pre-wrap"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openModal(btn) {
    var d = btn.dataset;
    ['nama', 'jawatan', 'bahagian', 'telefon', 'tajuk', 'isi', 'jenis', 'klain', 'pengemaskinian', 'plain', 'mula', 'akhir'].forEach(function(key) {
        document.getElementById('d-' + key).textContent = d[key];
    });

    var container = document.getElementById('file-preview-container');
    container.innerHTML = '';
    var files = JSON.parse(d.files || '[]') || [];
    files.forEach(function(path) {
        var url = '/storage/' + path;
        var ext = path.split('.').pop().toLowerCase();
        var el;
        if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
            el = document.createElement('img');
            el.className = 'attachment-image';
            el.src = url;
        } else {
            el = document.createElement('a');
            el.className = 'attachment-item lst-btn';
            el.href = url;
            if (ext === 'pdf') {
                el.target = '_blank';
                el.textContent = '↗ Buka PDF';
            } else {
                el.download = '';
                el.textContent = '⬇ ' + path.split('/').pop();
            }
        }
        container.appendChild(el);
    });
    if (!files.length) container.innerHTML = '<span class="attachment-empty">Tiada lampiran.</span>';

    var looks = { 'Pending': 'st-pending', 'Dalam Semakan': 'st-progress', 'Diluluskan': 'st-done' };
    var badge = document.createElement('span');
    badge.className = 'lst-status ' + (looks[d.status] || 'st-kiv');
    badge.textContent = d.status;
    document.getElementById('d-status').replaceChildren(badge);

    var catatanWrap = document.getElementById('d-catatan-wrap');
    document.getElementById('d-catatan').textContent = d.catatan;
    catatanWrap.classList.toggle('is-hidden', !d.catatan.trim());

    document.getElementById('modalOverlay').classList.add('active');
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('active');
}

function closeOnOverlay(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModal();
}

// Only requests that are still waiting on the supervisor can be resent
function canResend(box) {
    return box.dataset.status === 'Pending' || box.dataset.status === 'Dalam Semakan';
}

function toggleAll(source) {
    document.querySelectorAll('.row-check').forEach(function(cb) { cb.checked = source.checked; });
    updateSelection();
}

function clearSelection() {
    document.querySelectorAll('.row-check').forEach(function(cb) { cb.checked = false; });
    updateSelection();
}

function updateSelection() {
    var all = document.querySelectorAll('.row-check');
    var checked = Array.from(document.querySelectorAll('.row-check:checked'));

    document.getElementById('selCount').textContent = checked.length;
    document.getElementById('selBar').classList.toggle('is-on', checked.length > 0);
    document.getElementById('resendBtn').disabled = !checked.some(canResend);

    var master = document.getElementById('checkAll');
    master.checked = all.length > 0 && checked.length === all.length;
    master.indeterminate = checked.length > 0 && checked.length < all.length;
}

function submitIds(formId, containerId, boxes) {
    var container = document.getElementById(containerId);
    container.innerHTML = '';
    boxes.forEach(function(cb) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = cb.value;
        container.appendChild(input);
    });
    document.getElementById(formId).submit();
}

function submitDelete() {
    if (!confirm('Padam rekod yang dipilih?')) return;
    submitIds('deleteForm', 'deleteInputs', document.querySelectorAll('.row-check:checked'));
}

function submitResend() {
    if (!confirm('Hantar semula emel kepada penyelia yang dipilih?')) return;
    submitIds('resendForm', 'resendInputs', Array.from(document.querySelectorAll('.row-check:checked')).filter(canResend));
}

// Click anywhere on a row to open it (ticking a box or pressing a button still works on its own)
document.querySelectorAll('tr.row-link').forEach(function(row) {
    row.addEventListener('click', function(e) {
        if (e.target.closest('input, button, a, label')) return;
        row.querySelector('.js-view').click();
    });
});

// Esc closes the popup
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });
</script>

</body>
</html>
