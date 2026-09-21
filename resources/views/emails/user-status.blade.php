<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="{{ asset('images/logo-icon.png')}}">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Jabatan Hutan Sarawak</h1>
        <p>Sistem Perkhidmatan Dalaman — Kemaskini Status Permohonan</p>
    </div>
    <div class="body">
        <p>Salam hormat <strong>{{ $permohonan->nama }}</strong>,</p>

        @if($permohonan->status === 'Diluluskan')
            <p>Permohonan muat naik portal anda telah <strong>diluluskan</strong> oleh penyelia bahagian.</p>
        @else
            <p>Permohonan muat naik portal anda sedang <strong>dalam semakan</strong> oleh penyelia bahagian.</p>
        @endif

        <div class="detail-row">
            <span class="detail-label">No. Tiket</span>
            <span class="detail-value">
                <span style="user-select:all; -webkit-user-select:all; cursor:pointer;" title="Klik untuk pilih">{{ $permohonan->no_tiket }}</span>
                <span style="font-size:11px; color:#777;"> — klik untuk pilih</span>
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Tajuk Maklumat</span>
            <span class="detail-value">{{ $permohonan->tajuk_maklumat }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Bahagian / Unit</span>
            <span class="detail-value">{{ $permohonan->bahagian_nama }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value">
                @if($permohonan->status === 'Diluluskan')
                    <span class="status-lulus">Diluluskan</span>
                @else
                    <span class="status-semakan">Dalam Semakan</span>
                @endif
            </span>
        </div>

        @if($permohonan->catatan_semakan)
        <div class="detail-row" style="margin-top:0.5rem;">
            <span class="detail-label">Catatan Penyelia</span>
            <span class="detail-value"></span>
        </div>
        <div class="remarks-box">{{ $permohonan->catatan_semakan }}</div>
        @endif

        <a href="{{ url('/semak-tiket') }}" class="btn">Semak Status Permohonan</a>
    </div>
    <div class="footer">
        Emel ini dihantar secara automatik oleh Sistem Perkhidmatan Dalaman Jabatan Hutan Sarawak. Sila jangan balas emel ini.
    </div>
</div>
</body>
</html>