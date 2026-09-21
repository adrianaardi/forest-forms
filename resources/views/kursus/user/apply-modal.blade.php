<div class="ticket-modal-overlay" id="applyKursusModal">
    <div class="ticket-modal" style="max-width: 700px;">
        <div class="ticket-modal-header">
            <h3 id="applyKursusTitle">Mohon Kursus</h3>
            <button class="ticket-modal-close" type="button" onclick="closeModal('applyKursusModal')">×</button>
        </div>
        <div class="ticket-modal-body">
            <form id="applyKursusForm" method="POST" action="">
                @csrf

                <div class="form-section">
                    <div class="section-label">Maklumat Pemohon</div>
                    <div class="field-row">
                        <div class="field">
                            <label>Nama</label>
                            <input type="text" value="{{ $bookingUser?->name }}" disabled class="is-readonly-field">
                        </div>
                        <div class="field">
                            <label>Jawatan</label>
                            <input type="text" value="{{ $bookingUser?->jawatan }}" disabled class="is-readonly-field">
                        </div>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label>Bahagian</label>
                            <input type="text" value="{{ $bookingUser?->bahagian }}" disabled class="is-readonly-field">
                        </div>
                        <div class="field">
                            <label>Telefon</label>
                            <input type="text" value="{{ $bookingUser?->phone }}" disabled class="is-readonly-field">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-label">Maklumat Penyelia</div>
                    <div class="field-row">
                        <div class="field">
                            <label>Nama Penyelia</label>
                            <input type="text" value="{{ $bookingUser?->supervisor?->name ?? 'Tiada penyelia didaftarkan' }}" disabled class="is-readonly-field">
                        </div>
                        <div class="field">
                            <label>Jawatan Penyelia</label>
                            <input type="text" value="{{ $bookingUser?->supervisor?->jawatan }}" disabled class="is-readonly-field">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-label">Keterangan Tugas</div>
                    <div class="field">
                        <label for="keterangan_tugas">Nyatakan keterangan tugas semasa (maksimum 250 aksara)</label>
                        <textarea id="keterangan_tugas" name="keterangan_tugas" maxlength="250" required oninput="document.getElementById('keteranganCount').textContent = this.value.length"></textarea>
                        <small><span id="keteranganCount">0</span>/250 aksara</small>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-label">Pengesahan</div>
                    <label class="apply-check-row">
                        <input type="checkbox" name="is_kelulusan_penyelia" value="1" class="apply-confirm-check" required>
                        Saya telah mendapat kelulusan <span style="text-transform: uppercase; font-weight: bold;">penyelia</span> saya untuk memohon kursus ini.
                    </label>
                    <label class="apply-check-row">
                        <input type="checkbox" name="is_pengakuan_benar" value="1" class="apply-confirm-check" required>
                        Saya mengaku bahawa keterangan tugas yang dinyatakan di atas adalah <span style="text-transform: uppercase; font-weight: bold;">benar.</span>
                    </label>
                    <label class="apply-check-row">
                        <input type="checkbox" name="is_bersetuju_syarat" value="1" class="apply-confirm-check" required>
                        Saya telah membaca dan faham syarat permohonan kursus ini.
                    </label>
                </div>

                <div class="form-footer">
                    <button type="button" class="btn-back" onclick="closeModal('applyKursusModal')">Batal</button>
                    <button type="submit" id="applyKursusSubmit" class="btn-submit" disabled>Mohon</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openApplyModal(kursusId, kursusTitle) {
        document.getElementById('applyKursusTitle').textContent = kursusTitle;
        const action = @json(route('kursus.apply', ['kursus' => '__ID__']));
        document.getElementById('applyKursusForm').setAttribute('action', action.replace('__ID__', kursusId));
        openModal('applyKursusModal');
    }

    (function () {
        const checks = document.querySelectorAll('#applyKursusForm .apply-confirm-check');
        const submitBtn = document.getElementById('applyKursusSubmit');

        function refreshSubmitState() {
            submitBtn.disabled = ![...checks].every((check) => check.checked);
        }

        checks.forEach((check) => check.addEventListener('change', refreshSubmitState));
    })();
</script>
