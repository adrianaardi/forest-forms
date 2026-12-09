<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil — Admin</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <style>
        /* Page-only styles. Same colours as the dashboard, complaint list and accounts pages. */
        :root { --emerald: #0d3c26; --ink: #0f172a; --muted: #64748b; --line: #e8edf2; --soft: #f8fafc; }

        .prf-page { display: flex; flex-direction: column; gap: 1rem; max-width: 640px; margin: 0 auto; width: 100%; }
        .prf-page > * { flex-shrink: 0; }
        .prf-page * { box-sizing: border-box; }

        .prf-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
        .prf-head h1 { margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--ink); letter-spacing: -0.01em; }
        .prf-head p { margin: 4px 0 0; font-size: 13px; color: var(--muted); }

        .prf-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer; white-space: nowrap;
            font: inherit; font-size: 13px; font-weight: 600; padding: 8px 14px; border-radius: 8px; min-height: 38px;
            border: 1px solid var(--line); background: #fff; color: var(--ink); text-decoration: none;
        }
        .prf-btn:hover { border-color: var(--emerald); color: var(--emerald); }
        .prf-btn-primary { background: var(--emerald); border-color: var(--emerald); color: #fff; min-width: 190px; min-height: 44px; font-size: 14px; }
        .prf-btn-primary:hover { background: #0d4f32; border-color: #0d4f32; color: #fff; }
        .prf-btn:focus-visible, .prf-input:focus-visible { outline: 2px solid var(--emerald); outline-offset: 2px; }

        .prf-alert {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 10px;
            padding: 10px 14px; font-size: 14px; font-weight: 600;
        }
        .prf-alert button { background: none; border: 0; font-size: 20px; line-height: 1; cursor: pointer; color: inherit; padding: 0 4px; }
        .prf-errors { background: #fef3f2; border: 1px solid #fecdca; color: #7a271a; border-radius: 10px; padding: 12px 16px; font-size: 14px; }
        .prf-errors ul { margin: 6px 0 0 18px; padding: 0; }

        .prf-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 1px 3px rgba(15,23,42,0.05); }
        .prf-card-title {
            font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);
            padding: 1rem 1.5rem; border-bottom: 1px solid #f1f5f9;
        }
        .prf-card-body { padding: 1.5rem; }

        .prf-who { display: flex; align-items: center; gap: 16px; }
        .prf-avatar {
            width: 56px; height: 56px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
            background: #e6f1ea; color: var(--emerald); font-weight: 700; font-size: 22px;
        }
        .prf-who-text strong { display: block; font-size: 1.1rem; font-weight: 700; color: var(--ink); }
        .prf-who-text span { display: block; font-size: 14px; color: var(--muted); margin-top: 2px; word-break: break-all; }
        .prf-office {
            display: inline-block !important; margin-top: 8px !important; font-size: 12px !important; font-weight: 600;
            color: #475569 !important; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 99px; padding: 2px 11px;
        }

        .prf-form { display: flex; flex-direction: column; gap: 1.1rem; }
        .prf-field label { display: block; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
                           color: var(--muted); margin-bottom: 0.4rem; }
        .prf-input {
            width: 100%; font: inherit; font-size: 15px; color: var(--ink); background: #fff;
            border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; min-height: 46px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .prf-input:hover { border-color: #94a3b8; }
        .prf-input:focus, .prf-input:focus-visible { outline: none; border-color: var(--emerald); box-shadow: 0 0 0 3px rgba(13,60,38,0.14); }
        .prf-hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
        .prf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.1rem; }
        .prf-actions { display: flex; justify-content: flex-end; padding-top: 0.25rem; }

        @media (max-width: 600px) {
            .prf-row { grid-template-columns: 1fr; }
            .prf-head h1 { font-size: 1.3rem; }
            .prf-card-body { padding: 1.1rem; }
            .prf-btn-primary { width: 100%; }
        }
    </style>
</head>
<body>

<x-header />

<x-navbar :breadcrumbs="[['label' => 'Profil']]" />

@php
    $me = Auth::user();
    $isMainAdmin = $me->email === 'admin.aduan@sarawak.gov.my';
@endphp

<div class="dashboard-body">
<div class="prf-page">

    <div class="prf-head">
        <div>
            <h1>Profil Saya</h1>
            <p>Maklumat akaun dan kata laluan anda.</p>
        </div>
        @if($isMainAdmin)
            <a href="/admin/accounts" class="prf-btn">Urus Akaun &rarr;</a>
        @endif
    </div>

    @if(session('success'))
        <div class="prf-alert" role="status">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="prf-errors" role="alert">
            <strong>Kata laluan belum dikemaskini:</strong>
            <ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- Who you are (read only) --}}
    <div class="prf-card">
        <div class="prf-card-title">Maklumat Akaun</div>
        <div class="prf-card-body">
            <div class="prf-who">
                <span class="prf-avatar" aria-hidden="true">{{ strtoupper(mb_substr($me->name, 0, 1)) }}</span>
                <div class="prf-who-text">
                    <strong>{{ $me->name }}</strong>
                    <span>{{ $me->email }}</span>
                    @if($me->wilayah)
                        <span class="prf-office">{{ $me->wilayah->nama_wilayah }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Change password --}}
    <div class="prf-card">
        <div class="prf-card-title">Tukar Kata Laluan</div>
        <div class="prf-card-body">
            <form method="POST" action="{{ route('admin.profile.password') }}" class="prf-form">
                @csrf

                <div class="prf-field">
                    <label for="currentPassword">Kata Laluan Semasa</label>
                    <input class="prf-input" type="password" id="currentPassword" name="current_password" autocomplete="current-password" required>
                </div>

                <div class="prf-row">
                    <div class="prf-field">
                        <label for="newPassword">Kata Laluan Baharu</label>
                        <input class="prf-input" type="password" id="newPassword" name="password" placeholder="Minimum 8 aksara" autocomplete="new-password" required>
                    </div>
                    <div class="prf-field">
                        <label for="newPassword2">Sahkan Kata Laluan</label>
                        <input class="prf-input" type="password" id="newPassword2" name="password_confirmation" placeholder="Taip semula" autocomplete="new-password" required>
                    </div>
                </div>

                <div class="prf-actions">
                    <button type="submit" class="prf-btn prf-btn-primary">Kemaskini Kata Laluan</button>
                </div>
            </form>
        </div>
    </div>

</div>
</div>

<x-footer />

</body>
</html>
