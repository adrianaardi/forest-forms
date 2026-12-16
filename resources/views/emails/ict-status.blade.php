@php
    $statusNow = $aduan->status ?: 'Belum Selesai';

    // One colour set per status: [strip background, strip border, strip text, badge background, badge text]
    $palette = [
        'Selesai'                      => ['#edf7f0', '#cfe6d6', '#1a4731', '#d1fae5', '#065f46'],
        'Dalam Tindakan'               => ['#e8f1fb', '#bcd3ee', '#1e4a7a', '#dbeafe', '#1e40af'],
        'Tindakan Pembekal SAINS/Luar' => ['#f1f0ff', '#d6d2f5', '#4a3d96', '#ede9fe', '#5b21b6'],
        'Tangguh/KIV'                  => ['#fff7e0', '#f1dfa5', '#7a5200', '#fef3c7', '#92400e'],
    ];
    [$stripBg, $stripBorder, $stripFg, $badgeBg, $badgeFg] =
        $palette[$statusNow] ?? ['#f3f4f6', '#e2e5e9', '#444444', '#eeeeee', '#555555'];

    $kategoriLabel = $aduan->kategori_masalah === 'lain' ? 'Lain-lain' : $aduan->kategori_masalah;
@endphp
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kemaskini Status Aduan ICT — {{ $aduan->no_tiket }}</title>
</head>
<body style="margin:0; padding:0; background:#eef1f0; font-family:Arial, Helvetica, sans-serif; color:#1a1a1a;">

<!-- Preview text (shown in the inbox list) -->
<div style="display:none; max-height:0; overflow:hidden; font-size:1px; line-height:1px; color:#eef1f0;">
  Status aduan anda kini: {{ $statusNow }}. No. Rujukan: {{ $aduan->no_tiket }}.
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef1f0;">
<tr><td align="center" style="padding:24px 12px;">

  <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px; background:#ffffff; border:1px solid #dde8e1; border-radius:10px;">

    <!-- Header -->
    <tr>
      <td style="background:#1a4731; padding:20px 24px; border-radius:10px 10px 0 0;">
        <div style="font-size:16px; font-weight:bold; color:#ffffff;">Jabatan Hutan Sarawak</div>
        <div style="font-size:12px; color:#c9d9cf; margin-top:4px;">Hub Aplikasi Perkhidmatan Atas Talian &middot; Aduan Kerosakan ICT</div>
      </td>
    </tr>

    <!-- Status strip (colour follows the status) -->
    <tr>
      <td style="background:{{ $stripBg }}; border-bottom:1px solid {{ $stripBorder }}; padding:12px 24px; font-size:13px; color:{{ $stripFg }};">
        @if($statusNow === 'Selesai')
            Aduan ICT anda telah <strong>selesai</strong>. Terima kasih atas makluman anda.
        @elseif($statusNow === 'Dalam Tindakan')
            Aduan ICT anda sedang <strong>dalam tindakan</strong> oleh pihak teknikal.
        @elseif($statusNow === 'Tindakan Pembekal SAINS/Luar')
            Aduan ICT anda telah dirujuk kepada <strong>pembekal luar (SAINS / vendor)</strong>.
        @elseif($statusNow === 'Tangguh/KIV')
            Aduan ICT anda telah <strong>ditangguhkan (KIV)</strong>.
        @else
            Aduan ICT anda telah diterima dan sedang <strong>menunggu tindakan</strong> pihak pentadbir.
        @endif
      </td>
    </tr>

    <!-- Body -->
    <tr>
      <td style="padding:24px;">

        <p style="margin:0 0 16px; font-size:14px; line-height:1.6;">
          Salam hormat <strong>{{ $aduan->nama }}</strong>,
        </p>
        <p style="margin:0 0 20px; font-size:14px; line-height:1.6;">
          Terdapat kemaskini terhadap aduan ICT anda. Butiran terkini adalah seperti berikut:
        </p>

        <!-- Ticket number -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f7f4; border:1px solid #dde8e1; border-radius:8px; margin-bottom:20px;">
          <tr>
            <td align="center" style="padding:14px;">
              <div style="font-size:12px; color:#777777;">No. Rujukan Anda</div>
              <div style="font-size:22px; font-weight:bold; color:#1a4731; letter-spacing:1px; margin-top:4px;">{{ $aduan->no_tiket }}</div>
            </td>
          </tr>
        </table>

        <!-- Aduan details -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:13px; line-height:1.5;">
          <tr>
            <td colspan="2" style="padding:0 0 6px; font-size:11px; font-weight:bold; letter-spacing:0.06em; text-transform:uppercase; color:#1a4731; border-bottom:2px solid #1a4731;">Maklumat Aduan</td>
          </tr>
          <tr>
            <td width="170" style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Status Semasa</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;"><span style="display:inline-block; background:{{ $badgeBg }}; color:{{ $badgeFg }}; font-weight:bold; font-size:12px; padding:2px 10px; border-radius:99px;">{{ $statusNow }}</span></td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Kategori Masalah</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee; font-weight:bold;">{{ $kategoriLabel }}@if($aduan->kategori_masalah === 'lain' && filled($aduan->masalah_lain)) &mdash; {{ $aduan->masalah_lain }}@endif</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Tarikh &amp; Masa Hantar</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ \Carbon\Carbon::parse($aduan->created_at)->format('d/m/Y, H:i') }}</td>
          </tr>
        </table>

        @if(filled($aduan->remarks))
        <!-- Catatan tindakan -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:18px;">
          <tr>
            <td style="background:#f8fafc; border-left:3px solid #1a4731; padding:12px 14px; font-size:13px; line-height:1.6; color:#333333;">
              <div style="font-size:11px; font-weight:bold; letter-spacing:0.06em; text-transform:uppercase; color:#777777; margin-bottom:4px;">Catatan Tindakan</div>
              {!! nl2br(e($aduan->remarks)) !!}
            </td>
          </tr>
        </table>
        @endif

        <!-- Pengadu details -->
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:13px; line-height:1.5; margin-top:18px;">
          <tr>
            <td colspan="2" style="padding:0 0 6px; font-size:11px; font-weight:bold; letter-spacing:0.06em; text-transform:uppercase; color:#1a4731; border-bottom:2px solid #1a4731;">Maklumat Pengadu</td>
          </tr>
          <tr>
            <td width="170" style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Nama</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $aduan->nama }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Bahagian / Unit</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $aduan->bahagian ?: '-' }}</td>
          </tr>
          <tr>
            <td style="padding:9px 0; color:#777777; border-bottom:1px solid #eeeeee; vertical-align:top;">Wilayah</td>
            <td style="padding:9px 0; border-bottom:1px solid #eeeeee;">{{ $aduan->wilayah ?: '-' }}</td>
          </tr>
        </table>

        <!-- Button (table-based so it renders in Outlook) -->
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px;">
          <tr>
            <td style="background:#1a4731; border-radius:8px;">
              <a href="{{ url('/semak-tiket') }}" style="display:inline-block; padding:11px 26px; font-size:13px; font-weight:bold; color:#ffffff; text-decoration:none;">Semak Status Aduan</a>
            </td>
          </tr>
        </table>
        <p style="margin:12px 0 0; font-size:12px; color:#777777; line-height:1.5;">
          Anda boleh menyemak status terkini pada bila-bila masa menggunakan No. Rujukan di atas.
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
