<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urus Akaun — Admin</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <style>
        /* Page-only styles. Same colours as the dashboard and complaint list. */
        :root { --emerald: #0d3c26; --ink: #0f172a; --muted: #64748b; --line: #e8edf2; --soft: #f8fafc; }

        .acc-page { display: flex; flex-direction: column; gap: 1rem; }
        .acc-page > * { flex-shrink: 0; }
        .acc-page * { box-sizing: border-box; }

        /* Heading */
        .acc-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
        .acc-head h1 { margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--ink); letter-spacing: -0.01em; }
        .acc-head p { margin: 4px 0 0; font-size: 13px; color: var(--muted); }

        .acc-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer; white-space: nowrap;
            font: inherit; font-size: 13px; font-weight: 600; padding: 8px 14px; border-radius: 8px; min-height: 38px;
            border: 1px solid var(--line); background: #fff; color: var(--ink); text-decoration: none;
        }
        .acc-btn:hover { border-color: var(--emerald); color: var(--emerald); }
        .acc-btn-primary { background: var(--emerald); border-color: var(--emerald); color: #fff; }
        .acc-btn-primary:hover { background: #0d4f32; border-color: #0d4f32; color: #fff; }
        .acc-btn-danger { color: #b42318; }
        .acc-btn-danger:hover { border-color: #b42318; color: #b42318; background: #fef3f2; }
        .acc-btn:focus-visible, .acc-input:focus-visible { outline: 2px solid var(--emerald); outline-offset: 2px; }

        /* Messages */
        .acc-alert {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            border: 1px solid; border-radius: 10px; padding: 10px 14px; font-size: 14px; font-weight: 600;
        }
        .acc-alert-ok  { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .acc-alert-err { background: #fef3f2; border-color: #fecdca; color: #7a271a; }
        .acc-alert button { background: none; border: 0; font-size: 20px; line-height: 1; cursor: pointer; color: inherit; padding: 0 4px; }

        /* Table */
        .acc-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; overflow: hidden;
                    box-shadow: 0 1px 3px rgba(15,23,42,0.05); }
        .acc-wrap { overflow-x: auto; }
        .acc-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .acc-table th {
            text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;
            color: var(--muted); background: var(--soft); padding: 10px 16px; border-bottom: 1px solid var(--line); white-space: nowrap;
        }
        .acc-table td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: var(--ink); }
        .acc-table tbody tr:last-child td { border-bottom: 0; }
        .acc-table tbody tr:hover { background: #f8fbf9; }

        .acc-who { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .acc-avatar {
            width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
            background: #e6f1ea; color: var(--emerald); font-weight: 700; font-size: 14px;
        }
        .acc-who strong { display: block; font-weight: 600; }
        .acc-who span.acc-email { display: block; font-size: 12px; color: var(--muted); margin-top: 2px; }
        .acc-you {
            display: inline-block; margin-left: 6px; font-size: 11px; font-weight: 600; color: #065f46;
            background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 99px; padding: 1px 8px; vertical-align: middle;
        }
        .acc-role {
            display: inline-flex; align-items: center; font-size: 12px; font-weight: 600; padding: 3px 11px;
            border-radius: 99px; border: 1px solid; white-space: nowrap;
        }
        .acc-role-main { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .acc-role-sub  { background: #f1f5f9; border-color: #e2e8f0; color: #475569; }
        .acc-office-sm { display: none; font-size: 12px; color: var(--muted); margin-top: 2px; }
        .acc-date { white-space: nowrap; font-variant-numeric: tabular-nums; color: var(--muted); }
        .acc-actions { display: flex; gap: 8px; justify-content: flex-end; }
        .acc-actions form { margin: 0; }

        /* Popups (add + edit) */
        #addAccountModal .ticket-modal, #editAccountModal .ticket-modal { width: 94%; max-width: 560px; }
        .acc-modal-body { padding: 1.5rem 1.75rem 1.75rem; display: flex; flex-direction: column; gap: 1.1rem; }
        .acc-modal-body .acc-intro { margin: 0; font-size: 13px; color: var(--muted); }
        .acc-field label { display: block; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
                           color: var(--muted); margin-bottom: 0.4rem; }
        .acc-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem; }
        .acc-input {
            width: 100%; font: inherit; font-size: 15px; color: var(--ink); background: #fff;
            border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; min-height: 46px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .acc-input:hover { border-color: #94a3b8; }
        .acc-input:focus, .acc-input:focus-visible { outline: none; border-color: var(--emerald); box-shadow: 0 0 0 3px rgba(13,60,38,0.14); }
        .acc-hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
        .acc-errors { background: #fef3f2; border: 1px solid #fecdca; color: #7a271a; border-radius: 10px; padding: 12px 16px; font-size: 14px; }
        .acc-errors ul { margin: 6px 0 0 18px; padding: 0; }
        .acc-modal-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 0.25rem; }
        .acc-modal-actions .acc-btn-primary { min-width: 140px; }

        /* Notifikasi Aduan ICT */
        .acc-section-gap { margin-top: 1.25rem; }
        .acc-head h2 { margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--ink); letter-spacing: -0.01em; }
        .acc-chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .acc-chip { font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 99px; background: #e6f1ea; color: var(--emerald); white-space: nowrap; }
        .acc-pill { font: inherit; font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 99px; border: 1px solid; cursor: pointer; white-space: nowrap; }
        .acc-pill-on  { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .acc-pill-off { background: #f1f5f9; border-color: #e2e8f0; color: #64748b; }
        .acc-empty { padding: 28px 16px; text-align: center; color: var(--muted); font-size: 14px; }
        #notifAddModal .ticket-modal, #notifEditModal .ticket-modal { width: 94%; max-width: 560px; }
        .acc-cats { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .acc-field label.acc-cat {
            display: flex; align-items: center; gap: 8px; margin: 0; cursor: pointer;
            font-size: 14px; font-weight: 500; letter-spacing: 0; text-transform: none; color: var(--ink);
            border: 1px solid #cbd5e1; border-radius: 10px; padding: 9px 12px; background: #fff;
        }
        .acc-field label.acc-cat:hover { border-color: #94a3b8; }
        .acc-field label.acc-cat:has(input:checked) { border-color: var(--emerald); background: #f3f8f5; }
        .acc-cat input { width: 16px; height: 16px; accent-color: var(--emerald); flex-shrink: 0; }
        .acc-linkbtn { background: none; border: 0; padding: 0; margin-top: 8px; font: inherit; font-size: 12px; font-weight: 600; color: var(--emerald); cursor: pointer; text-decoration: underline; }

        @media (max-width: 700px) {
            .acc-cats { grid-template-columns: 1fr; }
            .acc-head h1 { font-size: 1.3rem; }
            .acc-hide-sm { display: none; }
            .acc-office-sm { display: block; }
            .acc-table td, .acc-table th { padding-left: 12px; padding-right: 12px; }
            .acc-actions { flex-direction: column; align-items: stretch; gap: 6px; }
            .acc-avatar { display: none; }
            .acc-row { grid-template-columns: 1fr; }
            .acc-modal-body { padding: 1.1rem 1rem 1.25rem; }
        }
    </style>
</head>
<body>

<x-header />

<x-navbar :breadcrumbs="[['label' => 'Aduan ICT', 'url' => '/admin/ict-aduan'], ['label' => 'Urus Akaun']]" />

@php
    $formKind = old('_form');                     // 'add' or 'edit' when a form came back with errors
    $oldErrors = $errors->all();
@endphp

<div class="dashboard-body">
<div class="acc-page">

    {{-- Heading --}}
    <div class="acc-head">
        <div>
            <h1>Urus Akaun</h1>
            <p><strong>{{ $accounts->count() }}</strong> akaun berdaftar</p>
        </div>
        <button type="button" class="acc-btn acc-btn-primary" onclick="openAddAccount()">+ Tambah Akaun</button>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="acc-alert acc-alert-ok" role="status">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if($errors->has('delete'))
        <div class="acc-alert acc-alert-err" role="alert">
            <span>{{ $errors->first('delete') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
        </div>
    @endif

    {{-- Accounts list --}}
    <div class="acc-card">
        <div class="acc-wrap">
            <table class="acc-table">
                <thead>
                    <tr>
                        <th>Akaun</th>
                        <th class="acc-hide-sm">Pejabat</th>
                        <th class="acc-hide-sm">Peranan</th>
                        <th class="acc-hide-sm">Tarikh Daftar</th>
                        <th><span style="position:absolute;left:-9999px;">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($accounts as $account)
                    <tr>
                        <td>
                            <div class="acc-who">
                                <span class="acc-avatar" aria-hidden="true">{{ strtoupper(mb_substr($account->name, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $account->name }}@if($account->id === Auth::id())<span class="acc-you">anda</span>@endif</strong>
                                    <span class="acc-email">{{ $account->email }}</span>
                                    <span class="acc-office-sm">{{ $account->wilayah->nama_wilayah ?? '-' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="acc-hide-sm">{{ $account->wilayah->nama_wilayah ?? '-' }}</td>
                        <td class="acc-hide-sm">
                            @if($account->role === 'admin')
                                <span class="acc-role acc-role-main">Admin Utama</span>
                            @else
                                <span class="acc-role acc-role-sub">Admin Wilayah</span>
                            @endif
                        </td>
                        <td class="acc-date acc-hide-sm">{{ \Carbon\Carbon::parse($account->created_at)->format('d/m/Y') }}</td>
                        <td>
                            <div class="acc-actions">
                                <button
                                    type="button"
                                    class="acc-btn"
                                    onclick="openEditAccount(this)"
                                    data-id="{{ $account->id }}"
                                    data-name="{{ $account->name }}"
                                    data-email="{{ $account->email }}"
                                    data-wilayah-id="{{ $account->wilayah_id }}">
                                    Edit
                                </button>

                                @if($account->id !== Auth::id())
                                    <form method="POST" action="{{ route('admin.accounts.destroy', $account->id) }}" onsubmit="return confirm('Padam akaun {{ $account->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="acc-btn acc-btn-danger">Padam</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Notifikasi Aduan ICT: who is emailed for which kategori masalah --}}
    <div class="acc-head acc-section-gap">
        <div>
            <h2>Notifikasi Aduan ICT</h2>
            <p>Hantar emel kepada penerima tertentu apabila aduan dalam kategori yang dipilih dihantar. Satu emel boleh memantau satu atau beberapa kategori.</p>
        </div>
        <button type="button" class="acc-btn acc-btn-primary" onclick="openAddNotif()">+ Tambah Penerima</button>
    </div>

    @if($errors->has('notif'))
        <div class="acc-alert acc-alert-err" role="alert">
            <span>{{ $errors->first('notif') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <div class="acc-card">
        @if($recipients->isEmpty())
            <div class="acc-empty">Belum ada penerima notifikasi. Klik &ldquo;+ Tambah Penerima&rdquo; untuk mula.</div>
        @else
        <div class="acc-wrap">
            <table class="acc-table">
                <thead>
                    <tr>
                        <th>Penerima</th>
                        <th>Kategori Dipantau</th>
                        <th>Status</th>
                        <th><span style="position:absolute;left:-9999px;">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($recipients as $r)
                    <tr>
                        <td>
                            <div class="acc-who">
                                <span class="acc-avatar" aria-hidden="true">{{ strtoupper(mb_substr($r->nama, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $r->nama }}</strong>
                                    <span class="acc-email">{{ $r->emel }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="acc-chips">
                                @foreach($r->kategoriLabels() as $label)
                                    <span class="acc-chip">{{ $label }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.accounts.notifikasi.toggle', $r->id) }}" style="margin:0;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="acc-pill {{ $r->is_active ? 'acc-pill-on' : 'acc-pill-off' }}" title="Klik untuk tukar">
                                    {{ $r->is_active ? 'Aktif' : 'Dihentikan' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="acc-actions">
                                <form method="POST" action="{{ route('admin.accounts.notifikasi.test', $r->id) }}" onsubmit="return confirm('Hantar emel ujian ke {{ $r->emel }}?')">
                                    @csrf
                                    <button type="submit" class="acc-btn">Hantar Ujian</button>
                                </form>
                                <button
                                    type="button"
                                    class="acc-btn"
                                    onclick="openEditNotif(this)"
                                    data-id="{{ $r->id }}"
                                    data-nama="{{ $r->nama }}"
                                    data-emel="{{ $r->emel }}"
                                    data-kategori="{{ json_encode($r->kategori) }}">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.accounts.notifikasi.destroy', $r->id) }}" onsubmit="return confirm('Padam penerima {{ $r->emel }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="acc-btn acc-btn-danger">Padam</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
</div>

<x-footer />

{{-- Add account popup --}}
<div class="ticket-modal-overlay" id="addAccountModal" onclick="closeOnOverlay(event, 'addAccountModal')">
    <div class="ticket-modal" role="dialog" aria-modal="true" aria-labelledby="addAccountTitle">
        <div class="ticket-modal-header">
            <h3 id="addAccountTitle">Tambah Akaun Baharu</h3>
            <button type="button" class="ticket-modal-close" onclick="closeModal('addAccountModal')" aria-label="Tutup">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.accounts.store') }}" class="acc-modal-body">
            @csrf
            <input type="hidden" name="_form" value="add">

            @if($formKind === 'add' && $oldErrors)
                <div class="acc-errors" role="alert">
                    <strong>Akaun belum ditambah:</strong>
                    <ul>@foreach($oldErrors as $message)<li>{{ $message }}</li>@endforeach</ul>
                </div>
            @endif

            <p class="acc-intro">Cipta akaun admin wilayah baharu. Akaun ini hanya boleh melihat aduan pejabatnya sendiri.</p>

            <div class="acc-field">
                <label for="addName">Nama</label>
                <input class="acc-input" type="text" id="addName" name="name" value="{{ $formKind === 'add' ? old('name') : '' }}" placeholder="Nama penuh" required>
            </div>

            <div class="acc-field">
                <label for="addEmail">Email</label>
                <input class="acc-input" type="email" id="addEmail" name="email" value="{{ $formKind === 'add' ? old('email') : '' }}" placeholder="aduan.wilayahname@sarawak.gov.my" required>
            </div>

            <div class="acc-field">
                <label for="addWilayah">Pejabat</label>
                <select class="acc-input" id="addWilayah" name="wilayah_id" required>
                    <option value="">-- Pilih Pejabat --</option>
                    @foreach($wilayahs as $wilayah)
                        <option value="{{ $wilayah->id }}" {{ $formKind === 'add' && (string) old('wilayah_id') === (string) $wilayah->id ? 'selected' : '' }}>{{ $wilayah->nama_wilayah }}</option>
                    @endforeach
                </select>
            </div>

            <div class="acc-row">
                <div class="acc-field">
                    <label for="addPassword">Kata Laluan</label>
                    <input class="acc-input" type="password" id="addPassword" name="password" placeholder="Minimum 8 aksara" autocomplete="new-password" required>
                </div>
                <div class="acc-field">
                    <label for="addPassword2">Sahkan Kata Laluan</label>
                    <input class="acc-input" type="password" id="addPassword2" name="password_confirmation" placeholder="Taip semula" autocomplete="new-password" required>
                </div>
            </div>

            <div class="acc-modal-actions">
                <button type="button" class="acc-btn" onclick="closeModal('addAccountModal')">Batal</button>
                <button type="submit" class="acc-btn acc-btn-primary">Tambah Akaun</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit account popup --}}
<div class="ticket-modal-overlay" id="editAccountModal" onclick="closeOnOverlay(event, 'editAccountModal')">
    <div class="ticket-modal" role="dialog" aria-modal="true" aria-labelledby="editAccountTitle">
        <div class="ticket-modal-header">
            <h3 id="editAccountTitle">Kemaskini Akaun</h3>
            <button type="button" class="ticket-modal-close" onclick="closeModal('editAccountModal')" aria-label="Tutup">&times;</button>
        </div>

        <form id="editAccountForm" method="POST" class="acc-modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit">
            <input type="hidden" name="_edit_id" id="editAccountId" value="">

            @if($formKind === 'edit' && $oldErrors)
                <div class="acc-errors" role="alert">
                    <strong>Perubahan belum disimpan:</strong>
                    <ul>@foreach($oldErrors as $message)<li>{{ $message }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="acc-field">
                <label for="editAccountName">Nama</label>
                <input class="acc-input" type="text" name="name" id="editAccountName" required>
            </div>

            <div class="acc-field">
                <label for="editAccountEmail">Email</label>
                <input class="acc-input" type="email" name="email" id="editAccountEmail" required>
            </div>

            <div class="acc-field">
                <label for="editAccountWilayah">Pejabat</label>
                <select class="acc-input" name="wilayah_id" id="editAccountWilayah" required>
                    <option value="">-- Pilih Pejabat --</option>
                    @foreach($wilayahs as $wilayah)
                        <option value="{{ $wilayah->id }}">{{ $wilayah->nama_wilayah }}</option>
                    @endforeach
                </select>
            </div>

            <div class="acc-row">
                <div class="acc-field">
                    <label for="editPassword">Kata Laluan Baharu</label>
                    <input class="acc-input" type="password" id="editPassword" name="password" placeholder="Kosongkan jika tiada perubahan" autocomplete="new-password">
                </div>
                <div class="acc-field">
                    <label for="editPassword2">Sahkan Kata Laluan</label>
                    <input class="acc-input" type="password" id="editPassword2" name="password_confirmation" placeholder="Taip semula jika ditukar" autocomplete="new-password">
                </div>
            </div>

            <div class="acc-modal-actions">
                <button type="button" class="acc-btn" onclick="closeModal('editAccountModal')">Batal</button>
                <button type="submit" class="acc-btn acc-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Tambah Penerima Notifikasi popup --}}
<div class="ticket-modal-overlay" id="notifAddModal" onclick="closeOnOverlay(event, 'notifAddModal')">
    <div class="ticket-modal" role="dialog" aria-modal="true" aria-labelledby="notifAddModalTitle">
        <div class="ticket-modal-header">
            <h3 id="notifAddModalTitle">Tambah Penerima Notifikasi</h3>
            <button type="button" class="ticket-modal-close" onclick="closeModal('notifAddModal')" aria-label="Tutup">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.accounts.notifikasi.store') }}" class="acc-modal-body">
            @csrf
            <input type="hidden" name="_form" value="notif-add">

            @if($formKind === 'notif-add' && $oldErrors)
                <div class="acc-errors" role="alert">
                    <strong>Perubahan belum disimpan:</strong>
                    <ul>@foreach($oldErrors as $message)<li>{{ $message }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="acc-field">
                <label for="notifAddModalNama">Nama Penerima</label>
                <input class="acc-input" type="text" id="notifAddModalNama" name="nama" value="{{ $formKind === 'notif-add' ? old('nama') : '' }}" placeholder="Nama penuh" required>
            </div>

            <div class="acc-field">
                <label for="notifAddModalEmel">Emel</label>
                <input class="acc-input" type="email" id="notifAddModalEmel" name="emel" value="{{ $formKind === 'notif-add' ? old('emel') : '' }}" placeholder="nama@sarawak.gov.my" required>
                <p class="acc-hint">Emel kerajaan (.sarawak.gov.my) dibenarkan. Satu emel hanya didaftarkan sekali.</p>
            </div>

            <div class="acc-field">
                <label>Kategori Masalah</label>
                <div class="acc-cats">
                    @foreach($kategoriOptions as $key => $label)
                        <label class="acc-cat">
                            <input type="checkbox" name="kategori[]" value="{{ $key }}" {{ $formKind === 'notif-add' && in_array($key, (array) old('kategori', []), true) ? 'checked' : '' }}>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="button" class="acc-linkbtn" onclick="toggleAllCats('notifAddModal')">Pilih semua / kosongkan</button>
            </div>

            <div class="acc-modal-actions">
                <button type="button" class="acc-btn" onclick="closeModal('notifAddModal')">Batal</button>
                <button type="submit" class="acc-btn acc-btn-primary">Tambah Penerima</button>
            </div>
        </form>
    </div>
</div>

{{-- Kemaskini Penerima popup --}}
<div class="ticket-modal-overlay" id="notifEditModal" onclick="closeOnOverlay(event, 'notifEditModal')">
    <div class="ticket-modal" role="dialog" aria-modal="true" aria-labelledby="notifEditModalTitle">
        <div class="ticket-modal-header">
            <h3 id="notifEditModalTitle">Kemaskini Penerima</h3>
            <button type="button" class="ticket-modal-close" onclick="closeModal('notifEditModal')" aria-label="Tutup">&times;</button>
        </div>

        <form id="notifEditForm" method="POST" class="acc-modal-body">
            @csrf
            @method('PUT')
            <input type="hidden" name="_edit_id" id="notifEditId" value="">
            <input type="hidden" name="_form" value="notif-edit">

            @if($formKind === 'notif-edit' && $oldErrors)
                <div class="acc-errors" role="alert">
                    <strong>Perubahan belum disimpan:</strong>
                    <ul>@foreach($oldErrors as $message)<li>{{ $message }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="acc-field">
                <label for="notifEditModalNama">Nama Penerima</label>
                <input class="acc-input" type="text" id="notifEditModalNama" name="nama"  placeholder="Nama penuh" required>
            </div>

            <div class="acc-field">
                <label for="notifEditModalEmel">Emel</label>
                <input class="acc-input" type="email" id="notifEditModalEmel" name="emel"  placeholder="nama@sarawak.gov.my" required>
                <p class="acc-hint">Emel kerajaan (.sarawak.gov.my) dibenarkan. Satu emel hanya didaftarkan sekali.</p>
            </div>

            <div class="acc-field">
                <label>Kategori Masalah</label>
                <div class="acc-cats">
                    @foreach($kategoriOptions as $key => $label)
                        <label class="acc-cat">
                            <input type="checkbox" name="kategori[]" value="{{ $key }}" {{ $formKind === 'notif-edit' && in_array($key, (array) old('kategori', []), true) ? 'checked' : '' }}>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="button" class="acc-linkbtn" onclick="toggleAllCats('notifEditModal')">Pilih semua / kosongkan</button>
            </div>

            <div class="acc-modal-actions">
                <button type="button" class="acc-btn" onclick="closeModal('notifEditModal')">Batal</button>
                <button type="submit" class="acc-btn acc-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id, focusId) {
    document.getElementById(id).classList.add('active');
    const el = document.getElementById(focusId);
    if (el) setTimeout(() => el.focus(), 50);
}

function closeModal(id) {
    document.getElementById(id).classList.remove('active');
}

function closeOnOverlay(event, id) {
    if (event.target === document.getElementById(id)) closeModal(id);
}

function openAddAccount() {
    openModal('addAccountModal', 'addName');
}

function openEditAccount(button) {
    const d = button.dataset;

    document.getElementById('editAccountForm').action = `/admin/accounts/${d.id}`;
    document.getElementById('editAccountId').value = d.id || '';
    document.getElementById('editAccountName').value = d.name || '';
    document.getElementById('editAccountEmail').value = d.email || '';
    document.getElementById('editAccountWilayah').value = d.wilayahId || '';
    document.getElementById('editPassword').value = '';
    document.getElementById('editPassword2').value = '';

    openModal('editAccountModal', 'editAccountName');
}

function openAddNotif() {
    openModal('notifAddModal', 'notifAddModalNama');
}

function openEditNotif(button) {
    const d = button.dataset;
    let selected = [];
    try { selected = JSON.parse(d.kategori || '[]'); } catch (e) { selected = []; }

    document.getElementById('notifEditForm').action = `/admin/accounts/notifikasi/${d.id}`;
    document.getElementById('notifEditId').value = d.id || '';
    document.getElementById('notifEditModalNama').value = d.nama || '';
    document.getElementById('notifEditModalEmel').value = d.emel || '';
    document.querySelectorAll('#notifEditModal input[name="kategori[]"]').forEach(cb => {
        cb.checked = selected.includes(cb.value);
    });

    openModal('notifEditModal', 'notifEditModalNama');
}

// "Pilih semua / kosongkan": tick everything, or clear everything if all are already ticked
function toggleAllCats(modalId) {
    const boxes = document.querySelectorAll(`#${modalId} input[name="kategori[]"]`);
    const allOn = Array.from(boxes).every(cb => cb.checked);
    boxes.forEach(cb => { cb.checked = !allOn; });
}

document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    closeModal('addAccountModal');
    closeModal('editAccountModal');
    closeModal('notifAddModal');
    closeModal('notifEditModal');
});

// A form that came back with errors reopens, so nothing typed is lost
@if($formKind === 'add' && $oldErrors)
    openAddAccount();
@elseif($formKind === 'edit' && $oldErrors)
    openEditAccount({ dataset: {
        id: @json(old('_edit_id')),
        name: @json(old('name')),
        email: @json(old('email')),
        wilayahId: @json(old('wilayah_id'))
    } });
@elseif($formKind === 'notif-add' && $oldErrors)
    openAddNotif();
@elseif($formKind === 'notif-edit' && $oldErrors)
    openEditNotif({ dataset: {
        id: @json(old('_edit_id')),
        nama: @json(old('nama')),
        emel: @json(old('emel')),
        kategori: @json(json_encode(array_values((array) old('kategori', []))))
    } });
@endif
</script>

</body>
</html>
