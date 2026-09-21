<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
</head>
<body>
<div class="container">
    <div class="header">
        <a href="https://i-fds.net"><h1>Jabatan Hutan Sarawak</h1></a>
        <p>Pengesahan Akaun melalui Emel</p>
    </div>
    <div class="body">
        <p>Salam hormat <strong>{{ $user->name }}</strong>,</p>
        <p>Terima kasih kerana mendaftar akaun anda. Sila klik butang di bawah untuk mengesahkan emel anda.</p>
        <a href="{{ $verifyUrl }}" class="btn">Sahkan Emel</a>
        <p class="note">Akaun anda hanya boleh log masuk selepas emel disahkan. Jika anda tidak membuat pendaftaran ini, sila abaikan emel ini.</p>
    </div>
    <div class="footer">
        Emel ini dihantar secara automatik. Sila jangan balas emel ini.
    </div>
</div>
</body>
</html>
