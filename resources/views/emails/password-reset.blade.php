<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tetapkan Semula Kata Laluan</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <p>Salam hormat {{ $user->name }},</p>
    <p>Kami menerima permintaan untuk menetapkan semula kata laluan anda untuk akaun di i-fds.net.</p>
    <p>Sila klik butang di bawah untuk menetapkan kata laluan baharu:</p>
    <p>
        <a href="{{ $resetUrl }}" style="display: inline-block; padding: 10px 20px; background-color: #2563eb; color: #fff; text-decoration: none; border-radius: 4px;">
            Tetapkan Semula Kata Laluan
        </a>
    </p>
    <p>Jika anda tidak membuat permintaan ini, anda boleh mengabaikan emel ini.</p>
    <p>Terima kasih,<br>Forest Forms</p>
</body>
</html>
