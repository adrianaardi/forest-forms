<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Kursus - Mohon Kursus Peribadi</title>
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
<x-header />
<x-navbar :breadcrumbs="[['label' => 'Katalog Kursus', 'url' => route('kursus.index')], ['label' => 'Kursus Peribadi']]" />

<div class="pg-body">
    <div class="form-card">
        <div class="form-card-header">
            <h2>Mohon Kursus Peribadi</h2>
            <p>Gunakan borang ini untuk memohon kursus yang tidak disenaraikan dalam katalog rasmi.</p>
        </div>

        <form method="POST" action="{{ route('kursus.kursus-peribadi.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Section 1: Maklumat Pemohon -->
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

            <!-- Section 2: Maklumat Asas -->
            <div class="form-section">
                <div class="section-label">Maklumat Asas</div>
                
                    <div class="field">
                        <label>Tajuk <span class="required-mark">*</span></label>
                        <input type="text" name="tajuk" value="{{ old('tajuk') }}" required>
                    </div>

                <div class="field-row">
                    <div class="field">
                        <label>Penganjur <span class="required-mark">*</span></label>
                        <input type="text" name="penganjur" value="{{ old('penganjur') }}" required>
                    </div>
                    <div class="field">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" value="{{ old('lokasi') }}" required>
                        @error('lokasi') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label>Tarikh Mula</label>
                        <input type="date" name="tarikh_mula" value="{{ old('tarikh_mula') }}" required>
                    </div>
                    <div class="field">
                        <label>Tarikh Tamat</label>
                        <input type="date" name="tarikh_tamat" value="{{ old('tarikh_tamat') }}" required>
                    </div>
                </div>

                <div class="field">
                    <label>Lokasi Kursus <span class="required-mark">*</span></label>
                    <select name="is_dalam_sarawak" required>
                        <option value="1" {{ old('is_dalam_sarawak') ? 'selected' : '' }}>Di Dalam Sarawak</option>
                        <option value="0" {{ !old('is_dalam_sarawak') ? 'selected' : '' }}>Di Luar Sarawak</option>
                    </select>
                </div>

                <div class="field">
                    <label>Kos Yuran (RM)</label>
                    <input type="number" step="0.01" min="0" name="yuran" value="{{ old('yuran') }}" placeholder="cth: 1500.00">
                    @error('yuran') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label>Keterangan Tugas</label>
                    <textarea name="keterangan_tugas" rows="4" placeholder="Nyatakan justifikasi / keterangan tugas berkaitan kursus ini">{{ old('keterangan_tugas') }}</textarea>
                    @error('keterangan_tugas') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Section 3: Pegawai Turut Serta -->
            <div class="form-section">
                <div class="section-label">Pegawai Turut Serta</div>

                <div class="field">
                    <label>Pegawai Lain Yang Turut Serta &amp; Gred (Jika Ada)</label>
                    <div id="pegawai-turut-serta-list" class="repeatable-list">
                        @php $pegawaiList = old('pegawai_turut_serta', ['']); @endphp
                        @foreach($pegawaiList as $item)
                            <div class="repeatable-row">
                                <input type="text" name="pegawai_turut_serta[]" value="{{ $item }}" placeholder="Nama dan gred pegawai">
                                <button type="button" class="repeatable-btn repeatable-remove" aria-label="Buang">-</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" id="add-pegawai-btn" class="repeatable-btn repeatable-add">+ Tambah Pegawai</button>
                </div>
            </div>

            <!-- Section 4: Muat Naik Dokumen -->
            <div class="form-section">
                <div class="section-label">Lampiran Dokumen</div>

                <div class="field-row">
                    <div class="field">
                        <label for="katalog">Katalog Kursus (Jika Ada)</label>
                        <input type="file" id="katalog" name="katalog" accept=".pdf,.jpg,.jpeg,.png">
                        @error('katalog') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label for="surat_jemputan">Surat Jemputan (Jika Ada)</label>
                        <input type="file" id="surat_jemputan" name="surat_jemputan" accept=".pdf,.jpg,.jpeg,.png">
                        @error('surat_jemputan') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="field">
                    <label for="sebut_harga">Sebut Harga (Jika Ada)</label>
                    <input type="file" id="sebut_harga" name="sebut_harga" accept=".pdf,.jpg,.jpeg,.png">
                    @error('sebut_harga') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Section 5: Pengesahan & Syarat -->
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

            <!-- Form Action Footer -->
            <div class="form-footer">
                <a href="{{ route('kursus.index') }}" class="btn-back">Batal</a>
                <button type="submit" class="btn-submit">Hantar Permohonan</button>
            </div>
        </form>
    </div>
</div>

<x-footer />

<script>
document.getElementById('add-pegawai-btn').addEventListener('click', function () {
    const list = document.getElementById('pegawai-turut-serta-list');
    const row = document.createElement('div');
    row.className = 'repeatable-row';
    row.innerHTML = `
        <input type="text" name="pegawai_turut_serta[]" placeholder="Nama dan gred pegawai">
        <button type="button" class="repeatable-btn repeatable-remove" aria-label="Buang">-</button>
    `;
    list.appendChild(row);
});

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('repeatable-remove')) {
        const list = document.getElementById('pegawai-turut-serta-list');
        if (list.querySelectorAll('.repeatable-row').length > 1) {
            e.target.closest('.repeatable-row').remove();
        } else {
            e.target.closest('.repeatable-row').querySelector('input').value = '';
        }
    }
});
</script>
</body>
</html>