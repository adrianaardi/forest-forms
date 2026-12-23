<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengesahan Permohonan Muat Naik — {{ $permohonan->no_tiket }}</title>
</head>
<body style="margin:0; padding:0; background:#eef1f0; font-family:Arial, Helvetica, sans-serif; color:#1a1a1a;">

<!-- Preview text (shown in the inbox list) -->
<div style="display:none; max-height:0; overflow:hidden; font-size:1px; line-height:1px; color:#eef1f0;">
  Permohonan anda telah diterima. No. Rujukan: {{ $permohonan->no_tiket }}.
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef1f0;">
<tr><td align="center" style="padding:24px 12px;">

  <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background:#ffffff; border:1px solid #dde8e1; border-radius:10px;">

    <!-- Header -->
    <tr>
      <td style="background:#1a4731; padding:20px 24px; border-radius:10px 10px 0 0;">
        <div style="font-size:16px; font-weight:bold; color:#ffffff;">Jabatan Hutan Sarawak</div>
        <div style="font-size:12px; color:#c9d9cf; margin-top:4px;">Hub Aplikasi Perkhidmatan Atas Talian &middot; Portal Muat Naik</div>
      </td>
    </tr>

    <!-- Status strip -->
    <tr>
      <td style="background:#edf7f0; border-bottom:1px solid #cfe6d6; color:#1a4731; padding:12px 24px; font-size:13px;">
        <strong>Permohonan anda telah berjaya dihantar</strong> dan sedang menunggu kelulusan penyelia bahagian.
      </td>
    </tr>

    <!-- Body -->
    <tr>
      <td style="padding:24px;">

        <p style="margin:0 0 16px; font-size:14px; line-height:1.6;">
          Salam hormat <strong>{{ $permohonan->nama }}</strong>,
        </p>
        <p style="margin:0 0 20px; font-size:14px; line-height:1.6;">
          Terima kasih. Permohonan muat naik portal anda telah diterima. Butiran permohonan adalah seperti berikut:
        </p>

        <!-- Ticket number -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f7f4; border:1px solid #dde8e1; border-radius:8px; margin-bottom:20px;">
          <tr>
            <td align="center" style="padding:14px;">
              <div style="font-size:12px; color:#777777;">No. Rujukan Anda</div>
              <div style="font-size:22px; font-weight:bold; color:#1a4731; letter-spacing:1px; margin-top:4px;">{{ $permohonan->no_tiket }}</div>
              <div style="font-size:11px; color:#777777; margin-top:6px;">Simpan No. Rujukan ini untuk menyemak status permohonan anda.</div>
            </td>
          </tr>
        </table>

        <!-- Details -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:13px; line-height:1.5;">
          <tr>
            <td colspan="2" style="padding:0 0 6px; font-size:11px; font-weight:bold; letter-spacing:0.06em; text-transform:uppercase; color:#1a4731; border-bottom:2px solid #1a4731;">Maklumat Permohonan</td>
          </tr>
          <tr>
            <td width="170" style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Tajuk Maklumat</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;"><strong>{{ $permohonan->tajuk_maklumat }}</strong></td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Jenis Kandungan</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $permohonan->jenis_kandungan }}@if(filled($permohonan->kandungan_lain)) &mdash; {{ $permohonan->kandungan_lain }}@endif</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Jenis Pengemaskinian</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $permohonan->jenis_pengemaskinian }}@if(filled($permohonan->pengemaskinian_lain)) &mdash; {{ $permohonan->pengemaskinian_lain }}@endif</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Isi Kandungan</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{!! filled($permohonan->isi_kandungan) ? nl2br(e($permohonan->isi_kandungan)) : '-' !!}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Tarikh Paparan</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $permohonan->tarikh_mula ? \Carbon\Carbon::parse($permohonan->tarikh_mula)->format('d/m/Y') : '-' }} hingga {{ $permohonan->tarikh_akhir ? \Carbon\Carbon::parse($permohonan->tarikh_akhir)->format('d/m/Y') : '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Tarikh &amp; Masa Hantar</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ \Carbon\Carbon::parse($permohonan->created_at)->format('d/m/Y, H:i') }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Status Semasa</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;"><span style="display:inline-block; background:#eeeeee; color:#555555; font-weight:bold; font-size:12px; padding:2px 10px; border-radius:99px;">Pending</span></td>
          </tr>
          <tr><td colspan="2" style="height:18px;"></td></tr>
          <tr>
            <td colspan="2" style="padding:0 0 6px; font-size:11px; font-weight:bold; letter-spacing:0.06em; text-transform:uppercase; color:#1a4731; border-bottom:2px solid #1a4731;">Maklumat Pemohon</td>
          </tr>
          <tr>
            <td width="170" style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Nama</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $permohonan->nama }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Jawatan</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $permohonan->jawatan ?: '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Bahagian / Unit</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $permohonan->bahagian_nama ?: '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">No. Telefon / Emel</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $permohonan->telefon_email ?: '-' }}</td>
          </tr>
        </table>

        <!-- Button (table-based so it renders in Outlook) -->
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px;">
          <tr>
            <td style="background:#1a4731; border-radius:8px;">
              <a href="{{ url('/semak-tiket') }}" style="display:inline-block; padding:11px 26px; font-size:13px; font-weight:bold; color:#ffffff; text-decoration:none;">Semak Status Permohonan</a>
            </td>
          </tr>
        </table>
        <p style="margin:12px 0 0; font-size:12px; color:#777777; line-height:1.5;">
          Masukkan No. Rujukan anda di halaman tersebut untuk melihat status terkini.
        </p>

      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="background:#f9fafb; border-top:1px solid #eeeeee; padding:16px 24px; font-size:11px; line-height:1.6; color:#888888; border-radius:0 0 10px 10px;">
        Emel ini dihantar secara automatik oleh Hub Aplikasi Atas Talian Jabatan Hutan Sarawak. Sila jangan balas emel ini.
      </td>
    </tr>

  </table>

</td></tr>
</table>
</body>
</html>
