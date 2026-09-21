<p>Assalamualaikum/Salam sejahtera,</p>

<p>Terdapat permohonan Borang Kelulusan Perjalanan yang telah disokong oleh penyelia dan menunggu semakan Pengarah/Timbalan Pengarah.</p>

<ul>
	<li>No. Tiket: {{ $borang->no_tiket }}</li>
	<li>Nama Pemohon: {{ $borang->nama }}</li>
	<li>Bahagian/Unit: {{ $borang->bahagian }}</li>
	<li>Status Penyelia: {{ $borang->supervisor_status ?? '-' }}</li>
	<li>Status Semasa: {{ $borang->status }}</li>
</ul>

<p>Sila login ke pautan ini untuk semakan borang:</p>
<p><a href="{{ config('app.url') }}">Hub Aplikasi Jabatan Perhutanan Sarawak</a></p>

<p>Terima kasih.</p>
