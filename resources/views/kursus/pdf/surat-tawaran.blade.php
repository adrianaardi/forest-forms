<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    @page {
        size: A4 portrait;
        margin: 0;
    }
    
    * {
        box-sizing: border-box;
    }

    body { 
        font-family: 'DejaVu Sans', Arial, sans-serif; 
        font-size: 10.5pt; 
        color: #000; 
        line-height: 1.4;
        margin: 0;
        /*padding: 40px 45px 30px 45px; Equal horizontal padding on outer body */
        background: #fff;
    }

    /* Header Section (Above Horizontal Line) */
    .header-row { 
        width: 100%; 
        margin-bottom: 15px;
        padding:20px 20px 0px;
        position: relative;
    }
    
    .ref-box {
        position: absolute;
        right: 60px;
        top: 5px;
        text-align: right;
        font-size: 8.5pt;
        line-height: 1.2;
    }

    .title-block { 
        text-align: center; 
        font-size: 11pt;
        font-weight: bold;
        line-height: 1.2;
    }

    .title-bm {
        text-decoration: underline;
    }

    /* Full-width Horizontal Line */
    .divider-line {
        border-top: 2px solid #000;
        width: 100%;
        padding: 0;
        margin: 0;
    }

    /* Outer Wrapper for Content under the Line */
    .content-wrapper {
        width: 100%;
        position: relative;
    }

    /* Vertical Line starting right at the Horizontal Line */
    .vertical-line {
        position: absolute;
        left: 50px; /* Offset from left where the vertical bar meets the horizontal line */
        top: 0;
        bottom: 0;
        border-left: 2px solid #000;
    }

    /* Main Content shifted past the vertical line */
    .content-container {
        padding-top: 15px;
        padding-left: 60px; /* Keeps text nicely spaced to the right of the vertical line */
        padding-right:25px;
        min-height: 900px;
    }

    /* Content Styling */
    .recipient-block {
        margin-bottom: 15px;
    }

    .subject { 
        font-weight: bold; 
        text-transform: uppercase;
        margin: 15px 0; 
        line-height: 1.3;
    }

    p {
        margin: 10px 0;
        text-align: justify;
    }

    /* Table Details */
    .detail-table { 
        margin: 10px 0 15px 45px;
        border-collapse: collapse;
    }

    .detail-table td { 
        padding: 3px 5px; 
        vertical-align: top; 
    }

    .para-statement {
        margin: 12px 0;
    }

    .motto { 
        font-weight: bold; 
        margin-top: 25px; 
        margin-bottom: 25px;
        line-height: 1.3;
    }

    .motto i { 
        font-style: italic; 
    }

    /* Signature Section */
    .sign-block { 
        margin-top: 20px; 
        margin-bottom: 25px;
    }

    .sign-img { 
        height: 55px; 
        margin-bottom: 5px;
    }

    /* Footer Metadata */
    .footer-table { 
        width: 100%; 
        margin-top: 15px; 
        font-size: 10pt;
        border-collapse: collapse;
    }

    .footer-table td { 
        padding: 2px 5px; 
    }
