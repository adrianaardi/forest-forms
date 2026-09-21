<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Permohonan Saya</title>
    <link rel="icon" href="{{ asset('images/logo-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus', 'url' => route('kursus.index')], ['label' => 'Dashboard Saya']]" />

<div class="dashboard-body">
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 1.25rem;">{{ session('success') }}</div>
    @endif

    <div class="catalog-hero" style="border-radius: var(--radius-lg); margin-bottom: 1.5rem; padding: 2rem;">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
            <div>
                <span class="catalog-eyebrow">Portal Pemohon</span>
                <h2 style="font-size: 1.75rem; margin-bottom: 0.25rem;">Selamat Datang, {{ $user->name }}</h2>
                <p style="margin: 0; opacity: 0.9;">Semak status permohonan kursus dan keputusan sokongan/kelulusan anda di sini.</p>
            </div>
            <div class="catalog-stats">
                <div class="catalog-stat">
                    <strong>{{ $stats['total_applied'] }}</strong>
                    <span>Jumlah Mohon</span>
                </div>
                <div class="catalog-stat">
                    <strong>{{ $stats['approved'] }}</strong>
                    <span>Diluluskan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Overview Status Cards -->
    <div class="cards" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 1.5rem;">
        <div class="card" style="padding: 1.25rem;">
            <span class="badge badge-pending" style="align-self: flex-start; margin-bottom: 0.5rem;">Menunggu</span>
            <h3>{{ $stats['pending_supervisor'] }}</h3>
            <p style="margin: 0;">Menunggu Semakan Penyelia</p>
        </div>

        <div class="card" style="padding: 1.25rem;">
            <span class="badge badge-progress" style="align-self: flex-start; margin-bottom: 0.5rem;">Dalam Proses</span>
            <h3>{{ $stats['pending_hod'] }}</h3>
            <p style="margin: 0;">Menunggu Pengarah (HOD)</p>
        </div>

        <div class="card" style="padding: 1.25rem;">
            <span class="badge badge-done" style="align-self: flex-start; margin-bottom: 0.5rem;">Diluluskan</span>
            <h3>{{ $stats['approved'] }}</h3>
            <p style="margin: 0;">Permohonan Diluluskan</p>
        </div>

        <div class="card" style="padding: 1.25rem;">
            <span class="badge badge-rejected" style="align-self: flex-start; margin-bottom: 0.5rem;">Tidak Diterima</span>
            <h3>{{ $stats['rejected'] }}</h3>
            <p style="margin: 0;">Tidak Disokong / Ditolak</p>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="table-card">
        <div class="form-card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
            <div>
                <h2 style="font-size: 1.15rem; margin: 0;">Senarai Permohonan Kursus</h2>
                <p style="margin: 0.2rem 0 0 0; font-size: 0.85rem;">Rekod permohonan kursus dan status keputusan terkini.</p>
            </div>
            <a href="{{ route('kursus.index') }}" class="catalog-add-btn" style="text-decoration: none; font-size: 0.8rem; padding: 0.5rem 0.9rem;">+ Mohon Kursus Baharu</a>
        </div>

        <div class="table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Kursus</th>
                        <th>Yuran</th>
                        <th>Tarikh Mohon</th>
                        <th>Status Permohonan</th>
                        <th>Catatan / Ulasan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        <tr>
                            <td>
                                <a href="{{ route('kursus.show', $app->kursus_id) }}" style="font-weight: 700; color: var(--primary);">
                                    {{ $app->kursus?->tajuk ?? 'Kursus Telah Dipadam' }}
                                </a>
                                <br>
                                <span class="table-meta">{{ $app->kursus?->penganjur ?? '-' }}</span>
                            </td>
                            <td>
                                {{ $app->kursus?->yuran !== null && (float) $app->kursus->yuran > 0 ? 'RM ' . number_format((float) $app->kursus->yuran, 2) : '' }}
                            </td>
                            <td class="table-meta">{{ $app->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if($app->status === 'pending_supervisor')
                                    <span class="badge badge-pending">Menunggu Semakan Penyelia</span>
                                @elseif($app->status === 'pending_hod')
                                    <span class="badge badge-progress">Menunggu Pengarah (HOD)</span>
                                @elseif($app->status === 'approved')
                                    <span class="badge badge-done">Diluluskan</span>
                                @elseif($app->status === 'rejected')
                                    @if($app->catatan_hod)
                                        <span class="badge badge-rejected">Ditolak oleh HOD</span>
                                    @else
                                        <span class="badge badge-rejected">Tidak Disokong Penyelia</span>
                                    @endif
                                @else
                                    <span class="badge badge-kiv">{{ $app->status }}</span>
                                @endif
                            </td>
                            <td style="max-width: 280px;">
                                @if($app->catatan_hod)
                                    <span class="table-meta"><strong>Catatan HOD:</strong> {{ $app->catatan_hod }}</span>
                                @elseif($app->catatan_penyelia)
                                    <span class="table-meta"><strong>Catatan Penyelia:</strong> {{ $app->catatan_penyelia }}</span>
                                @else
                                    <span class="table-meta" style="color: var(--text-muted);">- Tiada Catatan -</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-empty" style="padding: 2.5rem 1rem;">
                                Anda belum membuat sebarang permohonan kursus.<br><br>
                                <a href="{{ route('kursus.index') }}" class="table-btn table-btn-info">Lihat Katalog Kursus</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-footer />
</body>
</html>