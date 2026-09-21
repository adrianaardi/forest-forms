<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Diluluskan - {{ $kursus->tajuk }}</title>
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus', 'url' => route('kursus.index')], ['label' => $kursus->tajuk, 'url' => route('kursus.show', $kursus)], ['label' => 'Senarai Diluluskan']]" />

<div class="pg-body">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @if($pendingApplications->isNotEmpty())
        <div class="form-card" style="margin-bottom:1.5rem;">
            <div class="form-card-header">
                <h2>Menunggu Semakan / Kelulusan Unit Training</h2>
                <p>{{ $kursus->tajuk }} · {{ $pendingApplications->count() }} permohonan menunggu tindakan</p>
            </div>
            <div class="form-section">
                <div class="table-wrap">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Bahagian</th>
                                <th>Jawatan</th>
                                <th>Tarikh Mohon</th>
                                <th>Status Peringkat</th>
                                <th style="text-align:center;">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($pendingApplications as $application)
                            <tr>
                                <td>{{ $application->user?->name }}</td>
                                <td>{{ $application->user?->bahagian ?? '-' }}</td>
                                <td>{{ $application->user?->jawatan ?? '-' }}</td>
                                <td>{{ $application->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($application->status === 'pending_kursusadmin')
                                        <span class="badge badge-pending">Menunggu Semakan Unit Training</span>
                                    @else
                                        <span class="badge badge-kiv">{{ $application->status }}</span>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                <button type="button" 
                                        class="table-btn table-btn-info" 
                                        onclick='openReviewModal(@json($application))'>
                                    Semak & Tindakan
                                </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <div class="form-card">
        <div class="form-card-header">
            <h2>Senarai Pemohon Diluluskan</h2>
            <p>{{ $kursus->tajuk }} · {{ $applications->count() }} pemohon diluluskan</p>
        </div>

        <div class="form-section">
            <a href="{{ route('kursus.subadmin.approved-list.export', $kursus) }}" class="btn-submit" style="display:inline-block;">⬇️ Eksport ke Excel (CSV)</a>
        </div>

        <div class="form-section">
            <div class="table-wrap">
                <table class="app-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Emel</th>
                            <th>Bahagian</th>
                            <th>Jawatan</th>
                            <th>Telefon</th>
                            <th>Tarikh Mohon</th>
                            <th style="text-align:center;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($applications as $application)
                        <tr>
                            <td>{{ $application->user?->name }}</td>
                            <td>{{ $application->user?->email }}</td>
                            <td>{{ $application->user?->bahagian ?? '-' }}</td>
                            <td>{{ $application->user?->jawatan ?? '-' }}</td>
                            <td>{{ $application->user?->phone ?? '-' }}</td>
                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td style="text-align:center; white-space:nowrap;">
                                <form method="POST"
                                    action="{{ route('kursus.subadmin.approved-list.resend', ['kursus' => $kursus->id, 'application' => $application->id]) }}"
                                    style="display:inline-block; margin-right:4px;"
                                    onsubmit="return confirm('Hantar semula surat tawaran kepada {{ $application->user?->name }}?');">
                                    @csrf
                                    <button type="submit" class="table-btn table-btn-info">Hantar Semula</button>
                                </form>

                                <form method="POST"
                                    action="{{ route('kursus.subadmin.approved-list.remove', ['kursus' => $kursus->id, 'application' => $application->id]) }}"
                                    style="display:inline-block;"
                                    onsubmit="return confirm('Buang {{ $application->user?->name }} daripada senarai diluluskan? Tindakan ini tidak boleh dibuat asal.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="table-btn table-btn-danger">Buang</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="table-empty">Belum ada pemohon yang diluluskan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('kursus.show', $kursus) }}" class="btn-back">Kembali</a>
        </div>
    </div>
</div>

@if($pendingApplications->isNotEmpty())
    <div class="ticket-modal-overlay" id="reviewModalOverlay">
        <div class="ticket-modal ticket-modal-wide">
            <div class="ticket-modal-header">
                <h3>Semakan & Kelulusan Unit Training</h3>
                <button type="button" class="ticket-modal-close" onclick="closeReviewModal()">&times;</button>
            </div>
            <div class="ticket-modal-body">
                <div class="detail-group">
                    <div class="detail-section-label">Maklumat Pemohon & Semakan</div>
                    <div class="detail-row">
                        <div class="detail-field"><label>Nama Pemohon</label><p id="modalUserName">-</p></div>
                        <div class="detail-field"><label>Jawatan / Bahagian</label><p id="modalUserJawatan">-</p></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-field"><label>Catatan Penyelia</label><p id="modalCatatanPenyelia">-</p></div>
                        
                    </div>
                    <div class="detail-row">
                        <div class="detail-field full-width-field"><label>Keterangan Tugas</label><p id="modalKeterangan" class="text-pre-wrap">-</p></div>
                    </div>
                </div>

                <form id="approvalForm" method="POST" action="">
                    @csrf

                    <div class="form-card" style="box-shadow: none;">
                        <div class="form-section">
                            {{-- Dropdown for HOD2 Selection (Only for Paid Courses at initial pending_kursusadmin stage) --}}
                            <div class="field" id="hod2SelectWrapper" style="display:none;">
                                <label for="forwarded_hod2_id">Pilih (Ketua Bahagian / Timbalan Pengarah) <span class="required-mark">*</span></label>
                                <select name="forwarded_hod2_id" id="forwarded_hod2_id">
                                    <option value="">-- Sila Pilih --</option>
                                </select>
                            </div>

                            <div class="section-label">Catatan Unit Training</div>
                            <div class="field">
                                <label for="catatan">Catatan / Ulasan Unit Training <span class="required-mark">*</span></label>
                                <textarea name="catatan" id="catatan" rows="3" placeholder="Sila masukkan catatan ulasan atau sebab penolakan permohonan ini..." required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-actions" style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                        <button type="button" class="btn-back" onclick="closeReviewModal()">Batal</button>
                        <button type="submit" name="action" value="reject" class="table-btn table-btn-danger" onclick="return validateAndConfirm('reject');">Tolak Permohonan</button>

                        {{-- Dynamic Submit Button --}}
                        <button type="submit" name="action" value="approve" id="submitApproveBtn" class="btn-submit">Luluskan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
const isPaidCourse = {{ (float) $kursus->yuran > 0 ? 'true' : 'false' }};

function openReviewModal(data) {
    const reviewUrl = "{{ route('kursus.subadmin.review', ['kursus' => $kursus->id, 'application' => ':appId']) }}";
    const form = document.getElementById('approvalForm');
    form.action = reviewUrl.replace(':appId', data.id);

    document.getElementById('modalUserName').textContent = data.user ? data.user.name : '-';
    document.getElementById('modalUserJawatan').textContent = (data.user?.jawatan || '-') + ' / ' + (data.user?.bahagian || '-');
    document.getElementById('modalCatatanPenyelia').textContent = data.catatan_penyelia || '-';
    document.getElementById('modalKeterangan').textContent = data.keterangan_tugas || '-';

    const selectElem = document.getElementById('forwarded_hod2_id'); // note: element id stays, only its name attr changes
    const hod2Wrapper = document.getElementById('hod2SelectWrapper');
    const submitApproveBtn = document.getElementById('submitApproveBtn');

    const targetRoleLabel = isPaidCourse ? 'HOD2' : 'HOD';
    const fieldName = isPaidCourse ? 'forwarded_hod2_id' : 'forwarded_hod_id';
    const optionsList = isPaidCourse ? (data.available_hod2s || []) : (data.available_hods || []);

    selectElem.setAttribute('name', fieldName);
    selectElem.innerHTML = `<option value="">-- Sila Pilih --</option>`;

    if (optionsList.length > 0) {
        optionsList.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = `${item.name}${item.jawatan ? ' (' + item.jawatan + ')' : ''}`;
            selectElem.appendChild(opt);
        });
    } else {
        const opt = document.createElement('option');
        opt.value = "";
        opt.textContent = `Tiada ${targetRoleLabel} ditemui bagi wilayah pemohon ini`;
        selectElem.appendChild(opt);
    }

    hod2Wrapper.style.display = 'block';
    submitApproveBtn.textContent = `Sokong & Hantar ke ${targetRoleLabel}`;

    document.getElementById('catatan').value = '';
    document.getElementById('reviewModalOverlay').classList.add('active');
}
function closeReviewModal() {
    const modal = document.getElementById('reviewModalOverlay');
    if (modal) {
        modal.classList.remove('active');
        // Alternative if your CSS uses inline display styles instead of .active class:
        // modal.style.display = 'none';
    }
}
</script>
@endif

<x-footer />
</body>
</html>