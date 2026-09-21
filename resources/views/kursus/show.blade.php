<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kursus->tajuk }} - Katalog Kursus</title>
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus', 'url' => route('kursus.index')], ['label' => $kursus->tajuk]]" />

<div class="catalog-shell">
    @if(session('success'))
        <div class="alert alert-success catalog-note-card">{{ session('success') }}</div>
    @endif

    @if(session('info'))
        <div class="alert alert-info catalog-note-card">{{ session('info') }}</div>
    @endif

    <!-- Header Tajuk & Kod Kursus -->
    <div class="course-view-header">
        <h1>{{ $kursus->tajuk }}</h1>
        <span class="course-scope {{ $kursus->is_dalam_sarawak ? '' : 'outside' }}">
            {{ $kursus->is_dalam_sarawak ? 'Di Dalam Sarawak' : 'Di Luar Sarawak' }}
        </span>
    </div>

    <div class="dashboard-split">
        <!-- Kolom Kiri: Kandungan Utama Kursus -->
        <div class="dashboard-left-column">
            <div class="form-card">
                
                <!-- Poster Kursus -->
                <div class="course-poster course-poster-large">
                    @php
                            $today = \Carbon\Carbon::now()->startOfDay();
                            $tarikhBuka = $kursus->tarikh_buka_permohonan ? \Carbon\Carbon::parse($kursus->tarikh_buka_permohonan)->startOfDay() : null;
                            $tarikhTutup = $kursus->tarikh_tutup_permohonan ? \Carbon\Carbon::parse($kursus->tarikh_tutup_permohonan)->endOfDay() : null;
                            $tarikhTamat = $kursus->tarikh_tamat ? \Carbon\Carbon::parse($kursus->tarikh_tamat)->endOfDay() : null;

                            // 1. Course has already ended
                            if ($tarikhTamat && $today->gt($tarikhTamat)) {
                                $statusPendaftaran = 'Kursus: Tutup';
                                $badgeClass = 'badge-rejected'; // red badge
                            } 
                            // 2. Registration not yet open
                            elseif ($tarikhBuka && $today->lt($tarikhBuka)) {
                                $statusPendaftaran = 'Permohonan: Belum Dibuka';
                                $badgeClass = 'badge-kiv'; // secondary badge
                            } 
                            // 3. Registration deadline passed
                            elseif ($tarikhTutup && $today->gt($tarikhTutup)) {
                                $statusPendaftaran = 'Permohonan: Tutup';
                                $badgeClass = 'badge-rejected'; // red badge
                            } 
                            // 4. Currently open
                            else {
                                $statusPendaftaran = 'Permohonan: Buka';
                                $badgeClass = 'badge-done'; // green badge
                            }
                        @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ $statusPendaftaran }}
                    </span>
                    @if($kursus->poster_path)
                        <img src="{{ asset('storage/' . $kursus->poster_path) }}" alt="Poster {{ $kursus->tajuk }}">
                    @else
                        <div class="course-poster-placeholder">📘</div>
                    @endif
                </div>

                <!-- Ringkasan Kursus -->
                @if($kursus->ringkasan)
                    <div class="form-section">
                        <div class="section-label">Ringkasan Kursus</div>
                        <p>{{ $kursus->ringkasan }}</p>
                    </div>
                @endif

                <!-- Sinopsis Kursus -->
                @if($kursus->sinopsis)
                    <div class="form-section">
                        <div class="section-label">Sinopsis Kursus</div>
                        <p>{{ $kursus->sinopsis }}</p>
                    </div>
                @endif

                <!-- Objektif Kursus -->
                @if(!empty($kursus->objektif))
                    <div class="form-section">
                        <div class="section-label">Objektif Kursus</div>
                        <ol class="course-view-list">
                            @foreach($kursus->objektif as $objektif)
                                <li>{{ $objektif }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                <!-- Syarat Tambahan -->
                @if($kursus->syarat_tambahan)
                    <div class="form-section">
                        <div class="section-label">Syarat Tambahan</div>
                        <p>{{ $kursus->syarat_tambahan }}</p>
                    </div>
                @endif

                <!-- Modul / Topik Kursus -->
                @if(!empty($kursus->modules))
                    <div class="form-section">
                        <div class="section-label">Modul / Topik Kursus</div>
                        @foreach($kursus->modules as $hari)
                            <div class="course-module-day">
                                <div class="course-module-day-title">
                                    <strong>{{ data_get($hari, 'hari') }}</strong> 
                                    @if(data_get($hari, 'tarikh')) &middot; {{ data_get($hari, 'tarikh') }} @endif
                                </div>
                                @if(is_array(data_get($hari, 'sessions')) && count(data_get($hari, 'sessions')) > 0)
                                    <table class="app-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 30%;">Masa / Sesi</th>
                                                <th>Topik</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($hari['sessions'] as $session)
                                                <tr>
                                                    <td>{{ data_get($session, 'masa') }}</td>
                                                    <td>{{ data_get($session, 'topik') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Butiran Ringkas & Penyelaras -->
        <div class="dashboard-right-column">

            @if($kursus->kod_kursus)
            <div class="form-card">
                <div class="form-section">
                    <div class="section-label">Butiran Kursus</div>
                    <ul class="course-meta-list" style="list-style: none; padding-left: 0;">
                        <li><strong>Kod Kursus:</strong> {{ $kursus->kod_kursus }}</li>
                    </ul>
                </div>
            </div>
            @endif


            <!-- Maklumat & Tarikh Kursus -->
            <div class="form-card">
                <div class="form-section">
                    <div class="section-label">Maklumat & Tarikh</div>
                    <div class="course-meta-list">
                        <div class="course-meta-item">
                            <span>🏛️</span>
                            <div><strong>Penganjur:</strong> {{ $kursus->penganjur }}</div>
                        </div>
                        <div class="course-meta-item">
                            <span>📍</span>
                            <div><strong>Lokasi:</strong> {{ $kursus->lokasi }}</div>
                        </div>
                        <div class="course-meta-item">
                            <span>🗓️</span>
                            <div><strong>Tarikh Kursus:</strong> {{ optional($kursus->tarikh_mula)->format('d M Y') }} — {{ optional($kursus->tarikh_tamat)->format('d M Y') }}</div>
                        </div>
                        @if($kursus->tarikh_buka_permohonan)
                            <div class="course-meta-item">
                                <span>📂</span>
                                <div><strong>Buka Permohonan:</strong> {{ optional($kursus->tarikh_buka_permohonan)->format('d M Y') }}</div>
                            </div>
                        @endif
                        @if($kursus->tarikh_tutup_permohonan)
                            <div class="course-meta-item">
                                <span>⏳</span>
                                <div><strong>Tutup Permohonan:</strong> {{ optional($kursus->tarikh_tutup_permohonan)->format('d M Y') }}</div>
                            </div>
                        @endif
                        <div class="course-meta-item">
                            <span>👥</span>
                            <div><strong>Jumlah Tempat:</strong> {{ $kursus->jumlah_tempat }} tempat</div>
                        </div>
                        <div class="course-meta-item">
                            <span>💳</span>
                            <div><strong>Yuran:</strong> {{ $kursus->yuran !== null && $kursus->yuran > 0 ? 'RM ' . number_format((float) $kursus->yuran, 2) : '' }}</div>
                        </div>
                    </div>
                </div>

                <div class="form-footer" style="justify-content:center;">
                    @if($statusPendaftaran === 'Permohonan: Belum Dibuka')
                                <button type="button" class="course-action-btn" disabled>Permohonan Belum Dibuka</button>
                            @elseif($statusPendaftaran === 'Permohonan: Tutup')
                                <button type="button" class="course-action-btn" disabled>Permohonan Telah Ditutup</button>
                            @elseif($statusPendaftaran === 'Kursus: Tutup')
                                <button type="button" class="course-action-btn" disabled>Kursus Telah Tamat</button>
                            @else
                                @auth('booking_user')
                                    @if($hasApplied->contains($kursus->id))
                                        <button type="button" class="course-action-btn" disabled>Permohonan dihantar</button>
                                    @else
                                        <button type="button" class="course-action-btn" onclick="openApplyModal({{ $kursus->id }}, @js($kursus->tajuk))">Mohon Sekarang</button>
                                    @endif
                                @else
                                    <button type="button" class="course-action-btn" onclick="openModal('loginModal')">Mohon Sekarang</button>
                                @endauth
                            @endif
                </div>

                <!-- Tindakan Admin -->
                @if($bookingUser?->is_kursusadmin)
                    <div class="form-footer course-admin-actions">
                        <a href="{{ route('kursus.subadmin.edit', $kursus) }}" class="btn-back">✏️ Edit Kursus</a>
                        <a href="{{ route('kursus.subadmin.approved-list', $kursus) }}" class="btn-back">📋 Senarai Diluluskan</a>
                    </div>
                @endif
            </div>

            <!-- Maklumat Anjuran (Bahagian, Jabatan, Kementerian) -->
            @if($kursus->anjuran_bahagian || $kursus->anjuran_jabatan || $kursus->anjuran_kementerian)
                <div class="form-card">
                    <div class="form-section">
                        <div class="section-label">Maklumat Anjuran</div>
                        <ul class="course-meta-list" style="list-style: none; padding-left: 0;">
                            @if($kursus->anjuran_bahagian)
                                <li><strong>Bahagian:</strong> {{ $kursus->anjuran_bahagian }}</li>
                            @endif
                            @if($kursus->anjuran_jabatan)
                                <li><strong>Jabatan:</strong> {{ $kursus->anjuran_jabatan }}</li>
                            @endif
                            @if($kursus->anjuran_kementerian)
                                <li><strong>Kementerian:</strong> {{ $kursus->anjuran_kementerian }}</li>
                            @endif
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Penyelaras Program -->
            @if(!empty($kursus->coordinators))
                <div class="form-card">
                    <div class="form-section">
                        <div class="section-label">Penyelaras Program</div>
                        @foreach($kursus->coordinators as $coordinator)
                            <div class="course-coordinator">
                                <strong>{{ data_get($coordinator, 'name') }}</strong>
                                @if(data_get($coordinator, 'phone'))
                                    <div>📞 {{ data_get($coordinator, 'phone') }}</div>
                                @endif
                                @if(data_get($coordinator, 'email'))
                                    <div>✉️ {{ data_get($coordinator, 'email') }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Butiran Maklumat Tambahan -->
            <div class="form-card">
                <div class="form-section">
                    <div class="section-label">Butiran Rekod</div>
                    <p class="course-footer-note">
                        Ditambah oleh <strong>{{ $kursus->creator?->name ?? 'Pengguna Sistem' }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@auth('booking_user')
    @include('kursus.user.apply-modal')
@endauth

<x-footer />
</body>
</html>