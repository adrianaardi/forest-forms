<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
</head>
<body>
<div class="container">
    <div class="header">
    <a href="https://i-fds.net"><h1>Jabatan Hutan Sarawak</h1></a>
        <p>Sistem Tempahan Bilik Mesyuarat — Reset Kata Laluan</p>
    </div>
    <div class="body">
        <p>Salam hormat <strong>{{ $user->name }}</strong>,</p>
        <p>Kami menerima permintaan untuk menetapkan semula kata laluan akaun anda. Klik butang di bawah untuk meneruskan.</p>
        <a href="{{ $resetUrl }}" class="btn">Reset Kata Laluan</a>
        <p class="note">Pautan ini akan tamat tempoh dalam 60 minit. Jika anda tidak membuat permintaan ini, sila abaikan emel ini.</p>
    </div>
    <div class="footer">
        Emel ini dihantar secara automatik. Sila jangan balas emel ini.
    </div>
</div>
</body>
</html>