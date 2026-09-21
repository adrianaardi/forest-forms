<p>Assalamualaikum/Salam sejahtera,</p>

<p>Permohonan Borang Kelulusan Perjalanan berikut telah diluluskan oleh Pengarah/Timbalan Pengarah dan sedia untuk semakan/cetakan pihak akauntan.</p>

<ul>
	<li>No. Tiket: {{ $borang->no_tiket }}</li>
	<li>Nama Pemohon: {{ $borang->nama }}</li>
	<li>Bahagian/Unit: {{ $borang->bahagian }}</li>
	<li>Status Pengarah/Timbalan Pengarah: {{ $borang->hod_status ?? '-' }}</li>
	<li>Status Semasa: {{ $borang->status }}</li>
</ul>

<p>Sila login ke pautan ini untuk akses senarai borang berikut:</p>
<p><a href="{{ config('app.url') }}">Hub Aplikasi Jabatan Perhutanan Sarawak</a></p>

<p>Terima kasih.</p>
