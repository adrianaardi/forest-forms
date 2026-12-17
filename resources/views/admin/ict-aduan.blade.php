<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aduan ICT — Admin</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <style>
        /* Page-only styles. Colours match the dashboard so one status always looks the same. */
        :root { --emerald: #0d3c26; --ink: #0f172a; --muted: #64748b; --line: #e8edf2; --soft: #f8fafc; }
        .aduan-page {
            display: flex; flex-direction: column; gap: 1rem;
        }
        .aduan-page * { box-sizing: border-box; }
        .aduan-page > * { flex-shrink: 0; }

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
        #modalOverlay .detail-field-spaced { margin-top: 1.1rem; }

        .lst-title { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; min-width: 0; }
        .lst-modal-tools { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }
        .lst-mode {
            font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
            background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 99px; padding: 3px 10px;
        }
        .lst-btn { white-space: nowrap; }
        .lst-btn:disabled { opacity: 0.6; cursor: wait; }
        .lst-btn-primary { min-width: 160px; justify-content: center; }

        .edit-only { display: none; }
        .is-editing .edit-only { display: block; }
        .is-editing .lst-mode.edit-only { display: inline-flex; }
        .is-editing .view-only { display: none !important; }

        .lst-input {
            width: 100%; font: inherit; font-size: 15px; color: var(--ink); background: #fff;
            border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; min-height: 46px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        textarea.lst-input { resize: vertical; min-height: 120px; line-height: 1.5; }
        .lst-input:hover { border-color: #94a3b8; }
        .lst-input:focus, .lst-input:focus-visible {
            outline: none; border-color: var(--emerald); box-shadow: 0 0 0 3px rgba(13,60,38,0.14);
        }
        .lst-input:disabled { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; border-color: #e2e8f0; }

        .lst-errors {
            background: #fef3f2; border: 1px solid #fecdca; color: #7a271a; border-radius: 10px;
            padding: 12px 16px; font-size: 14px;
        }
        .lst-errors ul { margin: 6px 0 0 18px; }

        /* Save bar: stays at the bottom of the popup while you scroll */
        .lst-edit-actions {
            display: none; position: sticky; bottom: 0; z-index: 3;
            margin: 0.25rem -1.75rem 0; padding: 14px 1.75rem;
            background: #fff; border-top: 1px solid var(--line); box-shadow: 0 -6px 16px rgba(15,23,42,0.05);
            justify-content: flex-end; align-items: center; gap: 10px;
        }
        #modalOverlay .ticket-modal.is-editing .ticket-modal-body { padding-bottom: 0; }
        .is-editing .lst-edit-actions.edit-only { display: flex; }

        .lst-toast {
            position: fixed; left: 50%; bottom: 24px; transform: translateX(-50%); z-index: 10000;
            background: #0d3c26; color: #fff; padding: 10px 18px; border-radius: 10px; font-size: 14px; font-weight: 600;
            box-shadow: 0 8px 24px rgba(15,23,42,.25);
        }

        @media (max-width: 640px) {
            #modalOverlay .ticket-modal { width: 100%; max-width: 100%; max-height: 100vh; border-radius: 0; }
            #modalOverlay .ticket-modal-header { padding: 0.9rem 1rem; }
            #modalOverlay .ticket-modal-body { padding: 1rem 1rem 1.25rem; }
            #modalOverlay .detail-group { padding: 1rem; }
            #modalOverlay .detail-row { grid-template-columns: 1fr; }
            .lst-edit-actions { margin: 0.25rem -1rem 0; padding: 12px 1rem; }
            .lst-edit-actions .lst-btn { flex: 1; }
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

<x-navbar :breadcrumbs="[['label' => 'Aduan ICT', 'url' => '/admin/ict-aduan'], ['label' => 'Senarai Aduan']]" />

@php
    // Only the main admin may edit complaint details from the popup
    $canEditDetails = Auth::user()->email === 'admin.aduan@sarawak.gov.my';
    $listUrl = url('/admin/ict-aduan');
    // Keep search and wilayah when a status chip is clicked; drop the paging and the dashboard shortcuts
    $keep = request()->except(['status', 'belum', 'lewat', 'page']);
    $chipUrl = fn ($status) => $listUrl . (($q = http_build_query(array_filter(array_merge($keep, ['status' => $status]), fn ($v) => $v !== null && $v !== ''))) ? '?' . $q : '');
    $withoutUrl = fn (array $drop) => $listUrl . (($q = http_build_query(request()->except(array_merge($drop, ['page'])))) ? '?' . $q : '');

    $chips = [
        ''                              => ['Semua', null],
        'Belum Selesai'                 => ['Belum Selesai', '#d99a1c'],
        'Dalam Tindakan'                => ['Dalam Tindakan', '#3b82a6'],
        'Tindakan Pembekal SAINS/Luar'  => ['Tindakan Pembekal', '#6d5aa6'],
        'Tangguh/KIV'                   => ['Tangguh / KIV', '#94a3b8'],
        'Selesai'                       => ['Selesai', '#0d7a4e'],
    ];
    $statusLook = [
        'Belum Selesai'                 => ['st-pending',  'Belum Selesai'],
        'Dalam Tindakan'                => ['st-progress', 'Dalam Tindakan'],
        'Tindakan Pembekal SAINS/Luar'  => ['st-vendor',   'Tindakan Pembekal'],
        'Tangguh/KIV'                   => ['st-kiv',      'Tangguh / KIV'],
        'Selesai'                       => ['st-done',     'Selesai'],
    ];
    // Same colours as the dashboard's "Kategori Masalah" chart
    $catColor = ['CPU' => '#0d3c26', 'Monitor' => '#d99a1c', 'Printer' => '#2563eb', 'Scanner' => '#7c3aed',
                 'Perisian' => '#db2777', 'Internet' => '#0d9488', 'ERMS' => '#ea580c', 'lain' => '#64748b'];
    $openStatuses = ['Belum Selesai', 'Dalam Tindakan', 'Tindakan Pembekal SAINS/Luar'];

    $hasFilter = request()->filled('search') || request()->filled('status') || request()->boolean('belum')
        || request()->boolean('lewat') || request()->filled('wilayah_id') || request()->filled('wilayah');
    $currentStatus = (string) request('status', '');
    $noShortcut = ! request()->boolean('belum') && ! request()->boolean('lewat');
@endphp

<div class="dashboard-body">
<div class="aduan-page">

    {{-- 1. Heading: title, how many, and the two page-level actions --}}
    <div class="lst-head">
        <div>
            <h1>Senarai Aduan ICT</h1>
            <p>
                @if($complaints->total() > 0)
                    {{ $hasFilter ? 'Dijumpai' : 'Jumlah' }} <strong>{{ $complaints->total() }}</strong> aduan
                @else
                    Tiada aduan
                @endif
            </p>
        </div>
        <div class="lst-head-actions">
            <a href="/admin/dashboard-ict" class="lst-btn">Dashboard</a>
            <a href="{{ route('admin.ict-aduan.export', request()->query()) }}" class="lst-btn lst-btn-primary">Eksport Excel</a>
        </div>
    </div>

    {{-- 2. Status quick filters --}}
    <div class="lst-chips" role="group" aria-label="Tapis mengikut status">
        @foreach($chips as $value => [$label, $dot])
            @php $active = $noShortcut && $currentStatus === (string) $value; @endphp
            <a class="lst-chip {{ $active ? 'is-active' : '' }}" href="{{ $chipUrl($value) }}" {{ $active ? 'aria-current=page' : '' }}>
                @if($dot)<i style="background: {{ $dot }};"></i>@endif{{ $label }}
            </a>
        @endforeach
    </div>

    {{-- 3. Search (status and dashboard shortcuts are carried along) --}}
    <form method="GET" action="/admin/ict-aduan" class="lst-search">
        @foreach(['status', 'belum', 'lewat'] as $carry)
            @if(request()->filled($carry))<input type="hidden" name="{{ $carry }}" value="{{ request($carry) }}">@endif
        @endforeach

        <label class="sr-only" for="q" style="position:absolute;left:-9999px;">Cari</label>
        <input type="text" id="q" name="search" placeholder="Cari nama, bahagian atau kategori…" value="{{ request('search') }}">

        @if(Auth::user()->role === 'admin')
            <label class="sr-only" for="wil" style="position:absolute;left:-9999px;">Wilayah</label>
            <select name="wilayah_id" id="wil" onchange="this.form.submit()">
                <option value="">Semua Wilayah</option>
                @foreach($wilayahs as $wilayah)
                    <option
                        value="{{ $wilayah->id }}"
                        {{ ((string) request('wilayah_id', request('wilayah')) === (string) $wilayah->id || request('wilayah') === $wilayah->nama_wilayah) ? 'selected' : '' }}>
                        {{ $wilayah->nama_wilayah }}
                    </option>
                @endforeach
            </select>
        @endif

        <button type="submit" class="lst-btn">Cari</button>
        @if($hasFilter)
            <a href="/admin/ict-aduan" class="lst-btn">Set Semula</a>
        @endif
    </form>

    @if(request()->boolean('belum') || request()->boolean('lewat'))
        <div class="lst-active">
            Tapisan dari dashboard:
            @if(request()->boolean('belum'))
                <span class="lst-pill">Belum selesai (semua kecuali Selesai)<a href="{{ $withoutUrl(['belum']) }}" aria-label="Buang tapisan">&times;</a></span>
            @endif
            @if(request()->boolean('lewat'))
                <span class="lst-pill">Lewat lebih 7 hari<a href="{{ $withoutUrl(['lewat']) }}" aria-label="Buang tapisan">&times;</a></span>
            @endif
        </div>
    @endif

    {{-- Delete form (unchanged behaviour) --}}
    <form id="deleteForm" method="POST" action="{{ route('admin.ict-aduan.delete') }}">
        @csrf
        <div id="deleteInputs"></div>
    </form>

    {{-- 4. Appears only while rows are ticked --}}
    <div class="lst-selbar" id="selBar" role="status" aria-live="polite">
        <span><span id="selCount">0</span> aduan dipilih</span>
        <span class="lst-selbar-actions">
            <button type="button" class="lst-btn" onclick="clearSelection()">Batal pilihan</button>
            <button type="button" class="lst-btn lst-btn-danger" id="deleteBtn" onclick="submitDelete()" disabled>Padam</button>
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
                        <th>Pengadu</th>
                        <th class="lst-hide-sm">Wilayah</th>
                        <th>Kategori</th>
                        <th>Tarikh Aduan</th>
                        <th>Tarikh Tindakan</th>
                        <th>Status</th>
                        <th><span class="sr-only" style="position:absolute;left:-9999px;">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($complaints as $item)
                    @php
                        $tarikh = \Carbon\Carbon::parse($item->tarikh_aduan);
                        $isOpen = in_array($item->status, $openStatuses, true);
                        $days = (int) floor(now()->startOfDay()->diffInDays($tarikh->copy()->startOfDay(), true));
                        $late = $isOpen && $days > 7;
                        [$stClass, $stLabel] = $statusLook[$item->status] ?? ['st-kiv', $item->status];
                        $cat = $item->kategori_masalah;
                    @endphp
                    <tr class="row-link">
                        <td class="check-col"><input type="checkbox" class="row-check" value="{{ $item->id }}" onchange="updateDelete()" aria-label="Pilih {{ $item->no_tiket }}"></td>
                        <td class="lst-ticket">{{ $item->no_tiket }}</td>
                        <td class="lst-who">
                            <strong>{{ $item->nama }}</strong>
                            <span>{{ $item->bahagian ?? '-' }}</span>
                        </td>
                        <td class="lst-hide-sm">{{ $item->nama_wilayah ?? $item->wilayah ?? '-' }}</td>
                        <td>
                            <span class="lst-cat"><i style="background: {{ $catColor[$cat] ?? '#64748b' }};"></i>{{ $cat === 'lain' ? 'Lain-lain' : $cat }}</span>
                        </td>
                        <td class="lst-date">
                            {{ $tarikh->format('d/m/Y') }}
                            @if($late)
                                <small class="lst-late">Lewat · {{ $days }} hari</small>
                            @elseif($isOpen)
                                <small>{{ $days === 0 ? 'Hari ini' : $days . ' hari lalu' }}</small>
                            @endif
                        </td>
                        <td class="lst-date">{{ $item->tarikh_tindakan ? \Carbon\Carbon::parse($item->tarikh_tindakan)->format('d/m/Y') : '-' }}</td>
                        <td><span class="lst-status {{ $stClass }}">{{ $stLabel }}</span></td>
                        <td>
                            <button class="lst-btn lst-view js-view"
                                data-id="{{ $item->id }}"
                                data-nama="{{ $item->nama }}"
                                data-jawatan="{{ $item->jawatan ?? '-' }}"
                                data-bahagian="{{ $item->bahagian ?? '-' }}"
                                data-wilayah="{{ $item->nama_wilayah ?? $item->wilayah ?? '-' }}"
                                data-telefon="{{ $item->telefon ?? '-' }}"
                                data-emel="{{ $item->emel ?? '-' }}"
                                data-tarikh="{{ $tarikh->format('d/m/Y') }}"
                                data-tarikh_raw="{{ $tarikh->format('Y-m-d') }}"
                                data-wilayah_id="{{ $item->wilayah_id ?? '' }}"
                                data-masa="{{ $item->masa_aduan }}"
                                data-kategori="{{ $item->kategori_masalah }}"
                                data-lain="{{ $item->masalah_lain ?? '-' }}"
                                data-no_siri="{{ $item->no_siri ?? '-' }}"
                                data-jenama="{{ $item->jenama ?? '-' }}"
                                data-keterangan="{{ $item->keterangan_kerosakan ?? '-' }}"
                                data-status="{{ $item->status }}"
                                data-nama_syarikat="{{ $item->nama_syarikat ?? '' }}"
                                data-no_tel_syarikat="{{ $item->no_tel_syarikat ?? '' }}"
                                data-tarikh_tindakan="{{ $item->tarikh_tindakan ?? '' }}"
                                data-tarikh_selesai="{{ $item->tarikh_selesai ?? '' }}"
                                data-catatan_pembekal="{{ $item->catatan_pembekal ?? '' }}"
                                data-remarks="{{ $item->remarks ?? '' }}"
                                data-attachments='@json($item->attachments ? json_decode($item->attachments, true) : [])'
                                onclick="openModalFromButton(this)">
                                Lihat
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="lst-empty">
                            <strong>Tiada aduan ditemui</strong>
                            @if($hasFilter)
                                Cuba tukar atau buang tapisan. <a href="/admin/ict-aduan">Set semula</a>
                            @else
                                Aduan baharu akan dipaparkan di sini.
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
            @if($complaints->total() > 0)
                Menunjukkan {{ $complaints->firstItem() }}–{{ $complaints->lastItem() }} daripada {{ $complaints->total() }}
            @endif
        </span>
        @if($complaints->hasPages())
            @php
                $cur = $complaints->currentPage();
                $last = $complaints->lastPage();
                $pages = collect(range(1, $last))->filter(fn ($n) => $n === 1 || $n === $last || abs($n - $cur) <= 2)->values();
            @endphp
            <div class="lst-pager" role="group" aria-label="Halaman">
                @if($complaints->onFirstPage())
                    <span class="lst-page is-off">&lsaquo; Sebelum</span>
                @else
                    <a class="lst-page" href="{{ $complaints->previousPageUrl() }}">&lsaquo; Sebelum</a>
                @endif

                @foreach($pages as $i => $n)
                    @if($i > 0 && $n - $pages[$i - 1] > 1)<span class="lst-page is-off">&hellip;</span>@endif
                    @if($n === $cur)
                        <span class="lst-page is-current" aria-current="page">{{ $n }}</span>
                    @else
                        <a class="lst-page" href="{{ $complaints->url($n) }}">{{ $n }}</a>
                    @endif
                @endforeach

                @if($complaints->hasMorePages())
                    <a class="lst-page" href="{{ $complaints->nextPageUrl() }}">Seterusnya &rsaquo;</a>
                @else
                    <span class="lst-page is-off">Seterusnya &rsaquo;</span>
                @endif
            </div>
        @endif
    </div>

</div>
</div>

<x-footer />

<!-- MODAL -->
<div class="ticket-modal-overlay" id="modalOverlay" onclick="closeOnOverlay(event)">
    <div class="ticket-modal">
        <div class="ticket-modal-header">
            <div class="lst-title">
                <h3>Borang Aduan Baikpulih ICT / Digital</h3>
                <span class="lst-mode edit-only">Mod sunting</span>
            </div>
            <div class="lst-modal-tools">
                @if($canEditDetails)
                <button type="button" class="lst-btn view-only" id="editBtn" onclick="startEdit()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    Edit
                </button>
                @endif
                <button class="ticket-modal-close" onclick="closeModal()" aria-label="Tutup">&times;</button>
            </div>
        </div>

        <div class="ticket-modal-body">

            <div id="editErrors" class="lst-errors" role="alert" hidden></div>
            <div class="detail-group">
                <div class="detail-section-label">Bahagian A — Maklumat Pengadu</div>

                <div class="detail-row">
                    <div class="detail-field"><label for="e-nama">Nama</label><p id="d-nama" class="view-only"></p>
                        <input class="lst-input edit-only" type="text" name="nama" id="e-nama" form="editInfoForm" maxlength="255" required></div>
                    <div class="detail-field"><label for="e-jawatan">Jawatan</label><p id="d-jawatan" class="view-only"></p>
                        <input class="lst-input edit-only" type="text" name="jawatan" id="e-jawatan" form="editInfoForm" maxlength="255"></div>
                </div>

                <div class="detail-row">
                    <div class="detail-field"><label for="e-bahagian">Bahagian / Unit</label><p id="d-bahagian" class="view-only"></p>
                        <input class="lst-input edit-only" type="text" name="bahagian" id="e-bahagian" form="editInfoForm" maxlength="255" list="bahagianList" autocomplete="off"></div>
                    <div class="detail-field"><label for="e-wilayah">Pejabat</label>
                        @if(Auth::user()->role === 'sub_admin')
                            <p id="d-wilayah"></p>
                        @else
                            <p id="d-wilayah" class="view-only"></p>
                            <select class="lst-input edit-only" name="wilayah_id" id="e-wilayah" form="editInfoForm">
                                <option value="">(Kekal seperti sedia ada)</option>
                                @foreach($wilayahs as $w)
                                    <option value="{{ $w->id }}">{{ $w->nama_wilayah }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-field"><label for="e-telefon">No Telefon</label><p id="d-telefon" class="view-only"></p>
                        <input class="lst-input edit-only" type="text" name="telefon" id="e-telefon" form="editInfoForm" maxlength="50"></div>
                    <div class="detail-field"><label for="e-emel">Email</label><p id="d-emel" class="view-only"></p>
                        <input class="lst-input edit-only" type="email" name="emel" id="e-emel" form="editInfoForm" maxlength="255"></div>
                </div>

                <div class="detail-row">
                    <div class="detail-field"><label for="e-tarikh">Tarikh Aduan</label><p id="d-tarikh" class="view-only"></p>
                        <input class="lst-input edit-only" type="date" name="tarikh_aduan" id="e-tarikh" form="editInfoForm" required></div>
                    <div class="detail-field"><label for="e-masa">Masa Aduan</label><p id="d-masa" class="view-only"></p>
                        <input class="lst-input edit-only" type="time" step="1" name="masa_aduan" id="e-masa" form="editInfoForm"></div>
                </div>
            </div>

            <div class="detail-group">
                <div class="detail-section-label">Bahagian B — Maklumat Kerosakan</div>

                <div class="detail-row">
                    <div class="detail-field"><label for="e-kategori">Kategori Masalah</label><p id="d-kategori" class="view-only"></p>
                        <select class="lst-input edit-only" name="kategori_masalah" id="e-kategori" form="editInfoForm" onchange="syncEditCategory()" required>
                            <option value="CPU">CPU</option>
                            <option value="Monitor">Monitor</option>
                            <option value="Printer">Printer</option>
                            <option value="Scanner">Scanner</option>
                            <option value="Perisian">Perisian</option>
                            <option value="Internet">Internet</option>
                            <option value="ERMS">ERMS</option>
                            <option value="lain">Lain-lain</option>
                        </select></div>
                    <div class="detail-field"><label for="e-lain">Masalah Lain-lain</label><p id="d-lain" class="view-only"></p>
                        <input class="lst-input edit-only" type="text" name="masalah_lain" id="e-lain" form="editInfoForm" maxlength="255"></div>
                </div>

                <div class="detail-row">
                    <div class="detail-field"><label for="e-no_siri">No. Siri</label><p id="d-no_siri" class="view-only"></p>
                        <input class="lst-input edit-only" type="text" name="no_siri" id="e-no_siri" form="editInfoForm" maxlength="255"></div>
                    <div class="detail-field"><label for="e-jenama">Jenama</label><p id="d-jenama" class="view-only"></p>
                        <input class="lst-input edit-only" type="text" name="jenama" id="e-jenama" form="editInfoForm" maxlength="255"></div>
                </div>

                <div class="detail-field detail-field-spaced">
                    <label for="e-keterangan">Keterangan Kerosakan</label>
                    <p id="d-keterangan" class="text-pre-wrap view-only"></p>
                    <textarea class="lst-input edit-only" name="keterangan_kerosakan" id="e-keterangan" form="editInfoForm" rows="4" maxlength="5000"></textarea>
                </div>

                <div class="detail-field detail-field-spaced">
                    <label>Attachment</label>
                    <div id="d-attachments" class="attachment-list">-</div>
                </div>
            </div>

            <div class="lst-edit-actions edit-only">
                <button type="button" class="lst-btn" onclick="cancelEdit()">Batal</button>
                <button type="submit" form="editInfoForm" class="lst-btn lst-btn-primary" id="saveInfoBtn">Simpan Perubahan</button>
            </div>

            <div class="detail-group view-only">
                <div class="detail-section-label">Bahagian C — Tindakan / Penyelesaian</div>

                <!-- CURRENT STATUS -->
                <div id="d-status" class="status-display"></div>

                <!-- FORM -->
                <form id="updateStatusForm" method="POST">
                    @csrf

                    <input type="hidden" name="id" id="complaintId">

                    <!-- STATUS -->
                    <div class="detail-row">
                        <div class="field full-width-field">
                            <label>Status Tindakan</label>
                            <select name="status" id="statusSelect" onchange="toggleSupplierSection()" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Dalam Tindakan">Dalam Tindakan</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Tindakan Pembekal SAINS/Luar">Tindakan Pembekal SAINS/Luar</option>
                                <option value="Tangguh/KIV">Tangguh/KIV</option>
                            </select>
                        </div>
                    </div>

                    <!-- TARIKH TINDAKAN (every status, editable each time you take action) -->
                    <div class="detail-row">
                        <div class="field full-width-field">
                            <label>Tarikh Tindakan</label>
                            <input type="date" name="tarikh_tindakan">
                        </div>
                    </div>

                    <!-- PREVIOUS REMARKS -->
                    <div class="detail-field">
                        <label>Catatan Sebelumnya</label>
                        <p id="d-remarks">-</p>
                    </div>

                    <!-- REMARKS -->
                    <div class="field full-width-field">
                        <label>Catatan / Remarks</label>
                        <textarea name="remarks" rows="3" placeholder="Masukkan catatan..."></textarea>
                    </div>

                    <!-- SUPPLIER SECTION -->
                    <div id="supplierSection" class="detail-group supplier-section is-hidden">

                        <div class="detail-section-label">Maklumat Pembekal</div>

                        <div class="field-row">
                            <div class="field">
                                <label>Nama Syarikat</label>
                                <input type="text" name="nama_syarikat">
                            </div>

                            <div class="field">
                                <label>No Telefon</label>
                                <input type="text" name="no_tel_syarikat">
                            </div>
                        </div>

                        <div class="field-row">
                            <div class="field">
                                <label>Tarikh Selesai</label>
                                <input type="date" name="tarikh_selesai">
                            </div>
                        </div>

                        <div class="field">
                            <label>Catatan Pembekal</label>
                            <input type="text" name="catatan_pembekal">
                        </div>

                    </div>

                    <!-- SUBMIT -->
                    <div class="modal-actions">
                        <button type="submit" class="btn-submit">Simpan Status</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- EDIT DETAILS FORM (the inputs in the popup point to it with form="editInfoForm") -->
<form id="editInfoForm" method="POST" onsubmit="return saveInfo(event)" novalidate>
    @csrf
</form>

<datalist id="bahagianList">
    @foreach([
        'Director Office', 'Deputy Director (Development & Forest Conservation) Office', 'Deputy Director (Forest Management) Office',
        'Integrity & Internal Audit Unit', 'Strategic Planning Unit', 'Corporate & Service Modernization Unit', 'Geopark Management Unit',
        'Legal & Advisory Unit', 'Management Services Division', 'Project Development Division', 'Revenue & Data Management Division',
        'Social Forestry Division', 'International Affairs Division', 'Planning & Management Division', 'Licensing Division',
        'Forest Technology & Geospatial Division', 'Restoration & Industrial Forest Division', 'Industrial Forest Research Centre (IFRC)',
        'Constitution and Conservation Division', 'Preventive & Enforcement Division', 'Research & Development Division',
    ] as $b)
        <option value="{{ $b }}"></option>
    @endforeach
</datalist>

<div id="lstToast" class="lst-toast" role="status" aria-live="polite" hidden></div>

<!-- STATUS FORM -->
<form id="statusForm" method="POST" class="is-hidden">
    @csrf
    <input type="hidden" name="status" id="statusInput">
</form>

<script>
var currentId = null;
var currentBtn = null;
var editDirty = false;

function modalBox() { return document.querySelector('#modalOverlay .ticket-modal'); }
function isEditing() { return modalBox().classList.contains('is-editing'); }

// Today as YYYY-MM-DD in the admin's own timezone (default for a new Tarikh Tindakan)
function todayISO() {
    var d = new Date();
    var m = String(d.getMonth() + 1).padStart(2, '0');
    var day = String(d.getDate()).padStart(2, '0');
    return d.getFullYear() + '-' + m + '-' + day;
}

function openModalFromButton(btn) {

    currentId = btn.dataset.id;
    currentBtn = btn;

    // always open in read-only mode
    modalBox().classList.remove('is-editing');
    editDirty = false;
    document.getElementById('editErrors').hidden = true;
    document.getElementById('editInfoForm').action = `/admin/ict-aduan/${currentId}/maklumat`;

    document.getElementById('d-nama').textContent = btn.dataset.nama;
    document.getElementById('d-jawatan').textContent = btn.dataset.jawatan;
    document.getElementById('d-bahagian').textContent = btn.dataset.bahagian;
    document.getElementById('d-wilayah').textContent = btn.dataset.wilayah;
    document.getElementById('d-telefon').textContent = btn.dataset.telefon;
    document.getElementById('d-emel').textContent = btn.dataset.emel;
    document.getElementById('d-tarikh').textContent = btn.dataset.tarikh;
    document.getElementById('d-masa').textContent = btn.dataset.masa;
    document.getElementById('d-kategori').textContent = btn.dataset.kategori;
    document.getElementById('d-lain').textContent = btn.dataset.lain;
    document.getElementById('d-no_siri').textContent = btn.dataset.no_siri;
    document.getElementById('d-jenama').textContent = btn.dataset.jenama;
    document.getElementById('d-keterangan').textContent = btn.dataset.keterangan;

    // SET FORM ACTION + ID
    document.getElementById('updateStatusForm').action = `/admin/ict-aduan/${currentId}/status`;
    document.getElementById('complaintId').value = currentId;

    document.querySelector('input[name="nama_syarikat"]').value = btn.dataset.nama_syarikat || '';
    document.querySelector('input[name="no_tel_syarikat"]').value = btn.dataset.no_tel_syarikat || '';
    document.querySelector('input[name="tarikh_tindakan"]').value = btn.dataset.tarikh_tindakan || todayISO();
    document.querySelector('input[name="tarikh_selesai"]').value = btn.dataset.tarikh_selesai || '';
    document.querySelector('input[name="catatan_pembekal"]').value = btn.dataset.catatan_pembekal || '';
    document.querySelector('textarea[name="remarks"]').value = btn.dataset.remarks || '';
    document.getElementById('d-remarks').textContent = btn.dataset.remarks || '-';

    // reset form
    document.getElementById('statusSelect').value = '';
    document.getElementById('supplierSection').classList.add('is-hidden');

    if (btn.dataset.status === 'Tindakan Pembekal SAINS/Luar') {
        document.getElementById('supplierSection').classList.remove('is-hidden');
        document.getElementById('statusSelect').value = 'Tindakan Pembekal SAINS/Luar';
    }

    // SAFE attachments parsing
    let attachments = [];
    try {
        attachments = JSON.parse(btn.dataset.attachments || "[]");
    } catch (e) {
        attachments = [];
    }

    let attBox = document.getElementById('d-attachments');
    attBox.innerHTML = '';

    if (attachments.length > 0) {
        attachments.forEach(file => {
            attBox.innerHTML +=
                `<a class="attachment-item" href="/storage/${file}" target="_blank">📎 ${file.split('/').pop()}</a>`;
        });
    } else {
        attBox.innerHTML = '<span class="attachment-empty">Tiada lampiran</span>';
    }

    const status = btn.dataset.status;

    const badges = {
        'Belum Selesai': '<span class="badge badge-pending">Belum Selesai</span>',
        'Dalam Tindakan': '<span class="badge badge-progress">Dalam Tindakan</span>',
        'Tindakan Pembekal SAINS/Luar': '<span class="badge badge-warning">Tindakan Pembekal SAINS/Luar</span>',
        'Tangguh/KIV': '<span class="badge badge-kiv">Tangguh / KIV</span>',
        'Selesai': '<span class="badge badge-done">Selesai</span>'
    };

    document.getElementById('d-status').innerHTML = badges[status] || status;

    document.getElementById('modalOverlay').classList.add('active');
}

function toggleSupplierSection() {
    const status = document.getElementById('statusSelect').value;
    const section = document.getElementById('supplierSection');

    if (status === 'Tindakan Pembekal SAINS/Luar') {
        section.classList.remove('is-hidden');
    } else {
        section.classList.add('is-hidden');
    }
}

function closeModal() {
    if (isEditing() && editDirty && !confirm('Buang perubahan yang belum disimpan?')) return;
    modalBox().classList.remove('is-editing');
    document.getElementById('modalOverlay').classList.remove('active');
}

function closeOnOverlay(e) {
    // while editing, a stray click outside the popup must not throw the changes away
    if (e.target === document.getElementById('modalOverlay') && !isEditing()) closeModal();
}

/* ---------- edit the complaint details ---------- */
function blankDash(v) { return (v === undefined || v === null || v === '-') ? '' : v; }

function startEdit() {
    const d = currentBtn.dataset;
    const set = (id, v) => { document.getElementById(id).value = blankDash(v); };

    set('e-nama', d.nama);
    set('e-jawatan', d.jawatan);
    set('e-bahagian', d.bahagian);
    set('e-telefon', d.telefon);
    set('e-emel', d.emel);
    set('e-tarikh', d.tarikh_raw);
    set('e-masa', blankDash(d.masa).substring(0, 8));
    set('e-kategori', d.kategori);
    set('e-lain', d.lain);
    set('e-no_siri', d.no_siri);
    set('e-jenama', d.jenama);
    set('e-keterangan', d.keterangan);

    // office: pick the matching wilayah, otherwise keep the current one
    const wil = document.getElementById('e-wilayah');
    if (wil) {
        wil.value = d.wilayah_id || '';
        if (!wil.value) {
            [...wil.options].forEach(o => { if (o.text.trim() === d.wilayah) wil.value = o.value; });
        }
    }

    syncEditCategory();
    document.getElementById('editErrors').hidden = true;
    editDirty = false;
    modalBox().classList.add('is-editing');
    document.getElementById('e-nama').focus();
}

function cancelEdit() {
    if (editDirty && !confirm('Buang perubahan yang belum disimpan?')) return;
    modalBox().classList.remove('is-editing');
    document.getElementById('editErrors').hidden = true;
    editDirty = false;
}

// serial number / brand only matter for CPU and Monitor, "other problem" only for Lain-lain
function syncEditCategory() {
    const k = document.getElementById('e-kategori').value;
    const hasDevice = k === 'CPU' || k === 'Monitor';
    document.getElementById('e-no_siri').disabled = !hasDevice;
    document.getElementById('e-jenama').disabled = !hasDevice;
    document.getElementById('e-lain').disabled = k !== 'lain';
}

function showEditErrors(messages) {
    const box = document.getElementById('editErrors');
    box.innerHTML = '';
    const title = document.createElement('strong');
    title.textContent = 'Perubahan belum disimpan:';
    box.appendChild(title);
    const ul = document.createElement('ul');
    messages.forEach(m => { const li = document.createElement('li'); li.textContent = m; ul.appendChild(li); });
    box.appendChild(ul);
    box.hidden = false;
    box.scrollIntoView({ block: 'nearest' });
}

function saveInfo(e) {
    e.preventDefault();
    const form = document.getElementById('editInfoForm');
    const btn = document.getElementById('saveInfoBtn');
    btn.disabled = true;
    btn.textContent = 'Menyimpan…';

    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(res => res.json().catch(() => ({})).then(data => ({ res, data })))
    .then(({ res, data }) => {
        if (res.ok && data.ok) {
            editDirty = false;
            try { sessionStorage.setItem('lstToast', data.message || 'Berjaya disimpan.'); } catch (err) {}
            window.location.reload();
            return;
        }
        if (res.status === 422 && data.errors) {
            showEditErrors(Object.values(data.errors).flat());
        } else if (res.status === 403) {
            showEditErrors([data.message || 'Anda tidak dibenarkan mengemaskini aduan ini.']);
        } else if (res.status === 419) {
            showEditErrors(['Sesi telah tamat. Sila muat semula halaman dan log masuk semula.']);
        } else {
            showEditErrors(['Gagal menyimpan (kod ' + res.status + '). Cuba lagi.']);
        }
    })
    .catch(() => showEditErrors(['Tiada sambungan ke pelayan. Semak internet dan cuba lagi.']))
    .finally(() => { btn.disabled = false; btn.textContent = 'Simpan Perubahan'; });

    return false;
}

document.getElementById('editInfoForm').addEventListener('input', () => { editDirty = true; });
// inputs live outside the form element (form="editInfoForm"), so listen on the popup too
modalBox().addEventListener('input', e => { if (e.target.matches('.lst-input')) editDirty = true; });

// show "saved" after the page reloads
try {
    const msg = sessionStorage.getItem('lstToast');
    if (msg) {
        sessionStorage.removeItem('lstToast');
        const t = document.getElementById('lstToast');
        t.textContent = msg; t.hidden = false;
        setTimeout(() => { t.hidden = true; }, 3500);
    }
} catch (err) {}

// 1. Handles the main header checkbox (Check/Uncheck all rows)
function toggleAll(masterCheckbox) {
    const rowCheckboxes = document.querySelectorAll('.row-check');

    rowCheckboxes.forEach(checkbox => {
        checkbox.checked = masterCheckbox.checked;
    });

    updateDelete();
}

// 2. Checks if any checkbox is active and updates the "Padam" button status
function updateDelete() {
    const rowCheckboxes = document.querySelectorAll('.row-check');
    const deleteBtn = document.getElementById('deleteBtn');
    const deleteInputsContainer = document.getElementById('deleteInputs');

    deleteInputsContainer.innerHTML = '';

    let anyChecked = false;

    rowCheckboxes.forEach(checkbox => {
        if (checkbox.checked) {
            anyChecked = true;

            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'ids[]';
            hiddenInput.value = checkbox.value;
            deleteInputsContainer.appendChild(hiddenInput);
        }
    });

    deleteBtn.disabled = !anyChecked;

    // selection bar: shown only while something is ticked
    const count = deleteInputsContainer.children.length;
    document.getElementById('selCount').textContent = count;
    document.getElementById('selBar').classList.toggle('is-on', anyChecked);

    const all = document.getElementById('checkAll');
    all.checked = rowCheckboxes.length > 0 && count === rowCheckboxes.length;
    all.indeterminate = count > 0 && count < rowCheckboxes.length;
}

function clearSelection() {
    document.querySelectorAll('.row-check').forEach(c => c.checked = false);
    updateDelete();
}

// Click anywhere on a row to open it (ticking a box or pressing a button still works on its own)
document.querySelectorAll('tr.row-link').forEach(row => {
    row.addEventListener('click', e => {
        if (e.target.closest('input, button, a, label')) return;
        const btn = row.querySelector('.js-view');
        if (btn) btn.click();
    });
});

// Esc closes the popup
document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    if (isEditing()) cancelEdit(); else closeModal();
});

// 3. Handles clicking the actual "Padam" button
function submitDelete() {
    if (confirm("Adakah anda pasti mahu memadam item yang dipilih?")) {
        document.getElementById('deleteForm').submit();
    }
}
</script>

</body>
</html>