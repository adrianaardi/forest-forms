<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahkan Permohonan Kursus</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <style>
        .tab-nav { display: flex; gap: .5rem; margin-bottom: 1rem; }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
    </style>
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus', 'url' => route('kursus.index')], ['label' => 'Sahkan Permohonan']]" />

<div class="dashboard-body">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <p class="page-heading">Semak dan sahkan permohonan kursus yang dihantar untuk tindakan anda.</p>

    <div class="tab-nav">
        @if($user->is_supervisor)
            <button type="button" class="catalog-filter-pill {{ $activeTab === 'penyelia' ? 'active' : '' }}"
                    data-tab="penyelia" onclick="switchTab('penyelia')">HOD (Penyelia)</button>
        @endif
        @if($user->is_hod || $user->is_hod2)
            <button type="button" class="catalog-filter-pill {{ $activeTab === 'kelulusan' ? 'active' : '' }}"
                    data-tab="kelulusan" onclick="switchTab('kelulusan')">Kelulusan</button>
        @endif
    </div>

    {{-- ============================= TAB: PENYELIA ============================= --}}
    @if($user->is_supervisor)
    <div class="tab-panel {{ $activeTab === 'penyelia' ? 'active' : '' }}" id="panel-penyelia">
        <div class="catalog-toolbar">
            <form method="GET" action="{{ route('kursus.sahkan-permohonan.index') }}" class="catalog-search-form">
                <input type="hidden" name="active" value="penyelia">
                <input type="text" name="penyelia_search" placeholder="Cari nama pemohon atau tajuk kursus..."
                       value="{{ request('penyelia_search') }}">
                <select name="penyelia_status" onchange="this.form.submit()" class="catalog-filter-select">
                    <option value="">-- Semua Status --</option>
                    <option value="pending_supervisor" {{ request('penyelia_status') === 'pending_supervisor' ? 'selected' : '' }}>Menunggu Semakan Penyelia</option>
                    <option value="pending_hod" {{ request('penyelia_status') === 'pending_hod' ? 'selected' : '' }}>Menunggu HOD</option>
                    <option value="pending_hod2" {{ request('penyelia_status') === 'pending_hod2' ? 'selected' : '' }}>Menunggu HOD2</option>
                    <option value="pending_kursusadmin" {{ request('penyelia_status') === 'pending_kursusadmin' ? 'selected' : '' }}>Menunggu Unit Training</option>
                    <option value="approved" {{ request('penyelia_status') === 'approved' ? 'selected' : '' }}>Diluluskan</option>
                    <option value="rejected" {{ request('penyelia_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit" class="table-btn table-btn-neutral">Cari</button>
                @if(request('penyelia_search') || request('penyelia_status'))
                    <a href="{{ route('kursus.sahkan-permohonan.index', ['active' => 'penyelia']) }}" class="table-btn table-btn-neutral">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-card">
            <div class="table-wrap">
                <table class="app-table">
                    <thead>
                        <tr>
                            <th>Pemohon</th><th>Kursus</th><th>Yuran</th>
                            <th>Tarikh Mohon</th><th>Status</th>
                            <th style="text-align: center;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($supervisorApplications as $app)
                            <tr>
                                <td><strong>{{ $app->user?->name }}</strong><br><span class="table-meta">{{ $app->user?->jawatan }}</span></td>
                                <td><strong>{{ $app->kursus?->tajuk }}</strong><br><span class="table-meta">{{ $app->kursus?->penganjur }}</span></td>
                                <td>{{ $app->kursus?->yuran > 0 ? 'RM ' . number_format((float) $app->kursus->yuran, 2) : 'Percuma (RM 0.00)' }}</td>
                                <td class="table-meta">{{ $app->created_at->format('d/m/Y') }}</td>
                                <td>@include('kursus.sahkan-permohonan.partials.status-badge', ['status' => $app->status])</td>
                                <td style="text-align: center;">
                                    @if($app->status === 'pending_supervisor')
                                        <button type="button" class="table-btn table-btn-info" onclick="openPenyeliaModal({{ $app->toJson() }})">Semak & Tindakan</button>
                                    @else
                                        <button type="button" class="table-btn table-btn-neutral" onclick="openPenyeliaModal({{ $app->toJson() }})">Lihat</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="table-empty">Tiada permohonan kursus ditemui untuk semakan penyelia.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($supervisorApplications, 'links'))
            <div class="table-pagination">{{ $supervisorApplications->links() }}</div>
        @endif
    </div>
    @endif

    {{-- ============================= TAB: KELULUSAN (HOD + HOD2 combined) ============================= --}}
    @if($user->is_hod || $user->is_hod2)
    <div class="tab-panel {{ $activeTab === 'kelulusan' ? 'active' : '' }}" id="panel-kelulusan">
        <div class="catalog-toolbar">
            <form method="GET" action="{{ route('kursus.sahkan-permohonan.index') }}" class="catalog-search-form">
                <input type="hidden" name="active" value="kelulusan">
                <input type="text" name="kelulusan_search" placeholder="Cari nama pemohon atau tajuk kursus..."
                       value="{{ request('kelulusan_search') }}">
                <select name="kelulusan_status" onchange="this.form.submit()" class="catalog-filter-select">
                    <option value="">-- Semua Status --</option>
                    <option value="pending_hod" {{ request('kelulusan_status') === 'pending_hod' ? 'selected' : '' }}>Menunggu Kelulusan (HOD)</option>
                    <option value="pending_hod2" {{ request('kelulusan_status') === 'pending_hod2' ? 'selected' : '' }}>Menunggu Kelulusan (HOD2)</option>
                    <option value="pending_kursusadmin" {{ request('kelulusan_status') === 'pending_kursusadmin' ? 'selected' : '' }}>Menunggu Unit Training</option>
                    <option value="approved" {{ request('kelulusan_status') === 'approved' ? 'selected' : '' }}>Diluluskan</option>
                    <option value="rejected" {{ request('kelulusan_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit" class="table-btn table-btn-neutral">Cari</button>
                @if(request('kelulusan_search') || request('kelulusan_status'))
                    <a href="{{ route('kursus.sahkan-permohonan.index', ['active' => 'kelulusan']) }}" class="table-btn table-btn-neutral">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-card">
            <div class="table-wrap">
                <table class="app-table">
                    <thead>
                        <tr>
                            <th>Pemohon</th><th>Kursus</th><th>Yuran</th>
                            <th>Tarikh Mohon</th><th>Status</th>
                            <th style="text-align: center;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelulusanApplications as $app)
                            @php
                                $isActionableRow = ($app->status === 'pending_hod' && (int) $app->forwarded_hod_id === (int) $user->id)
                                    || ($app->status === 'pending_hod2' && (int) $app->forwarded_hod2_id === (int) $user->id);
                            @endphp
                            <tr>
                                <td><strong>{{ $app->user?->name }}</strong><br><span class="table-meta">{{ $app->user?->jawatan }}</span></td>
                                <td><strong>{{ $app->kursus?->tajuk }}</strong><br><span class="table-meta">{{ $app->kursus?->penganjur }}</span></td>
                                <td>{{ $app->kursus?->yuran !== null ? 'RM ' . number_format((float) $app->kursus->yuran, 2) : '' }}</td>
                                <td class="table-meta">{{ $app->created_at->format('d/m/Y') }}</td>
                                <td>@include('kursus.sahkan-permohonan.partials.status-badge', ['status' => $app->status])</td>
                                <td style="text-align: center;">
                                    @if($isActionableRow)
                                        <button type="button" class="table-btn table-btn-info" onclick="openKelulusanModal({{ $app->toJson() }})">Semak & Tindakan</button>
                                    @else
                                        <button type="button" class="table-btn table-btn-neutral" onclick="openKelulusanModal({{ $app->toJson() }})">Lihat</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="table-empty">Tiada permohonan kursus ditemui untuk kelulusan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($kelulusanApplications, 'links'))
            <div class="table-pagination">{{ $kelulusanApplications->links() }}</div>
        @endif
    </div>
    @endif
</div>

{{-- ============================= MODAL: PENYELIA ============================= --}}
@if($user->is_supervisor)
<div class="ticket-modal-overlay" id="penyeliaModalOverlay">
    <div class="ticket-modal ticket-modal-wide">
        <div class="ticket-modal-header">
            <h3>Semakan Permohonan Kursus (Penyelia)</h3>
            <button type="button" class="ticket-modal-close" onclick="closePenyeliaModal()">&times;</button>
        </div>
        <div class="ticket-modal-body">
            <div class="detail-group">
                <div class="detail-section-label">Maklumat Pemohon</div>
                <div class="detail-row">
                    <div class="detail-field"><label>Nama Pemohon</label><p id="pnUserName">-</p></div>
                    <div class="detail-field"><label>Jawatan / Bahagian</label><p id="pnUserJawatan">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Tarikh Permohonan</label><p id="pnTarikhMohon">-</p></div>
                    <div class="detail-field"><label>Wilayah</label><p id="pnWilayah">-</p></div>
                </div>
            </div>

            <div class="detail-group">
                <div class="detail-section-label">Maklumat Kursus</div>
                <div class="detail-row">
                    <div class="detail-field full-width-field"><label>Tajuk Kursus</label><p id="pnTajukKursus">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Penganjur</label><p id="pnPenganjur">-</p></div>
                    <div class="detail-field"><label>Yuran (RM)</label><p id="pnYuran">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Tarikh Mula / Tamat</label><p id="pnTarikhKursus">-</p></div>
                    <div class="detail-field"><label>Lokasi</label><p id="pnLokasi">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field full-width-field"><label>Keterangan Tugas</label><p id="pnKeterangan" class="text-pre-wrap">-</p></div>
                </div>
            </div>

            <form id="penyeliaForm" method="POST" action="">
                @csrf
                <input type="hidden" name="action" id="pnFormAction" value="">

                <div class="form-card" style="box-shadow: none;">
                    <div class="form-section">
                        <div class="section-label">Catatan Penyelia</div>
                        <div class="field">
                            <label for="pnCatatan">Catatan / Ulasan Penyelia <span class="required-mark">*</span></label>
                            <textarea name="catatan" id="pnCatatan" rows="3" placeholder="Sila masukkan catatan sokongan atau sebab penolakan permohonan ini..." required></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-actions" id="pnActionButtons" style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="button" class="btn-back" onclick="closePenyeliaModal()">Batal</button>
                    <button type="button" class="table-btn table-btn-danger" onclick="handlePenyeliaTolak()">Tolak</button>
                    <button type="button" class="btn-submit" onclick="handlePenyeliaSokong()">Sokong Permohonan</button>
                </div>
                <div class="modal-actions" id="pnReadOnlyButtons" style="display: none; justify-content: flex-end;">
                    <button type="button" class="btn-back" onclick="closePenyeliaModal()">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ============================= MODAL: KELULUSAN (HOD / HOD2 combined) ============================= --}}
@if($user->is_hod || $user->is_hod2)
<div class="ticket-modal-overlay" id="kelulusanModalOverlay">
    <div class="ticket-modal ticket-modal-wide">
        <div class="ticket-modal-header">
            <h3>Semakan Permohonan Kursus (Kelulusan)</h3>
            <button type="button" class="ticket-modal-close" onclick="closeKelulusanModal()">&times;</button>
        </div>
        <div class="ticket-modal-body">
            <div class="detail-group">
                <div class="detail-section-label">Maklumat Pemohon</div>
                <div class="detail-row">
                    <div class="detail-field"><label>Nama Pemohon</label><p id="klUserName">-</p></div>
                    <div class="detail-field"><label>Jawatan / Bahagian</label><p id="klUserJawatan">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Tarikh Permohonan</label><p id="klTarikhMohon">-</p></div>
                    <div class="detail-field"><label>Catatan Penyelia</label><p id="klCatatanPenyelia">-</p></div>
                </div>
            </div>

            <div class="detail-group">
                <div class="detail-section-label">Maklumat Kursus</div>
                <div class="detail-row">
                    <div class="detail-field full-width-field"><label>Tajuk Kursus</label><p id="klTajukKursus">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Penganjur</label><p id="klPenganjur">-</p></div>
                    <div class="detail-field"><label>Yuran (RM)</label><p id="klYuran">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field"><label>Tarikh Mula / Tamat</label><p id="klTarikhKursus">-</p></div>
                    <div class="detail-field"><label>Lokasi</label><p id="klLokasi">-</p></div>
                </div>
                <div class="detail-row">
                    <div class="detail-field full-width-field"><label>Keterangan Tugas</label><p id="klKeterangan" class="text-pre-wrap">-</p></div>
                </div>
            </div>

            <form id="kelulusanApprovalForm" method="POST" action="">
                @csrf
                <div class="form-card" style="box-shadow: none;">
                    <div class="form-section">
                        <div class="section-label">Catatan Pengarah/Timbalan Pengarah</div>
                        <div class="field">
                            <label for="klCatatan">Catatan / Ulasan <span class="required-mark">*</span></label>
                            <textarea name="catatan" id="klCatatan" rows="3" placeholder="Sila masukkan catatan kelulusan atau sebab penolakan permohonan ini..." required></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-actions" id="klActionButtons" style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button type="button" class="btn-back" onclick="closeKelulusanModal()">Batal</button>
                    <button type="submit" name="action" value="reject" class="table-btn table-btn-danger" onclick="return confirm('Adakah anda pasti untuk MENOLAK permohonan ini?');">Tolak Permohonan</button>
                    <button type="submit" name="action" value="approve" class="btn-submit" onclick="return confirm('Adakah anda pasti untuk MELULUSKAN permohonan ini?');">Luluskan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<x-footer />

<script>
const currentUserId = {{ (int) $user->id }};

function switchTab(tab) {
    document.querySelectorAll('.catalog-filter-pill').forEach(btn => btn.classList.toggle('active', btn.dataset.tab === tab));
    document.querySelectorAll('.tab-panel').forEach(panel => panel.classList.toggle('active', panel.id === 'panel-' + tab));
}

/* ---------------- Penyelia modal ---------------- */
let currentPenyeliaApp = null;

function openPenyeliaModal(data) {
    currentPenyeliaApp = data;

    const form = document.getElementById('penyeliaForm');
    form.action = `{{ url('/kursus/supervisor/approve') }}/${data.id}`;
    document.getElementById('pnFormAction').value = '';

    document.getElementById('pnUserName').innerText = data.user?.name || '-';
    document.getElementById('pnUserJawatan').innerText = [data.user?.jawatan, data.user?.bahagian].filter(Boolean).join(' / ') || '-';
    document.getElementById('pnTarikhMohon').innerText = data.created_at ? new Date(data.created_at).toLocaleDateString('ms-MY') : '-';
    document.getElementById('pnWilayah').innerText = data.user?.wilayah?.nama_wilayah || '-';

    document.getElementById('pnTajukKursus').innerText = data.kursus?.tajuk || '-';
    document.getElementById('pnPenganjur').innerText = data.kursus?.penganjur || '-';

    const yuranVal = data.kursus?.yuran ? parseFloat(data.kursus.yuran) : 0;
    document.getElementById('pnYuran').innerText = yuranVal > 0 ? yuranVal.toFixed(2) : '0.00 (Percuma)';

    if (data.kursus?.tarikh_mula && data.kursus?.tarikh_tamat) {
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        const mula = new Date(data.kursus.tarikh_mula).toLocaleDateString('ms-MY', options);
        const tamat = new Date(data.kursus.tarikh_tamat).toLocaleDateString('ms-MY', options);
        document.getElementById('pnTarikhKursus').innerText = `${mula} - ${tamat}`;
    } else {
        document.getElementById('pnTarikhKursus').innerText = '-';
    }

    document.getElementById('pnLokasi').innerText = data.kursus?.lokasi || '-';
    document.getElementById('pnKeterangan').innerText = data.keterangan_tugas || '-';
    document.getElementById('pnCatatan').value = data.catatan_penyelia || '';

    const isActionable = data.status === 'pending_supervisor';
    document.getElementById('pnCatatan').readOnly = !isActionable;
    document.getElementById('pnActionButtons').style.display = isActionable ? 'flex' : 'none';
    document.getElementById('pnReadOnlyButtons').style.display = isActionable ? 'none' : 'flex';

    document.getElementById('penyeliaModalOverlay').classList.add('active');
}

function handlePenyeliaSokong() {
    const catatan = document.getElementById('pnCatatan');
    if (!catatan.value.trim()) { alert('Sila masukkan catatan penyelia terlebih dahulu.'); return; }
    if (!confirm('Adakah anda pasti untuk MENYOKONG permohonan ini dan menghantar kepada Unit Training?')) return;
    document.getElementById('pnFormAction').value = 'approve';
    document.getElementById('penyeliaForm').submit();
}

function handlePenyeliaTolak() {
    const catatan = document.getElementById('pnCatatan');
    if (!catatan.value.trim()) { alert('Sila masukkan catatan/sebab penolakan permohonan ini terlebih dahulu.'); return; }
    if (!confirm('Adakah anda pasti untuk MENOLAK permohonan ini?')) return;
    document.getElementById('pnFormAction').value = 'reject';
    document.getElementById('penyeliaForm').submit();
}

function closePenyeliaModal() {
    document.getElementById('penyeliaModalOverlay').classList.remove('active');
    currentPenyeliaApp = null;
}

/* ---------------- Kelulusan modal (HOD / HOD2 combined) ---------------- */
function openKelulusanModal(data) {
    const form = document.getElementById('kelulusanApprovalForm');

    const isHodRow = parseInt(data.forwarded_hod_id) === currentUserId;
    const isHod2Row = parseInt(data.forwarded_hod2_id) === currentUserId;

    if (isHodRow) {
        form.action = `{{ url('/kursus/hod/approve') }}/${data.id}`;
        document.getElementById('klCatatan').value = data.catatan_hod || '';
    } else if (isHod2Row) {
        form.action = `{{ url('/kursus/hod2/approve') }}/${data.id}`;
        document.getElementById('klCatatan').value = data.catatan_hod2 || '';
    } else {
        form.action = '#';
        document.getElementById('klCatatan').value = data.catatan_hod || data.catatan_hod2 || '';
    }

    document.getElementById('klUserName').innerText = data.user?.name || '-';
    document.getElementById('klUserJawatan').innerText = [data.user?.jawatan, data.user?.bahagian].filter(Boolean).join(' / ') || '-';
    document.getElementById('klTarikhMohon').innerText = data.created_at ? new Date(data.created_at).toLocaleDateString('ms-MY') : '-';
    document.getElementById('klCatatanPenyelia').innerText = data.catatan_penyelia || '-';

    document.getElementById('klTajukKursus').innerText = data.kursus?.tajuk || '-';
    document.getElementById('klPenganjur').innerText = data.kursus?.penganjur || '-';
    document.getElementById('klYuran').innerText = data.kursus?.yuran ? parseFloat(data.kursus.yuran).toFixed(2) : '0.00';

    if (data.kursus?.tarikh_mula && data.kursus?.tarikh_tamat) {
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        const mula = new Date(data.kursus.tarikh_mula).toLocaleDateString('ms-MY', options);
        const tamat = new Date(data.kursus.tarikh_tamat).toLocaleDateString('ms-MY', options);
        document.getElementById('klTarikhKursus').innerText = `${mula} - ${tamat}`;
    } else {
        document.getElementById('klTarikhKursus').innerText = '-';
    }

    document.getElementById('klLokasi').innerText = data.kursus?.lokasi || '-';
    document.getElementById('klKeterangan').innerText = data.keterangan_tugas || '-';

    const isActionable = (data.status === 'pending_hod' && isHodRow) || (data.status === 'pending_hod2' && isHod2Row);
    document.getElementById('klCatatan').readOnly = !isActionable;
    document.getElementById('klActionButtons').style.display = isActionable ? 'flex' : 'none';

    document.getElementById('kelulusanModalOverlay').classList.add('active');
}

function closeKelulusanModal() {
    document.getElementById('kelulusanModalOverlay').classList.remove('active');
}

['penyeliaModalOverlay', 'kelulusanModalOverlay'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
        el.addEventListener('click', function (e) {
            if (e.target === this) this.classList.remove('active');
        });
    }
});
</script>
</body>
</html>