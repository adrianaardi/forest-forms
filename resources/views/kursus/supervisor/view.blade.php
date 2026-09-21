<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Kursus - Penyelia</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus', 'url' => route('kursus.index')], ['label' => 'Permohonan Penyelia']]" />

<div class="dashboard-body">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <p class="page-heading">Senarai permohonan kursus pegawai bawahan anda untuk disemak.</p>

    <div class="catalog-toolbar">
        <form method="GET" action="{{ route('kursus.supervisor.index') }}" class="catalog-search-form">
            <input type="text" name="search" placeholder="Cari nama pemohon atau tajuk kursus..." value="{{ request('search') }}">
            <select name="status" onchange="this.form.submit()" class="catalog-filter-select">
                <option value="">-- Semua Status --</option>
                <option value="pending_supervisor" {{ request('status') === 'pending_supervisor' ? 'selected' : '' }}>Menunggu Semakan Penyelia</option>
                <option value="pending_hod" {{ request('status') === 'pending_hod' ? 'selected' : '' }}>Menunggu HOD</option>
                <option value="pending_hod2" {{ request('status') === 'pending_hod2' ? 'selected' : '' }}>Menunggu HOD2</option>
                <option value="pending_kursusadmin" {{ request('status') === 'pending_kursusadmin' ? 'selected' : '' }}>Menunggu Unit Training</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Diluluskan</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="table-btn table-btn-neutral">Cari</button>
            @if(request('search') || request('status'))
                <a href="{{ route('kursus.supervisor.index') }}" class="table-btn table-btn-neutral">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-card">
        <div class="table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Pemohon</th>
                        <th>Kursus</th>
                        <th>Yuran</th>
                        <th>Tarikh Mohon</th>
                        <th>Status</th>
                        <th style="text-align: center;">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        <tr>
                            <td>
                                <strong>{{ $app->user?->name }}</strong><br>
                                <span class="table-meta">{{ $app->user?->jawatan }}</span>
                            </td>
                            <td>
                                <strong>{{ $app->kursus?->tajuk }}</strong><br>
                                <span class="table-meta">{{ $app->kursus?->penganjur }}</span>
                            </td>
                            <td>{{ $app->kursus?->yuran > 0 ? 'RM ' . number_format((float) $app->kursus->yuran, 2) : 'Percuma (RM 0.00)' }}</td>
                            <td class="table-meta">{{ $app->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if($app->status === 'pending_supervisor')
                                    <span class="badge badge-pending">Menunggu Semakan Penyelia</span>
                                @elseif($app->status === 'pending_hod')
                                    <span class="badge badge-progress">Menunggu HOD</span>
                                @elseif($app->status === 'pending_hod2')
                                    <span class="badge badge-progress">Menunggu HOD2</span>
                                @elseif($app->status === 'pending_kursusadmin')
                                    <span class="badge badge-progress">Menunggu Unit Training</span>
                                @elseif($app->status === 'approved')
                                    <span class="badge badge-done">Diluluskan</span>
                                @elseif($app->status === 'rejected')
                                    <span class="badge badge-rejected">Ditolak</span>
                                @else
                                    <span class="badge badge-kiv">{{ $app->status }}</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                @if($app->status === 'pending_supervisor')
                                    <button type="button" class="table-btn table-btn-info" onclick="openReviewModal({{ json_encode($app) }})">Semak & Tindakan</button>
                                @else
                                    <button type="button" class="table-btn table-btn-neutral" onclick="openReviewModal({{ json_encode($app) }})">Lihat</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Tiada permohonan kursus ditemui untuk semakan penyelia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(method_exists($applications, 'links'))
        <div class="table-pagination">
            {{ $applications->links() }}
        </div>
    @endif
</div>

<!-- Modal Semakan -->
<div class="ticket-modal-overlay" id="reviewModalOverlay">
    <div class="ticket-modal ticket-modal-wide">
        <div class="ticket-modal-header">
            <h3>Semakan Permohonan Kursus</h3>
            <button type="button" class="ticket-modal-close" onclick="closeReviewModal()">&times;</button>
        </div>
        <div class="ticket-modal-body">
            <div class="detail-group">
                <div class="detail-section-label">Maklumat Pemohon</div>
                <div class="detail-row">
                    <div class="detail-field"><label>Nama Pemohon</label><p id="modalUserName">-</p></div>
                    <div class="detail-field"><label>Jawatan / Bahagian</label><p id="modalUserJawatan">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Tarikh Permohonan</label><p id="modalTarikhMohon">-</p></div>
                    <div class="detail-field"><label>Wilayah</label><p id="modalWilayah">-</p></div>
                </div>
            </div>

            <div class="detail-group">
                <div class="detail-section-label">Maklumat Kursus</div>
                <div class="detail-row">
                    <div class="detail-field full-width-field"><label>Tajuk Kursus</label><p id="modalTajukKursus">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Penganjur</label><p id="modalPenganjur">-</p></div>
                    <div class="detail-field"><label>Yuran (RM)</label><p id="modalYuran">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Tarikh Mula / Tamat</label><p id="modalTarikhKursus">-</p></div>
                    <div class="detail-field"><label>Lokasi</label><p id="modalLokasi">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field full-width-field"><label>Keterangan Tugas</label><p id="modalKeterangan" class="text-pre-wrap">-</p></div>
                </div>
            </div>

            <form id="approvalForm" method="POST" action="">
                @csrf
                <input type="hidden" name="action" id="formAction" value="">

                <div class="form-card" style="box-shadow: none;">
                    <div class="form-section">
                        <div class="section-label">Catatan Penyelia</div>
                        <div class="field">
                            <label for="catatan">Catatan / Ulasan Penyelia <span class="required-mark">*</span></label>
                            <textarea name="catatan" id="catatan" rows="3" placeholder="Sila masukkan catatan sokongan atau sebab penolakan permohonan ini..." required></textarea>
                        </div>
                    </div>
                </div>

                <!-- Actionable Buttons -->
                <div class="modal-actions" id="modalActionButtons" style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="button" class="btn-back" onclick="closeReviewModal()">Batal</button>
                    <button type="button" class="table-btn table-btn-danger" onclick="handleTolak()">Tolak</button>
                    <button type="button" class="btn-submit" onclick="handleSokong()">Sokong Permohonan</button>
                </div>

                <!-- Read-Only View Close Button -->
                <div class="modal-actions" id="modalReadOnlyButtons" style="display: none; justify-content: flex-end;">
                    <button type="button" class="btn-back" onclick="closeReviewModal()">Tutup</button>
                </div>
            </form>
        </div><!-- Added missing closure for .ticket-modal-body -->
    </div>
</div>

<x-footer />

<script>
let currentApp = null;

function openReviewModal(data) {
    currentApp = data;

    const form = document.getElementById('approvalForm');
    form.action = `{{ url('/kursus/supervisor/approve') }}/${data.id}`;
    document.getElementById('formAction').value = '';

    document.getElementById('modalUserName').innerText = data.user?.name || '-';
    document.getElementById('modalUserJawatan').innerText = [data.user?.jawatan, data.user?.bahagian].filter(Boolean).join(' / ') || '-';
    document.getElementById('modalTarikhMohon').innerText = data.created_at ? new Date(data.created_at).toLocaleDateString('ms-MY') : '-';
    document.getElementById('modalWilayah').innerText = data.user?.wilayah?.nama_wilayah || '-';

    document.getElementById('modalTajukKursus').innerText = data.kursus?.tajuk || '-';
    document.getElementById('modalPenganjur').innerText = data.kursus?.penganjur || '-';

    const yuranVal = data.kursus?.yuran ? parseFloat(data.kursus.yuran) : 0;
    document.getElementById('modalYuran').innerText = yuranVal > 0 ? yuranVal.toFixed(2) : '0.00 (Percuma)';

    if (data.kursus?.tarikh_mula && data.kursus?.tarikh_tamat) {
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        const mula = new Date(data.kursus.tarikh_mula).toLocaleDateString('ms-MY', options);
        const tamat = new Date(data.kursus.tarikh_tamat).toLocaleDateString('ms-MY', options);
        document.getElementById('modalTarikhKursus').innerText = `${mula} - ${tamat}`;
    } else {
        document.getElementById('modalTarikhKursus').innerText = '-';
    }

    document.getElementById('modalLokasi').innerText = data.kursus?.lokasi || '-';
    document.getElementById('modalKeterangan').innerText = data.keterangan_tugas || '-';

    document.getElementById('catatan').value = data.catatan_penyelia || '';

    const isActionable = data.status === 'pending_supervisor';

    document.getElementById('catatan').readOnly = !isActionable;

    const actionButtons = document.getElementById('modalActionButtons');
    if (actionButtons) actionButtons.style.display = isActionable ? 'flex' : 'none';

    const readOnlyButtons = document.getElementById('modalReadOnlyButtons');
    if (readOnlyButtons) readOnlyButtons.style.display = isActionable ? 'none' : 'flex';

    document.getElementById('reviewModalOverlay').classList.add('active');
}

function handleSokong() {
    if (!currentApp) return;

    const catatan = document.getElementById('catatan');
    if (!catatan.value.trim()) {
        alert('Sila masukkan catatan penyelia terlebih dahulu.');
        return;
    }

    if (!confirm('Adakah anda pasti untuk MENYOKONG permohonan ini dan menghantar kepada Unit Training?')) return;
    submitDecision('approve');
}

function handleTolak() {
    const catatan = document.getElementById('catatan');
    if (!catatan.value.trim()) {
        alert('Sila masukkan catatan/sebab penolakan permohonan ini terlebih dahulu.');
        return;
    }
    if (!confirm('Adakah anda pasti untuk MENOLAK permohonan ini?')) return;
    submitDecision('reject');
}

function submitDecision(action) {
    document.getElementById('formAction').value = action;
    document.getElementById('approvalForm').submit();
}

function closeReviewModal() {
    document.getElementById('reviewModalOverlay').classList.remove('active');
    currentApp = null;
}

document.getElementById('reviewModalOverlay').addEventListener('click', function (e) {
    if (e.target === this) {
        closeReviewModal();
    }
});
</script>
</body>
</html>

i want to combine the view page into one. which is kursus.sahkan-permohonan.view. it shows the same table with content. except it has 2 distinguished buttons  which are HOD (Penyelia) and Kelulusan. the hod penyelia part shows the supervisor.view part. while the kelulusan part shows combined of hod/hod2 content. so meaning hod and hod2 receives permohonan in the same table