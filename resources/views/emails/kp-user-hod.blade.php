<p>Assalamualaikum/Salam sejahtera {{ $bookingUser->name }},</p>

<p>Status semakan Pengarah/Timbalan Pengarah untuk permohonan Borang Kelulusan Perjalanan anda telah dikemas kini.</p>

<p><strong>Keputusan Pengarah/Timbalan Pengarah</strong></p>
<ul>
	<li>No. Tiket: {{ $borang->no_tiket }}</li>
	<li>Status Pengarah/Timbalan Pengarah: {{ $borang->hod_status ?? '-' }}</li>
	<li>Status Semasa Borang: {{ $borang->status }}</li>
	<li>Disemak Oleh: {{ $hod->name ?? '-' }}</li>
	<li>Tarikh Semakan: {{ optional($borang->hod_reviewed_at)->format('d/m/Y h:i A') }}</li>
	<li>Catatan Pengarah/Timbalan Pengarah: {{ $borang->hod_catatan ?: '-' }}</li>
</ul>

<p><strong>Maklumat Pemohon</strong></p>
<ul>
	<li>Nama: {{ $borang->nama }}</li>
	<li>Jawatan dan Gred: {{ $borang->jawatan }}</li>
	<li>Bahagian/Unit: {{ $borang->bahagian }}</li>
	<li>No. Telefon: {{ $borang->telefon }}</li>
	<li>Emel: {{ $borang->emel }}</li>
</ul>

<p><strong>Maklumat Perjalanan</strong></p>
<ul>
	<li>Destinasi Perjalanan: {{ $borang->destinasi_perjalanan }}</li>
	<li>Tarikh Perjalanan: {{ \Carbon\Carbon::parse($borang->tarikh_perjalanan)->format('d/m/Y') }}</li>
	<li>Tarikh Kembali: {{ \Carbon\Carbon::parse($borang->tarikh_kembali)->format('d/m/Y') }}</li>
	<li>Jenis Permohonan: {{ $borang->jenis_kenderaan }}</li>
	<li>Pegawai Turut Serta: {{ !empty($borang->pegawai_turut_serta) ? implode(', ', $borang->pegawai_turut_serta) : '-' }}</li>
</ul>

<p><strong>Dokumen Sokongan</strong></p>
@if(!empty($attachmentLinks))
	<ul>
		@foreach($attachmentLinks as $attachment)
			<li><a href="{{ $attachment['url'] }}">{{ $attachment['name'] }}</a></li>
		@endforeach
	</ul>
	<p>Dokumen sokongan turut dilampirkan bersama emel ini.</p>
@else
	<p>Tiada dokumen sokongan dilampirkan.</p>
@endif

<p>Terima kasih.</p>