</style>
</head>
<body>

    <!-- Header -->
    <div class="header-row">
        <div class="ref-box">
            G.20<br>(Rev. 8/64)
        </div>
        <div class="title-block">
            <span class="title-bm">KERTAS MINIT</span><br>
            MINUTE SHEET
        </div>
    </div>

    <!-- Full Width Horizontal Line -->
    <div class="divider-line"></div>

    <div class="content-wrapper">
        <!-- Vertical Line (Touches the horizontal line and goes straight down) -->
        <div class="vertical-line"></div>

        <!-- Inner Content Area -->
        <div class="content-container">

            <!-- Recipient -->
            <div class="recipient-block">
                {{ $pemohon?->name }}<br>
            </div>

            <p>Tuan/Puan,</p>

            <!-- Subject Title -->
            <div class="subject">
                JEMPUTAN MENGHADIRI {{ strtoupper($kursus->tajuk) }} :
                {{ \Carbon\Carbon::parse($kursus->tarikh_mula)->format('d') }}
                -
                {{ \Carbon\Carbon::parse($kursus->tarikh_tamat)->format('d') }}
                {{ strtoupper($kursus->tarikh_tamat ? \App\Support\MalayDate::bulan(\Carbon\Carbon::parse($kursus->tarikh_tamat)->month) : '') }}
                {{ \Carbon\Carbon::parse($kursus->tarikh_tamat)->format('Y') }}
            </div>

            <p>Dengan segala hormatnya merujuk kepada perkara tersebut di atas.</p>

            <p>
                2.&nbsp;&nbsp;&nbsp;&nbsp;
                Sukacita dimaklumkan bahawa {{ $kursus->penganjur }} akan menganjurkan
                <i>{{ $kursus->tajuk }}</i> di {{ $kursus->lokasi }}. Sehubungan itu, tuan/puan
                telah diluluskan untuk menghadiri program tersebut seperti ketetapan berikut:
            </p>

            <table class="detail-table">
                <tr>
                    <td width="80"><strong>Tarikh</strong></td>
                    <td width="15">:</td>
                    <td>
                        {{ \App\Support\MalayDate::format($kursus->tarikh_mula) }}
                        @if($kursus->tarikh_mula != $kursus->tarikh_tamat)
                            hingga {{ \App\Support\MalayDate::format($kursus->tarikh_tamat) }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Tempat</strong></td>
                    <td>:</td>
                    <td>{{ $kursus->lokasi }}</td>
                </tr>
            </table>

            @unless($kursus->is_dalam_sarawak)
            <p>
                3.&nbsp;&nbsp;&nbsp;&nbsp;
                Mohon pihak tuan/puan untuk mendapatkan kelulusan ke luar Sarawak sebelum tarikh perjalanan.
            </p>
            @endunless

            <p class="para-statement">
                4.&nbsp;&nbsp;&nbsp;&nbsp;
                Setiap pegawai yang telah menghadiri setiap program latihan <strong>hendaklah mengemaskini rekod
                latihan dalam laman sesawang <i>Government Employee Management System</i> (GEMS),
                http://scs.gems.sarawak.gov.my.</strong> YBhg. Datin/Tuan/Puan hendaklah mematuhi
                <strong>Surat Pekeliling Perj. Bil.27/500 "Tatacara dan Etika menghadiri kursus berdasarkan
                Perintah-Perintah Am Perkhidmatan Awam Negeri, 1996 (SWK.L.N.1/1996) bertarikh
                16 November 2005".</strong>
            </p>

            <p>Sekian, terima kasih.</p>

            <div class="motto">
                "BERSATU BERUSAHA BERBAKTI"<br>
                <i>"AN HONOUR TO SERVE"</i>
            </div>

            <!-- Sign Block -->
            <div class="sign-block">
                @php
                    $signatureData = null;
                    if ($signer->signature) {
                        $path = \Illuminate\Support\Facades\Storage::disk('public')->path($signer->signature);
                        if (file_exists($path)) {
                            $signatureData = 'data:image/png;base64,' . base64_encode(file_get_contents($path));
                        }
                    }
                @endphp

                @if($signatureData)
                    <img src="{{ $signatureData }}" class="sign-img"><br>
                @else
                    <br><br>
                @endif

                <strong>({{ strtoupper($signer->name) }})</strong><br>
                {{ $signer->jawatan }}<br>
                <span style="text-decoration:underline;"><strong>SARAWAK</strong></span>
            </div>

            <!-- Footer Meta -->
            <table class="footer-table">
                <tr>
                    <td width="80"><strong>Ruj. Kami</strong></td>
                    <td width="15">:</td>
                    <td>({{ $application->id }}) JHS/500-12/3/104/Jld.28</td>
                </tr>
                <tr>
                    <td><strong>Tarikh</strong></td>
                    <td>:</td>
                    <td>{{ \App\Support\MalayDate::format(now()) }}</td>
                </tr>
            </table>

        </div>
    </div>

</body>
</html>