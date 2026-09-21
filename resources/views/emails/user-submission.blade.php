<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
        <link rel="icon" href="{{ asset('images/logo-icon.png')}}">

</head>
<body>
<div class="container">
    <div class="header">
    <a href="https://i-fds.net"><h1>Jabatan Hutan Sarawak</h1></a>
        <p> Hub Aplikasi Perkhidmatan Atas Talian</p>
    </div>
    <div class="body">
        <p>Salam hormat <strong>{{ $permohonan->nama }}</strong>,</p>
        <p>Permohonan muat naik portal anda telah berjaya dihantar dan sedang menunggu kelulusan penyelia bahagian anda.</p>

        <div class="ticket-box">
            <p>No. Rujukan Anda</p>
            <h2 id="tiket-no" onclick="this.focus(); document.execCommand('selectAll')" 
                style="cursor:pointer; user-select:all; -webkit-user-select:all;"
                title="Klik untuk pilih">{{ $permohonan->no_tiket }}</h2>
            <p style="font-size:11px; color:#777; margin-top:4px;">Klik No. Rujukan untuk memilih, kemudian salin.</p>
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
            <span class="detail-label">Jenis Kandungan</span>
            <span class="detail-value">{{ $permohonan->jenis_kandungan }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Tarikh Hantar</span>
            <span class="detail-value">{{ \Carbon\Carbon::parse($permohonan->created_at)->format('d/m/Y H:i') }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status Semasa</span>
            <span class="detail-value">Pending — Menunggu Kelulusan Penyelia</span>
        </div>

        <p style="margin-top:1rem;">Simpan No. Rujukan ini untuk menyemak status permohonan anda.</p>

        <a href="{{ url('/semak-tiket') }}" class="btn">Semak Status Permohonan</a>
    </div>
    <div class="footer">
        Emel ini dihantar secara automatik oleh Hub Aplikasi Perkhidmatan Atas Talian Jabatan Hutan Sarawak. Sila jangan balas emel ini.
    </div>
</div>
</body>
</html>