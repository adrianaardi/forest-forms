<p>Assalamualaikum/Salam sejahtera,</p>

<p>Terdapat permohonan Borang Kelulusan Perjalanan baharu yang memerlukan semakan anda.</p>

<ul>
	<li>No. Tiket: {{ $borang->no_tiket }}</li>
	<li>Nama Pemohon: {{ $borang->nama }}</li>
	<li>Bahagian/Unit: {{ $borang->bahagian }}</li>
	<li>Destinasi Perjalanan: {{ $borang->destinasi_perjalanan }}</li>
	<li>Tarikh Perjalanan: {{ \Carbon\Carbon::parse($borang->tarikh_perjalanan)->format('d/m/Y') }}</li>
	<li>Tarikh Kembali: {{ \Carbon\Carbon::parse($borang->tarikh_kembali)->format('d/m/Y') }}</li>
	<li>Status Semasa: {{ $borang->status }}</li>
</ul>

<p>Sila login ke pautan ini untuk semakan borang:</p>
<p><a href="{{ config('app.url') }}">Hub Aplikasi Jabatan Perhutanan Sarawak</a></p>

<p>Terima kasih.</p>
