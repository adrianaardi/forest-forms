@php
    $kursus = $kursus ?? null;
    $objektifText = $kursus?->objektif ? implode("\n", $kursus->objektif) : '';
    $coordinatorsJson = $kursus?->coordinators ? json_encode($kursus->coordinators) : '[]';
    $modulesJson = $kursus?->modules ? json_encode($kursus->modules) : '[]';
@endphp

<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="form-card">
    @csrf
    @if($kursus)
        @method('PUT')
    @endif

    <div class="form-card-header">
        <h2>{{ $kursus ? 'Kemaskini Kursus' : 'Tambah Kursus Baharu' }}</h2>
        <p>Isi maklumat kursus untuk diterbitkan dalam katalog kursus.</p>
    </div>

    <div class="form-section">
        <div class="section-label">Maklumat Asas</div>
        <div class="field-row">
            <div class="field">
                <label>Kod Kursus</label>
                <input type="text" name="kod_kursus" value="{{ old('kod_kursus', $kursus?->kod_kursus) }}">
            </div>
            <div class="field">
                <label>Tajuk <span class="required-mark">*</span></label>
                <input type="text" name="tajuk" value="{{ old('tajuk', $kursus?->tajuk) }}" required>
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label>Penganjur <span class="required-mark">*</span></label>
                <input type="text" name="penganjur" value="{{ old('penganjur', $kursus?->penganjur) }}" required>
            </div>
            <div class="field">
                <label>Lokasi <span class="required-mark">*</span></label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $kursus?->lokasi) }}" required>
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label>Anjuran Bahagian</label>
                <input type="text" name="anjuran_bahagian" value="{{ old('anjuran_bahagian', $kursus?->anjuran_bahagian) }}">
            </div>
            <div class="field">
                <label>Anjuran Jabatan</label>
                <input type="text" name="anjuran_jabatan" value="{{ old('anjuran_jabatan', $kursus?->anjuran_jabatan) }}">
            </div>
        </div>
        <div class="field">
            <label>Anjuran Kementerian</label>
            <input type="text" name="anjuran_kementerian" value="{{ old('anjuran_kementerian', $kursus?->anjuran_kementerian) }}">
        </div>
    </div>

    <div class="form-section">
        <div class="section-label">Kandungan Kursus</div>
        <div class="field">
            <label>Ringkasan <span class="required-mark">*</span></label>
            <textarea name="ringkasan" maxlength="1200" required>{{ old('ringkasan', $kursus?->ringkasan) }}</textarea>
        </div>
        <div class="field">
            <label>Sinopsis</label>
            <textarea name="sinopsis" maxlength="5000">{{ old('sinopsis', $kursus?->sinopsis) }}</textarea>
        </div>
        <div class="field">
            <label>Objektif (satu objektif setiap baris)</label>
            <textarea name="objektif" maxlength="3000">{{ old('objektif', $objektifText) }}</textarea>
        </div>
        <div class="field">
            <label>Syarat Tambahan</label>
            <textarea name="syarat_tambahan" maxlength="2000">{{ old('syarat_tambahan', $kursus?->syarat_tambahan) }}</textarea>
        </div>
        <div class="field">
            <label>Poster Kursus</label>
            <small>Hanya fail imej diterima, 404.5 x 160.</small>
            <input type="file" name="poster" accept="image/*">
            @if($kursus?->poster_path)
                <small>Poster semasa akan dikekalkan jika tiada fail baharu dimuat naik.</small>
            @endif
        </div>
    </div>

    <div class="form-section">
        <div class="section-label">Tarikh &amp; Kapasiti</div>
        <div class="field-row">
            <div class="field">
                <label>Tarikh Mula <span class="required-mark">*</span></label>
                <input type="date" name="tarikh_mula" value="{{ old('tarikh_mula', optional($kursus?->tarikh_mula)->format('Y-m-d')) }}" required>
            </div>
            <div class="field">
                <label>Tarikh Tamat <span class="required-mark">*</span></label>
                <input type="date" name="tarikh_tamat" value="{{ old('tarikh_tamat', optional($kursus?->tarikh_tamat)->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label>Tarikh Buka Permohonan</label>
                <input type="date" name="tarikh_buka_permohonan" value="{{ old('tarikh_buka_permohonan', optional($kursus?->tarikh_buka_permohonan)->format('Y-m-d')) }}">
            </div>
            <div class="field">
                <label>Tarikh Tutup Permohonan</label>
                <input type="date" name="tarikh_tutup_permohonan" value="{{ old('tarikh_tutup_permohonan', optional($kursus?->tarikh_tutup_permohonan)->format('Y-m-d')) }}">
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label>Jumlah Tempat <span class="required-mark">*</span></label>
                <input type="number" name="jumlah_tempat" min="1" max="999" value="{{ old('jumlah_tempat', $kursus?->jumlah_tempat) }}" required>
            </div>
            <div class="field">
                <label>Yuran (RM)</label>
                <input type="number" name="yuran" min="0" max="999999.99" step="0.01" value="{{ old('yuran', $kursus?->yuran) }}">
            </div>
        </div>
        <div class="field">
            <label>Lokasi Kursus <span class="required-mark">*</span></label>
            <select name="is_dalam_sarawak" required>
                <option value="1" {{ old('is_dalam_sarawak', $kursus?->is_dalam_sarawak ?? true) ? 'selected' : '' }}>Di Dalam Sarawak</option>
                <option value="0" {{ !old('is_dalam_sarawak', $kursus?->is_dalam_sarawak ?? true) ? 'selected' : '' }}>Di Luar Sarawak</option>
            </select>
        </div>
    </div>

    <div class="form-section">
        <div class="section-label">Penyelaras Program</div>
        <div id="coordinator-rows"></div>
        <button type="button" class="table-btn table-btn-neutral" id="addCoordinatorRow">+ Tambah Penyelaras</button>
        <input type="hidden" name="coordinators" id="coordinatorsInput">
    </div>

    <div class="form-section">
        <div class="section-label">Modul / Topik</div>
        <div id="module-days"></div>
        <button type="button" class="table-btn table-btn-neutral" id="addModuleDay">+ Tambah Hari</button>
        <input type="hidden" name="modules" id="modulesInput">
    </div>

    <div class="form-footer">
    <div class="footer-left">
        @if(isset($kursus) && $kursus->exists)
            <button type="button" 
                    class="btn-delete" 
                    onclick="if(confirm('Adakah anda pasti mahu memadam kursus ini? Tindakan ini tidak boleh dibatalkan.')) { document.getElementById('delete-kursus-form').submit(); }">
                Padam Kursus
            </button>
        @endif
    </div>

    <div class="footer-right">
        <a href="{{ isset($kursus) && $kursus->exists ? route('kursus.show', $kursus) : route('kursus.index') }}" class="btn-back">
            Batal
        </a>
        <button type="submit" class="btn-submit">
            {{ isset($kursus) && $kursus->exists ? 'Kemaskini Kursus' : 'Terbitkan Kursus' }}
        </button>
    </div>
