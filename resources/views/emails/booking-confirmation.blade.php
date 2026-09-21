<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
</head>
<body>
<div class="container">
    <div class="header">
    <a href="https://i-fds.net"><h1>Jabatan Hutan Sarawak</h1></a>
        <p> Hub Aplikasi Perkhidmatan Atas Talian</p>
    </div>
    <div class="body">
        <p>Salam hormat <strong>{{ $user->name }}</strong>,</p>
        <p>Tempahan bilik mesyuarat anda telah berjaya disahkan.</p>

        <div class="detail-box">
            <div class="detail-row">
                <span class="detail-label">Tajuk Mesyuarat</span>
                <span class="detail-value">{{ $booking->tajuk_mesyuarat }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Bilik</span>
                <span class="detail-value">{{ $bilik->nama_bilik }} — {{ $bilik->aras }}, {{ $bilik->wing }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tarikh</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($booking->tarikh)->format('d/m/Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Masa</span>
                <span class="detail-value">{{ substr($booking->masa_mula, 0, 5) }} – {{ substr($booking->masa_tamat, 0, 5) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Nama Pemohon</span>
                <span class="detail-value">{{ $user->name }} ({{ $user->bahagian ?? '-' }})</span>
            </div>
        </div>

        <p style="margin-top:1.5rem; font-size:12px; color:#999;">Jika anda tidak membuat tempahan ini, sila abaikan emel ini.</p>
    </div>
    <div class="footer">
        Emel ini dihantar secara automatik oleh Sistem Tempahan Bilik Mesyuarat Jabatan Hutan Sarawak. Sila jangan balas emel ini.
    </div>
</div>
</body>
</html>