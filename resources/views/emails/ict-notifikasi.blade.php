@php
    // attachments may come back as an array or as a JSON string, depending on how it was saved
    $attachments = $complaint->attachments;
    if (is_string($attachments)) {
        $attachments = json_decode($attachments, true);
    }
    $attachmentCount = is_array($attachments) ? count($attachments) : 0;
@endphp
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>[Aduan ICT Baharu] {{ $kategoriLabel }} — {{ $noTiket }}</title>
</head>
<body style="margin:0; padding:0; background:#eef1f0; font-family:Arial, Helvetica, sans-serif; color:#1a1a1a;">

<!-- Preview text (shown in the inbox list) -->
<div style="display:none; max-height:0; overflow:hidden; font-size:1px; line-height:1px; color:#eef1f0;">
  Aduan baharu kategori {{ $kategoriLabel }} daripada {{ $complaint->nama }}@if($complaint->bahagian) ({{ $complaint->bahagian }})@endif memerlukan tindakan anda.
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef1f0;">
<tr><td align="center" style="padding:24px 12px;">

  <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background:#ffffff; border:1px solid #dde8e1; border-radius:10px;">

    <!-- Header -->
    <tr>
      <td style="background:#1a4731; padding:20px 24px; border-radius:10px 10px 0 0;">
        <div style="font-size:16px; font-weight:bold; color:#ffffff;">Jabatan Hutan Sarawak</div>
        <div style="font-size:12px; color:#c9d9cf; margin-top:4px;">Hub Aplikasi Perkhidmatan Atas Talian &middot; Notifikasi Aduan ICT</div>
      </td>
    </tr>

    @if($isTest)
    <tr>
      <td style="background:#e8f1fb; border-bottom:1px solid #bcd3ee; padding:10px 24px; font-size:13px; color:#1e4a7a;">
        <strong>EMEL UJIAN</strong> &mdash; ini hanya contoh untuk menyemak emel ini sampai ke peti masuk anda. Tiada aduan sebenar.
      </td>
    </tr>
    @endif

    <!-- Alert strip -->
    <tr>
      <td style="background:#fff7e0; border-bottom:1px solid #f1dfa5; padding:12px 24px; font-size:13px; color:#7a5200;">
        <strong>Aduan baharu</strong> dalam kategori yang anda dilantik untuk dipantau:
        <span style="display:inline-block; background:#d99a1c; color:#ffffff; font-weight:bold; font-size:12px; padding:2px 10px; border-radius:99px; margin-left:4px;">{{ $kategoriLabel }}</span>
      </td>
    </tr>

    <!-- Body -->
    <tr>
      <td style="padding:24px;">

        <p style="margin:0 0 16px; font-size:14px; line-height:1.6;">
          Salam hormat <strong>{{ $recipient->nama }}</strong>,
        </p>
        <p style="margin:0 0 20px; font-size:14px; line-height:1.6;">
          Satu aduan kerosakan ICT baharu telah dihantar melalui Hub Aplikasi. Butiran aduan adalah seperti berikut:
        </p>

        <!-- Ticket number -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f7f4; border:1px solid #dde8e1; border-radius:8px; margin-bottom:20px;">
          <tr>
            <td align="center" style="padding:14px;">
              <div style="font-size:12px; color:#777777;">No. Rujukan Aduan</div>
              <div style="font-size:22px; font-weight:bold; color:#1a4731; letter-spacing:1px; margin-top:4px;">{{ $noTiket }}</div>
            </td>
          </tr>
        </table>

        <!-- Details -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:13px; line-height:1.5;">
          <tr>
            <td colspan="2" style="padding:0 0 6px; font-size:11px; font-weight:bold; letter-spacing:0.06em; text-transform:uppercase; color:#1a4731; border-bottom:2px solid #1a4731;">Maklumat Aduan</td>
          </tr>
          <tr>
            <td width="170" style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Kategori Masalah</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee; font-weight:bold;">{{ $kategoriLabel }}@if($complaint->kategori_masalah === 'lain' && filled($complaint->masalah_lain)) &mdash; {{ $complaint->masalah_lain }}@endif</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Tarikh &amp; Masa Hantar</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ \Carbon\Carbon::parse($complaint->created_at ?? now())->format('d/m/Y, H:i') }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Keterangan</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{!! filled($complaint->keterangan_kerosakan) ? nl2br(e($complaint->keterangan_kerosakan)) : '-' !!}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Lampiran</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $attachmentCount > 0 ? $attachmentCount . ' fail (boleh dilihat dalam sistem)' : 'Tiada' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Status Semasa</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;"><span style="display:inline-block; background:#eeeeee; color:#555555; font-weight:bold; font-size:12px; padding:2px 10px; border-radius:99px;">{{ $complaint->status ?: 'Belum Selesai' }}</span></td>
          </tr>

          <tr><td colspan="2" style="height:18px;"></td></tr>

          <tr>
            <td colspan="2" style="padding:0 0 6px; font-size:11px; font-weight:bold; letter-spacing:0.06em; text-transform:uppercase; color:#1a4731; border-bottom:2px solid #1a4731;">Maklumat Pengadu</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Nama</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $complaint->nama }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Jawatan</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $complaint->jawatan ?: '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Bahagian / Unit</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $complaint->bahagian ?: '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Wilayah</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $complaint->wilayah ?: '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">No. Telefon</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $complaint->telefon ?: '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Emel</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $complaint->emel ?: '-' }}</td>
          </tr>
          @if(in_array($complaint->kategori_masalah, ['CPU', 'Monitor'], true))
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">No. Siri</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $complaint->no_siri ?: '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Jenama</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $complaint->jenama ?: '-' }}</td>
          </tr>
          @endif
        </table>

        <!-- Button (table-based so it renders in Outlook) -->
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px;">
          <tr>
            <td style="background:#1a4731; border-radius:8px;">
              <a href="{{ url('/admin/ict-aduan') }}" style="display:inline-block; padding:11px 26px; font-size:13px; font-weight:bold; color:#ffffff; text-decoration:none;">Buka Senarai Aduan</a>
            </td>
          </tr>
        </table>
        <p style="margin:12px 0 0; font-size:12px; color:#777777; line-height:1.5;">
          Log masuk sebagai admin untuk melihat lampiran, mengemas kini status dan menambah catatan.
        </p>

      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="background:#f9fafb; border-top:1px solid #eeeeee; padding:16px 24px; font-size:11px; line-height:1.6; color:#888888; border-radius:0 0 10px 10px;">
        Anda menerima emel ini kerana anda didaftarkan untuk menerima notifikasi aduan kategori <strong>{{ implode(', ', $recipient->kategoriLabels()) }}</strong>.
        Untuk menukar atau berhenti menerima notifikasi, sila hubungi Admin Utama Hub Aplikasi.<br>
        Emel ini dihantar secara automatik oleh Hub Aplikasi Atas Talian Jabatan Hutan Sarawak. Sila jangan balas emel ini.
      </td>
    </tr>

  </table>

</td></tr>
</table>
</body>
</html>
