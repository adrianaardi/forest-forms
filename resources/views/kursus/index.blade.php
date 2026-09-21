<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Kursus</title>
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus']]" />

<section class="catalog-hero">
    <div class="catalog-shell">
        <div>
            <span class="catalog-eyebrow">Latihan & Pembangunan</span>
            <h2>Setiap kursus yang diluluskan, dalam satu katalog.</h2>
            <p>
                Kursus diterbitkan oleh pentadbir latihan dan dikelompokkan mengikut lokasi — di dalam Sarawak atau di luar Sarawak. Log masuk untuk memohon; Penyelia anda, dan ketua jabatan untuk kursus luar negeri, meluluskannya dari papan pemuka mereka sendiri.
            </p>
        </div>

        <div class="catalog-stats">
            <div class="catalog-stat">
                <strong>{{ $stats['total'] }}</strong>
                <span>Jumlah kursus</span>
            </div>
            <div class="catalog-stat">
                <strong>{{ $stats['dalam'] }}</strong>
                <span>Di dalam Sarawak</span>
            </div>
            <div class="catalog-stat">
                <strong>{{ $stats['luar'] }}</strong>
                <span>Di luar Sarawak</span>
            </div>
        </div>
    </div>
</section>

<div class="catalog-shell">
    @if(session('success'))
        <div class="alert alert-success catalog-note-card">{{ session('success') }}</div>
    @endif

    @if(session('info'))
        <div class="alert alert-info catalog-note-card">{{ session('info') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error catalog-note-card">{{ session('error') }}</div>
    @endif

    <div class="catalog-toolbar">
        <div class="catalog-filters">
    <a href="{{ route('kursus.index', array_filter(['q' => $search])) }}" class="catalog-filter-pill {{ $scope === '' ? 'is-active' : '' }}">Semua kursus</a>
    <a href="{{ route('kursus.index', array_filter(['scope' => 'dalam', 'q' => $search])) }}" class="catalog-filter-pill {{ $scope === 'dalam' ? 'is-active' : '' }}">Di Dalam Sarawak</a>
    <a href="{{ route('kursus.index', array_filter(['scope' => 'luar', 'q' => $search])) }}" class="catalog-filter-pill {{ $scope === 'luar' ? 'is-active' : '' }}">Di Luar Sarawak</a>

    <!-- Permohonan Dropdown Button -->
    <div class="nav-dropdown-wrap" id="permohonanDropdown">
        <button type="button" class="catalog-filter-pill catalog-filter-pill-alt" onclick="togglePermohonanMenu(event)">
            ➕ Permohonan ▾
        </button>
        <div class="nav-dropdown">
            @if(auth('booking_user')->check())
                <a href="{{ route('kursus.user.peribadi-apply') }}">Permohonan Kursus Peribadi</a>
                <a href="">Permohonan Kertas Cadangan</a>
            @else
                <a href="javascript:void(0)" onclick="openModal('loginModal')">Permohonan Kursus Peribadi</a>
                <a href="javascript:void(0)" onclick="openModal('loginModal')">Permohonan Kertas Cadangan</a>
            @endif
        </div>
    </div>
</div>

<script>
function togglePermohonanMenu(event) {
    event.stopPropagation();
    const dropdownWrap = document.getElementById('permohonanDropdown');
    dropdownWrap.classList.toggle('is-open');
}

// Close the dropdown menu if the user clicks outside of it
document.addEventListener('click', function (event) {
    const dropdownWrap = document.getElementById('permohonanDropdown');
    if (dropdownWrap && !dropdownWrap.contains(event.target)) {
        dropdownWrap.classList.remove('is-open');
    }
});
</script>

        <form method="GET" action="{{ route('kursus.index') }}" class="catalog-search-form">
            @if($scope !== '')
                <input type="hidden" name="scope" value="{{ $scope }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari tajuk, tempat atau penganjur">
            <button type="submit" class="table-btn table-btn-neutral" style="border-radius: 20px; height: 38px;">🔍</button>
        </form>
    </div>

    @if($kursusList->isEmpty())
        <div class="catalog-empty">
            <p>Tiada kursus ditemui buat masa ini.</p>
        </div>
    @else
        <div class="course-grid">
            @foreach($kursusList as $kursus)
                <article class="course-card">
                    <div class="course-poster">
                        <div class="poster-wrapper">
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

                        <!-- Display Status Notification Badge -->
                        <span class="badge {{ $badgeClass }}">
                            {{ $statusPendaftaran }}
                        </span>

                            <!-- Poster Image -->
                            @if($kursus->poster_path)
                                <img src="{{ asset('storage/' . $kursus->poster_path) }}" alt="Poster {{ $kursus->tajuk }}">
                            @else
                                <div class="course-poster-placeholder">📘</div>
                            @endif
                        </div>
                        
                    </div>

                    <div class="course-card-top">
                        <span class="course-scope {{ $kursus->is_dalam_sarawak ? '' : 'outside' }}">
                            {{ $kursus->is_dalam_sarawak ? 'Di Dalam Sarawak' : 'Di Luar Sarawak' }}
                        </span>
                        <span class="course-fee">
                            {{ $kursus->yuran !== null ? 'RM ' . number_format((float) $kursus->yuran, 2) : '' }}
                        </span>
                    </div>

                    <div>
                        <h3>{{ $kursus->tajuk }}</h3>
                        <p class="course-summary">{{ \Illuminate\Support\Str::limit($kursus->ringkasan, 170) }}</p>
                    </div>

                    <div class="course-meta-list">
                        <div class="course-meta-item">
                            <span>📍</span>
                            <div><strong>{{ $kursus->lokasi }}</strong></div>
                        </div>
                        <div class="course-meta-item">
                            <span>🗓️</span>
                            <div>{{ $kursus->tarikh_mula->format('d M Y') }} — {{ $kursus->tarikh_tamat->format('d M Y') }}</div>
                        </div>
                        <div class="course-meta-item">
                            <span>👥</span>
                            <div>{{ $kursus->jumlah_tempat }} tempat duduk</div>
                        </div>
                        <div class="course-meta-item">
                            <span>🏢</span>
                            <div>{{ $kursus->penganjur }}</div>
                        </div>
                    </div>

                    <div class="course-footer">
                        <div class="course-footer-note">
                            Ditambah oleh {{ $kursus->creator?->name ?? 'Pengguna sistem' }} · {{ $kursus->applications_count }} permohonan
                        </div>

                        <div class="course-action-row">
                            <a href="{{ route('kursus.show', $kursus) }}" class="course-detail-btn">Maklumat Lanjut</a>
                            @if($statusPendaftaran === 'Permohonan: Belum Dibuka')
                                <button type="button" class="course-action-btn" disabled>Permohonan Belum Dibuka</button>
                            @elseif($statusPendaftaran === 'Permohonan: Tutup')
                                <button type="button" class="course-action-btn" disabled>Permohonan Telah Ditutup</button>
                            @elseif($statusPendaftaran === 'Kursus: Tutup')
                                <button type="button" class="course-action-btn" disabled>Kursus Telah Tamat</button>
                            @else
                                @auth('booking_user')
                                    @if($appliedCourseIds->contains($kursus->id))
                                        <button type="button" class="course-action-btn" disabled>Permohonan dihantar</button>
                                    @else
                                        <button type="button" class="course-action-btn" onclick="openApplyModal({{ $kursus->id }}, @js($kursus->tajuk))">Mohon Sekarang</button>
                                    @endif
                                @else
                                    <button type="button" class="course-action-btn" onclick="openModal('loginModal')">Mohon Sekarang</button>
                                @endauth
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>

@auth('booking_user')
    @include('kursus.user.apply-modal')
@endauth

<x-footer />
</body>
</html>