</div>
</form>

@if(isset($kursus) && $kursus->exists)
    <form id="delete-kursus-form" action="{{ route('kursus.destroy', $kursus) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endif

<script>
(function () {
    const coordinatorRows = document.getElementById('coordinator-rows');
    const moduleDays = document.getElementById('module-days');
    const coordinatorsInput = document.getElementById('coordinatorsInput');
    const modulesInput = document.getElementById('modulesInput');

    // Fungsi utama untuk mengumpul data & kemaskini input hidden
    function syncDataToInputs() {
        if (!coordinatorRows || !moduleDays) return;

        // 1. Kumpul Data Penyelaras
        const coordinators = [...coordinatorRows.children].map(row => ({
            name: row.querySelector('.coord-name')?.value.trim() || '',
            phone: row.querySelector('.coord-phone')?.value.trim() || '',
            email: row.querySelector('.coord-email')?.value.trim() || '',
        })).filter(c => c.name !== '');

        // 2. Kumpul Data Modul / Sesi
        const modules = [...moduleDays.children].map(day => ({
            hari: day.querySelector('.day-hari')?.value.trim() || '',
            tarikh: day.querySelector('.day-tarikh')?.value.trim() || '',
            sessions: [...day.querySelectorAll('.day-sessions > .course-repeater-row')].map(row => ({
                masa: row.querySelector('.session-masa')?.value.trim() || '',
                topik: row.querySelector('.session-topik')?.value.trim() || '',
            })).filter(s => s.masa !== '' || s.topik !== ''),
        })).filter(d => d.hari !== '');

        // 3. Masukkan nilai JSON ke input hidden
        coordinatorsInput.value = JSON.stringify(coordinators);
        modulesInput.value = JSON.stringify(modules);
    }

    // Template Penyelaras Row
    function coordinatorRowTemplate(data = {}) {
        const row = document.createElement('div');
        row.className = 'field-row course-repeater-row';
        row.innerHTML = `
            <div class="field"><input type="text" class="coord-name" placeholder="Nama" value="${data.name ?? ''}"></div>
            <div class="field"><input type="text" class="coord-phone" placeholder="Telefon" value="${data.phone ?? ''}"></div>
            <div class="field"><input type="text" class="coord-email" placeholder="Emel" value="${data.email ?? ''}"></div>
            <button type="button" class="table-btn table-btn-danger remove-row">Buang</button>
        `;
        row.querySelectorAll('input').forEach(input => input.addEventListener('input', syncDataToInputs));
        row.querySelector('.remove-row').addEventListener('click', () => {
            row.remove();
            syncDataToInputs();
        });
        return row;
    }

    // Template Sesi Row
    function sessionRowTemplate(data = {}) {
        const row = document.createElement('div');
        row.className = 'field-row course-repeater-row';
        row.innerHTML = `
            <div class="field"><input type="text" class="session-masa" placeholder="Masa/Sesi" value="${data.masa ?? ''}"></div>
            <div class="field"><input type="text" class="session-topik" placeholder="Topik" value="${data.topik ?? ''}"></div>
            <button type="button" class="table-btn table-btn-danger remove-row">Buang</button>
        `;
        row.querySelectorAll('input').forEach(input => input.addEventListener('input', syncDataToInputs));
        row.querySelector('.remove-row').addEventListener('click', () => {
            row.remove();
            syncDataToInputs();
        });
        return row;
    }

    // Template Modul/Hari
    function moduleDayTemplate(data = {}) {
        const day = document.createElement('div');
        day.className = 'course-module-day-editor';
        day.innerHTML = `
            <div class="field-row">
                <div class="field"><input type="text" class="day-hari" placeholder="Hari (cth: Hari Pertama)" value="${data.hari ?? ''}"></div>
                <div class="field"><input type="text" class="day-tarikh" placeholder="Tarikh" value="${data.tarikh ?? ''}"></div>
                <button type="button" class="table-btn table-btn-danger remove-day">Buang Hari</button>
            </div>
            <div class="day-sessions"></div>
            <button type="button" class="table-btn table-btn-neutral add-session">+ Tambah Sesi</button>
        `;
        const sessionsWrap = day.querySelector('.day-sessions');
        (data.sessions ?? []).forEach(session => sessionsWrap.appendChild(sessionRowTemplate(session)));
        
        day.querySelectorAll('input').forEach(input => input.addEventListener('input', syncDataToInputs));
        day.querySelector('.add-session').addEventListener('click', () => {
            sessionsWrap.appendChild(sessionRowTemplate());
            syncDataToInputs();
        });
        day.querySelector('.remove-day').addEventListener('click', () => {
            day.remove();
            syncDataToInputs();
        });
        return day;
    }

    // Event Listener Butang "+ Tambah Penyelaras" & "+ Tambah Hari"
    document.getElementById('addCoordinatorRow')?.addEventListener('click', () => {
        coordinatorRows.appendChild(coordinatorRowTemplate());
        syncDataToInputs();
    });

    document.getElementById('addModuleDay')?.addEventListener('click', () => {
        moduleDays.appendChild(moduleDayTemplate());
        syncDataToInputs();
    });

    // Populate data jika sedia ada (Edit Mode)
    const initialCoordinators = @json($kursus?->coordinators ?? []);
    const initialModules = @json($kursus?->modules ?? []);

    if (Array.isArray(initialCoordinators)) {
        initialCoordinators.forEach(c => coordinatorRows.appendChild(coordinatorRowTemplate(c)));
    }
    if (Array.isArray(initialModules)) {
        initialModules.forEach(d => moduleDays.appendChild(moduleDayTemplate(d)));
    }

    // Kemaskini awal sekali semasa halaman dimuatkan
    syncDataToInputs();

    // Sandaran terakhir: sync semula betul-betul sebelum borang dihantar
    const form = coordinatorsInput.closest('form');
    if (form) {
        form.addEventListener('submit', syncDataToInputs);
    }
})();
</script>
