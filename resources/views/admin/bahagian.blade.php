<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urus Bahagian — Admin</title>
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
        .lst-search input[type=text], .lst-search select, .bhg-field input {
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

        .bhg-card { padding: 1.25rem 1.5rem; overflow: visible; }
        .bhg-card h2 { margin: 0; font-size: 1rem; font-weight: 700; color: var(--ink); }
        .bhg-card > p { margin: 4px 0 14px; font-size: 13px; color: var(--muted); }
        .bhg-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-start; }
        .bhg-field { flex: 1 1 260px; min-width: 0; }
        .bhg-field label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 5px; }
        .bhg-field input { width: 100%; }
        .bhg-form .lst-btn { margin-top: 23px; min-height: 40px; }
        .bhg-error { color: #b42318; font-size: 12px; margin-top: 4px; }
        .bhg-name { font-weight: 600; }
        .bhg-act { text-align: right; width: 1%; }
        .bhg-act .lst-btn { color: #b42318; }
        .bhg-act .lst-btn:hover { border-color: #b42318; color: #b42318; background: #fef3f2; }
    </style>
</head>
<body>

<x-header />

<x-navbar :breadcrumbs="[['label' => 'Portal Muat Naik', 'url' => '/admin/portal-upload'], ['label' => 'Urus Bahagian']]" />

<div class="dashboard-body">
<div class="mohon-page">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="lst-head">
        <div>
            <h1>Urus Bahagian / Unit</h1>
            <p>
                @if($bahagian->count() > 0)
                    Jumlah <strong>{{ $bahagian->count() }}</strong> bahagian
                @else
                    Tiada bahagian
                @endif
            </p>
        </div>
        <div class="lst-head-actions">
            <a href="/admin/portal-upload" class="lst-btn">Senarai Permohonan</a>
        </div>
    </div>

    <div class="lst-card bhg-card">
        <h2>Tambah Bahagian / Unit</h2>
        <p>Daftarkan bahagian dan emel penyelia untuk kelulusan permohonan.</p>
        <form method="POST" action="{{ route('admin.bahagian.store') }}" class="bhg-form">
            @csrf
            <div class="bhg-field">
                <label for="nama_bahagian">Nama Bahagian / Unit</label>
                <input type="text" id="nama_bahagian" name="nama_bahagian" value="{{ old('nama_bahagian') }}" placeholder="Cth: Bahagian ICT" required>
                @error('nama_bahagian')<div class="bhg-error">{{ $message }}</div>@enderror
            </div>
            <div class="bhg-field">
                <label for="email_supervisor">Emel Penyelia</label>
                <input type="email" id="email_supervisor" name="email_supervisor" value="{{ old('email_supervisor') }}" placeholder="penyelia@sarawak.gov.my" required>
                @error('email_supervisor')<div class="bhg-error">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="lst-btn lst-btn-primary">Tambah</button>
        </form>
    </div>

    @if($bahagian->count() > 0)
        <div class="lst-search">
            <input type="text" id="q" placeholder="Cari nama bahagian atau emel…" aria-label="Cari" oninput="filterRows()">
        </div>
    @endif

    <div class="lst-card">
        <div class="lst-wrap">
            <table class="lst-table">
                <thead>
                    <tr>
                        <th>Nama Bahagian / Unit</th>
                        <th>Emel Penyelia</th>
                        <th><span style="position:absolute;left:-9999px;">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($bahagian as $item)
                    <tr class="bhg-row">
                        <td class="bhg-name">{{ $item->nama_bahagian }}</td>
                        <td>{{ $item->email_supervisor }}</td>
                        <td class="bhg-act">
                            <form method="POST" action="{{ route('admin.bahagian.destroy', $item->id) }}" data-nama="{{ $item->nama_bahagian }}" onsubmit="return confirm('Padam bahagian &quot;' + this.dataset.nama + '&quot;?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="lst-btn">Padam</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="lst-empty">
                            <strong>Tiada bahagian didaftarkan</strong>
                            Tambah bahagian pertama menggunakan borang di atas.
                        </td>
                    </tr>
                @endforelse
                    <tr id="noMatch" hidden><td colspan="3" class="lst-empty"><strong>Tiada padanan ditemui</strong></td></tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

<x-footer />

<script>
function filterRows() {
    var q = document.getElementById('q').value.trim().toLowerCase();
    var shown = 0;
    document.querySelectorAll('.bhg-row').forEach(function(row) {
        var text = (row.cells[0].textContent + ' ' + row.cells[1].textContent).toLowerCase();
        row.hidden = !text.includes(q);
        if (!row.hidden) shown++;
    });
    document.getElementById('noMatch').hidden = shown > 0;
}
</script>

</body>
</html>
