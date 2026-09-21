<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Kursus - HOD</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus', 'url' => route('kursus.index')], ['label' => 'Permohonan Pengarah']]" />

<div class="dashboard-body">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <p class="page-heading">Senarai permohonan kursus yang disokong oleh penyelia dan dihantar untuk kelulusan anda.</p>

    <div class="catalog-toolbar">
        <form method="GET" action="{{ route('kursus.hod2.index') }}" class="catalog-search-form">
            <input type="text" name="search" placeholder="Cari nama pemohon atau tajuk kursus..." value="{{ request('search') }}">
            <select name="status" onchange="this.form.submit()" class="catalog-filter-select">
                <option value="">-- Semua Status --</option>
                <option value="pending_hod2" {{ request('status') === 'pending_hod2' ? 'selected' : '' }}>Menunggu Kelulusan</option>
                <option value="pending_kursusadmin" {{ request('status') === 'pending_kursusadmin' ? 'selected' : '' }}>Menunggu Unit Training</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Diluluskan</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="table-btn table-btn-neutral">Cari</button>
            @if(request('search') || request('status'))
                <a href="{{ route('kursus.hod2.index') }}" class="table-btn table-btn-neutral">Reset</a>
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
                            <td>{{ $app->kursus?->yuran !== null ? 'RM ' . number_format((float) $app->kursus->yuran, 2) : '' }}</td>
                            <td class="table-meta">{{ $app->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if($app->status === 'pending_hod2')
                                    <span class="badge badge-pending">Menunggu Kelulusan</span>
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
                                @if($app->status === 'pending_hod2')
                                    <button type="button" class="table-btn table-btn-info" onclick="openReviewModal({{ $app->toJson() }})">Semak & Tindakan</button>
                                @else
                                    <button type="button" class="table-btn table-btn-neutral" onclick="openReviewModal({{ $app->toJson() }})">Lihat</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Tiada permohonan kursus ditemui untuk semakan HOD.</td>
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
                    <div class="detail-field"><label>Catatan Penyelia</label><p id="modalCatatanPenyelia">-</p></div>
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

                <div class="form-card" style="box-shadow: none;">
                    <div class="form-section">
                        <div class="section-label">Catatan Pengarah/Timbalan Pengarah</div>
                        <div class="field">
                            <label for="catatan">Catatan / Ulasan Pengarah/Timbalan Pengarah <span class="required-mark">*</span></label>
                            <textarea name="catatan" id="catatan" rows="3" placeholder="Sila masukkan catatan kelulusan atau sebab penolakan permohonan ini..." required></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-actions" id="modalActionButtons" style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="button" class="btn-back" onclick="closeReviewModal()">Batal</button>
                    <button type="submit" name="action" value="reject" class="table-btn table-btn-danger" onclick="return confirm('Adakah anda pasti untuk MENOLAK permohonan ini?');">Tolak Permohonan</button>
                    <button type="submit" name="action" value="approve" class="btn-submit" onclick="return confirm('Adakah anda pasti untuk MELULUSKAN permohonan ini?');">Luluskan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-footer />

<script>
    function openReviewModal(data) {
        const form = document.getElementById('approvalForm');
        form.action = `{{ url('/kursus/hod2/approve') }}/${data.id}`;

        document.getElementById('modalUserName').innerText = data.user?.name || '-';
        document.getElementById('modalUserJawatan').innerText = [data.user?.jawatan, data.user?.bahagian].filter(Boolean).join(' / ') || '-';
        document.getElementById('modalTarikhMohon').innerText = data.created_at ? new Date(data.created_at).toLocaleDateString('ms-MY') : '-';
        document.getElementById('modalCatatanPenyelia').innerText = data.catatan_penyelia || '-';

        document.getElementById('modalTajukKursus').innerText = data.kursus?.tajuk || '-';
        document.getElementById('modalPenganjur').innerText = data.kursus?.penganjur || '-';
        document.getElementById('modalYuran').innerText = data.kursus?.yuran ? parseFloat(data.kursus.yuran).toFixed(2) : '0.00';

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

        document.getElementById('catatan').value = data.catatan_hod2 || '';
    
        const isActionable = data.status === 'pending_hod2';
        document.getElementById('modalActionButtons').style.display = isActionable ? 'flex' : 'none';
        document.getElementById('catatan').readOnly = !isActionable;

        document.getElementById('reviewModalOverlay').classList.add('active');
    }

    function closeReviewModal() {
        document.getElementById('reviewModalOverlay').classList.remove('active');
    }

    document.getElementById('reviewModalOverlay').addEventListener('click', function (e) {
        if (e.target === this) {
            closeReviewModal();
        }
    });
</script>
</body>
</html>
