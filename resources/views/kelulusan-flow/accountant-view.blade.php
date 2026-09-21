<!DOCTYPE html>
<html lang="ms">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Semakan Akauntan Kelulusan Perjalanan</title>
	<link rel="stylesheet" href="{{ asset('style.css') }}">
	<link rel="icon" href="{{ asset('images/logo-icon.png')}}">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
  pdfjsLib.GlobalWorkerOptions.workerSrc =
    "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";
</script>
</head>
<body>

<x-header />

<x-navbar :breadcrumbs="[['label' => 'Kelulusan Perjalanan', 'url' => route('kelulusan-flow.accountant-view')], ['label' => 'Senarai Akauntan']]" />

<div class="dashboard-body">
	<p class="page-heading">Senarai borang yang telah diluluskan Pengarah/Timbalan Pengarah dan sedia untuk cetakan PDF.</p>

	<div class="table-card">
		<div class="table-wrap">
			<table class="app-table">
				<tr>
					<th>No. Rujukan</th>
					<th>Nama</th>
					<th>Bahagian</th>
					<th>Destinasi</th>
					<th>Tarikh Perjalanan</th>
					<th>Status</th>
					<th>Tindakan</th>
				</tr>

				@forelse($borang as $item)
					<tr>
						<td class="table-meta">{{ $item->no_tiket }}</td>
						<td>{{ $item->nama }}</td>
						<td>{{ $item->bahagian }}</td>
						<td>{{ $item->destinasi_perjalanan }}</td>
						<td class="table-meta">{{ \Carbon\Carbon::parse($item->tarikh_perjalanan)->format('d/m/Y') }}</td>
						<td><span class="badge badge-done">Diluluskan</span></td>
						<td>
							<div class="table-actions">
								<button type="button" class="table-btn table-btn-info" onclick="openModal({{ $item->id }})">Lihat</button>
							</div>
						</td>
					</tr>
				@empty
					<tr>
						<td colspan="7" class="table-empty">Tiada borang diluluskan untuk cetakan.</td>
					</tr>
				@endforelse
			</table>
		</div>
	</div>
</div>

<x-footer />

<div class="ticket-modal-overlay" id="modalOverlay" onclick="closeOnOverlay(event)">
	<div class="ticket-modal ticket-modal-wide">
		<div class="ticket-modal-header">
			<h3>Semakan Akauntan Borang Kelulusan Perjalanan</h3>
			<button class="ticket-modal-close" type="button" onclick="closeModal()">&times;</button>
		</div>

		<div class="ticket-modal-body">
			<div class="detail-group">
				<div class="detail-section-label">Maklumat Pemohon</div>
				<div class="detail-row">
					<div class="detail-field"><label>No. Rujukan</label><p id="a-no-tiket"></p></div>
					<div class="detail-field"><label>Tarikh Hantar</label><p id="a-created-at"></p></div>
				</div>
				<div class="detail-row">
					<div class="detail-field"><label>Nama</label><p id="a-nama"></p></div>
					<div class="detail-field"><label>Jawatan</label><p id="a-jawatan"></p></div>
				</div>
				<div class="detail-row">
					<div class="detail-field"><label>Bahagian</label><p id="a-bahagian"></p></div>
					<div class="detail-field"><label>No. Telefon</label><p id="a-telefon"></p></div>
				</div>
				<div class="detail-row">
					<div class="detail-field"><label>Emel</label><p id="a-emel"></p></div>
					<div class="detail-field"><label>Tarikh Perjalanan</label><p id="a-tarikh-perjalanan"></p></div>
				</div>
				<div class="detail-row">
					<div class="detail-field"><label>Tarikh Kembali</label><p id="a-tarikh-kembali"></p></div>
				</div>
			</div>

			<div class="detail-group">
				<div class="detail-section-label">Butiran Perjalanan</div>
				<div class="detail-field detail-field-spaced">
					<label>Pegawai Turut Serta</label>
					<p id="a-pegawai" class="text-pre-wrap"></p>
				</div>
				<div class="detail-row">
					<div class="detail-field"><label>Destinasi</label><p id="a-destinasi"></p></div>
					<div class="detail-field"><label>Jenis Permohonan</label><p id="a-jenis"></p></div>
				</div>
				<div class="detail-field detail-field-spaced">
					<label>Lampiran</label>
					<div id="a-lampiran" class="attachment-list"></div>
				</div>
			</div>

			<div class="detail-group">
				<div class="detail-section-label">Jejak Kelulusan</div>
				<div class="detail-row">
					<div class="detail-field"><label>Status Penyelia</label><div id="a-supervisor-status" class="status-display"></div></div>
					<div class="detail-field"><label>Tarikh Penyelia</label><p id="a-supervisor-reviewed"></p></div>
				</div>
				<div class="detail-row">
					<div class="detail-field"><label>Catatan B210</label><p id="h-supervisor-b210">-</p></div>
					<div class="detail-field"><label>Catatan P17</label><p id="h-supervisor-p17">-</p></div>
				</div>
				<div class="detail-field detail-field-spaced">
					<label>Catatan L</label>
					<p id="h-supervisor-l">-</p>
				</div>
				<div class="detail-row">
					<div class="detail-field"><label>Status Pengarah/Timbalan Pengarah</label><div id="a-hod-status" class="status-display"></div></div>
					<div class="detail-field"><label>Tarikh Pengarah/Timbalan Pengarah</label><p id="a-hod-reviewed"></p></div>
				</div>
				<div class="detail-field detail-field-spaced">
					<label>Catatan Pengarah/Timbalan Pengarah</label>
					<p id="a-hod-catatan" class="text-pre-wrap"></p>
				</div>
			</div>

			<div class="detail-group" style="text-align: center;">
				<div class="detail-section-label">Sijil Digital</div>
				<div class="detail-field detail-field-spaced" style="padding: 1ch;">
                    <label>Sijil Digital Pemohon</label>
                    <div style="text-align: center; font-size: 0.8rem; font-style: italic;">
                        Borang ini telah ditandatangani secara digital oleh pemohon.
                    </div>
                </div>
				<div class="detail-field detail-field-spaced" style="padding: 1ch;">
                    <label>Sijil Digital Penyelia</label>
                    <div style="text-align: center; font-size: 0.8rem; font-style: italic;">
                        Borang ini telah ditandatangani secara digital oleh penyelia.
                    </div>
                </div>
				<div class="detail-field detail-field-spaced" style="padding: 1ch;">
                    <label>Sijil Digital Pengarah/Timbalan Pengarah</label>
                    <div style="text-align: center; font-size: 0.8rem; font-style: italic;">
                        Borang ini telah ditandatangani secara digital oleh pengarah/timbalan pengarah.
                    </div>
                </div>
			</div>

			<div class="modal-actions">
				<button type="button" class="table-btn table-btn-success" onclick="printCurrentForm()">Cetak / Simpan PDF</button>
			</div>
		</div>
	</div>
</div>

<script>
const accountantData = @json($borangData);
let currentPrintItem = null;

function renderSignature(path, altText) {
	if (!path) {
		return '<div class="alert alert-error">Tiada sijil digital ditemui.</div>';
	}
	return '<div class="digital-cert-box"><img src="/storage/' + path + '" alt="' + altText + '" class="digital-cert-image"></div>';
}

function openModal(id) {
	const item = accountantData.find(row => row.id === id);
	if (!item) return;
	currentPrintItem = item;

	document.getElementById('a-no-tiket').textContent = item.no_tiket;
	document.getElementById('a-created-at').textContent = item.created_at;
	document.getElementById('a-nama').textContent = item.nama;
	document.getElementById('a-jawatan').textContent = item.jawatan || '-';
	document.getElementById('a-bahagian').textContent = item.bahagian || '-';
	document.getElementById('a-telefon').textContent = item.telefon || '-';
	document.getElementById('a-emel').textContent = item.emel || '-';
	document.getElementById('a-tarikh-perjalanan').textContent = item.tarikh_perjalanan;
	document.getElementById('a-tarikh-kembali').textContent = item.tarikh_kembali;
	document.getElementById('a-pegawai').textContent = item.pegawai_turut_serta.length ? item.pegawai_turut_serta.join('\n') : '-';
	document.getElementById('a-destinasi').textContent = item.destinasi_perjalanan;
	document.getElementById('a-jenis').textContent = item.jenis_kenderaan;
	document.getElementById('h-supervisor-b210').textContent = item.supervisor_catatan_b210 || '-';
	document.getElementById('h-supervisor-p17').textContent = item.supervisor_catatan_p17 || '-';
	document.getElementById('h-supervisor-l').textContent = item.supervisor_catatan_l || '-';

	document.getElementById('a-supervisor-status').innerHTML = item.supervisor_status === 'Disokong'
		? '<span class="badge badge-done">Disokong</span>'
		: '<span class="badge badge-warning">Tidak disokong</span>';
	document.getElementById('a-supervisor-reviewed').textContent = item.supervisor_reviewed_at || '-';

	document.getElementById('a-hod-status').innerHTML = item.hod_status === 'Diluluskan'
		? '<span class="badge badge-done">Diluluskan</span>'
		: '<span class="badge badge-warning">Tidak diluluskan</span>';
	document.getElementById('a-hod-reviewed').textContent = item.hod_reviewed_at || '-';
	document.getElementById('a-hod-catatan').textContent = item.hod_catatan || '-';

	const attachmentWrap = document.getElementById('a-lampiran');
	attachmentWrap.innerHTML = '';
	if (item.attachments && item.attachments.length) {
		item.attachments.forEach(function (path) {
			const ext = path.split('.').pop().toLowerCase();
			const url = '/storage/' + path;
			if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
				attachmentWrap.innerHTML += '<a href="' + url + '" target="_blank"><img class="attachment-image" src="' + url + '" alt="Lampiran"></a>';
			} else {
				attachmentWrap.innerHTML += '<a class="attachment-item table-btn table-btn-info" href="' + url + '" target="_blank">' + path.split('/').pop() + '</a>';
			}
		});
	} else {
		attachmentWrap.innerHTML = '<span class="attachment-empty">Tiada lampiran.</span>';
	}

	document.getElementById('modalOverlay').classList.add('active');
}

/**
 * Parses the stored jenis_kenderaan string (e.g. "Kenderaan Sendiri (Tiada
 * kemudahan kenderaan rasmi jabatan)" or "Penerbangan Selain Air Borneo
 * (Lain-lain: sebab tersendiri)") back into the a)/b) + i-iv/v checkbox
 * structure used on the official paper form.
 */
function parseJenisPermohonan(jenisStr) {
	const result = {
		kenderaanSendiri: false,
		penerbangan: false,
		reasons: [],
		reasonLain: ''
	};
	if (!jenisStr) return result;

	const match = jenisStr.match(/^(.*?)\s*\(([^]*)\)\s*$/);
	const label = match ? match[1].trim() : jenisStr.trim();
	const reasonRaw = match ? match[2].trim() : '';

	if (label.startsWith('Kenderaan Sendiri')) {
		result.kenderaanSendiri = true;
	} else if (label.startsWith('Penerbangan')) {
		result.penerbangan = true;
	}

	const knownReasons = [
		'Tiada kemudahan kenderaan rasmi jabatan',
		'Tiada perkhidmatan terus kapal terbang/lain pengangkutan',
		'Memohon tambang gantian (jarak melebihi 240km)',
		'Tiada Tempat Duduk',
		'Jadual Tidak Sesuai',
		'Kecemasan',
		'Destinasi Tidak Disediakan'
	];

	knownReasons.forEach(function (reason) {
		if (reasonRaw.includes(reason)) {
			result.reasons.push(reason);
		}
	});

	const lainMatch = reasonRaw.match(/Lain-lain:\s*(.+?)(?:,\s*|$)/);
	if (lainMatch) {
		result.reasons.push('Lain-lain');
		result.reasonLain = lainMatch[1].trim();
	}

	return result;
}

function box(checked) {
	return checked ? '&#9745;' : '&#9744;'; 
}

async function pdfUrlToImages(url) {
    const pdf = await pdfjsLib.getDocument(url).promise;
    const images = [];
    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
        const page = await pdf.getPage(pageNum);
        const viewport = page.getViewport({ scale: 2 }); // higher scale = sharper print
        const canvas = document.createElement('canvas');
        canvas.width = viewport.width;
        canvas.height = viewport.height;
        await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
        images.push(canvas.toDataURL('image/png'));
    }
    return images;
}

async function printCurrentForm() {
    if (!currentPrintItem) return;

    const item = currentPrintItem;

    // Build attachment cards first (async because of PDF rendering)
    let attachmentCardsHtml = '';
    if (item.attachments && item.attachments.length) {
        const cards = [];
        for (let index = 0; index < item.attachments.length; index++) {
            const path = item.attachments[index];
            const ext = path.split('.').pop().toLowerCase();
            const url = '/storage/' + path;
            const filename = path.split('/').pop();

            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                cards.push(
                    '<div class="attachment-card">'
                    + '<div class="attachment-title">Lampiran ' + (index + 1) + ': ' + filename + '</div>'
                    + '<img class="attachment-preview" src="' + url + '" alt="Lampiran ' + (index + 1) + '">'
                    + '</div>'
                );
            } else if (ext === 'pdf') {
                try {
                    const pageImages = await pdfUrlToImages(url);
                    pageImages.forEach((dataUrl, pageIdx) => {
                        cards.push(
                            '<div class="attachment-card">'
                            + '<div class="attachment-title">Lampiran ' + (index + 1) + ': ' + filename
                            + (pageImages.length > 1 ? ' (Muka Surat ' + (pageIdx + 1) + ' / ' + pageImages.length + ')' : '')
                            + '</div>'
                            + '<img class="attachment-preview" src="' + dataUrl + '" alt="Lampiran ' + (index + 1) + '">'
                            + '</div>'
                        );
                    });
                } catch (err) {
                    cards.push(
                        '<div class="attachment-card">'
                        + '<div class="attachment-title">Lampiran ' + (index + 1) + ': ' + filename + '</div>'
                        + '<div class="attachment-file-note">Gagal memuatkan pratonton PDF. Rujuk fail asal: ' + url + '</div>'
                        + '</div>'
                    );
                }
            } else {
                cards.push(
                    '<div class="attachment-card">'
                    + '<div class="attachment-title">Lampiran ' + (index + 1) + ': ' + filename + '</div>'
                    + '<div class="attachment-file-note">Fail bukan imej/PDF. Rujuk fail asal: ' + url + '</div>'
                    + '</div>'
                );
            }
        }
        attachmentCardsHtml = cards.join('');
    }

    const attachmentPageHtml = attachmentCardsHtml
        ? '<div class="page-break"></div>'
            + '<div class="form-title">Lampiran Dokumen Sokongan</div>'
            + '<div class="form-subtitle">Rujukan: ' + (item.no_tiket || '-') + '</div>'
            + '<div class="attachments-grid">' + attachmentCardsHtml + '</div>'
        : '';

    const win = window.open('', '_blank');
    if (!win) return;

    const jenis = parseJenisPermohonan(item.jenis_kenderaan);

    const kenderaanReasons = [
        'Tiada kemudahan kenderaan rasmi jabatan',
        'Tiada perkhidmatan terus kapal terbang/lain pengangkutan',
        'Memohon tambang gantian (jarak melebihi 240km)',
        'Lain-lain'
    ];
    const penerbanganReasons = [
        'Tiada Tempat Duduk',
        'Jadual Tidak Sesuai',
        'Kecemasan',
        'Destinasi Tidak Disediakan',
        'Lain-lain'
    ];

    const kenderaanRows = kenderaanReasons.map(function (reason, idx) {
        const checked = jenis.kenderaanSendiri && jenis.reasons.includes(reason);
        const label = reason === 'Lain-lain' && checked && jenis.reasonLain
            ? 'Lain-lain: (nyatakan) ' + jenis.reasonLain
            : (reason === 'Lain-lain' ? 'Lain-lain: (nyatakan)' : reason);
        const numeral = ['i', 'ii', 'iii', 'iv'][idx];
        return '<div class="jenis-item"><span class="chk">' + box(checked) + '</span><span class="num">' + numeral + '.</span><span>' + label + '</span></div>';
    }).join('');

    const penerbanganRows = penerbanganReasons.map(function (reason, idx) {
        const checked = jenis.penerbangan && jenis.reasons.includes(reason);
        const label = reason === 'Lain-lain' && checked && jenis.reasonLain
            ? 'Lain-lain: (nyatakan) ' + jenis.reasonLain
            : (reason === 'Lain-lain' ? 'Lain-lain: (nyatakan)' : reason);
        const numeral = ['i', 'ii', 'iii', 'iv', 'v'][idx];
        return '<div class="jenis-item"><span class="chk">' + box(checked) + '</span><span class="num">' + numeral + '.</span><span>' + label + '</span></div>';
    }).join('');

    const pegawaiSlots = Array.from({ length: 6 }, function (_, i) {
        return item.pegawai_turut_serta[i] || '';
    });

    const supervisorDisokong = item.supervisor_status === 'Disokong';
    const hodDiluluskan = item.hod_status === 'Diluluskan';

    const sigUser = item.signature_path ? '/storage/' + item.signature_path : '';
    const sigSupervisor = item.supervisor_signature_path ? '/storage/' + item.supervisor_signature_path : '';
    const sigHod = item.hod_signature_path ? '/storage/' + item.hod_signature_path : '';

    win.document.open();
    win.document.write(`<!DOCTYPE html>
<html><head><meta charset="UTF-8">
<title>Borang Kelulusan Perjalanan - ${item.no_tiket}</title>
<style>
    @page { size: A4; margin: 10mm 12mm; }
    * { box-sizing: border-box; }
    body { font-family: 'Times New Roman', Times, serif; font-size: 11px; color: #000; margin: 0; padding: 0; line-height: 1.2; }
    html, body { height: 100%; }
    .ref-line { text-align: right; font-size: 10px; margin-bottom: 2px; }
    .form-title { text-align: center; font-weight: bold; font-size: 14px; text-transform: uppercase; margin: 2px 0; }
    .form-subtitle { text-align: center; font-size: 10px; font-style: italic; margin-bottom: 6px; }
    .section-title { font-weight: bold; margin: 20px 0 4px; border-bottom: 1px solid #000; padding-bottom: 1px; font-size: 11px; }
    .field-line { display: flex; margin-bottom: 3px; }
    .field-num { width: 16px; flex-shrink: 0; }
    .field-label { width: 190px; flex-shrink: 0; }
    .field-colon { width: 12px; flex-shrink: 0; }
    .field-value { flex: 1; border-bottom: 1px dotted #444; min-height: 14px; }
    .pegawai-grid { display: grid; grid-template-columns: 1fr 1fr; column-gap: 20px; margin: 2px 0 4px 16px; }
    .pegawai-slot { display: flex; margin-bottom: 2px; }
    .pegawai-slot .num { width: 16px; }
    .pegawai-slot .value { flex: 1; border-bottom: 1px dotted #444; min-height: 13px; }
    .jenis-block { margin: 4px 0 6px; }
    .jenis-main { display: flex; align-items: baseline; gap: 6px; font-weight: bold; margin-bottom: 2px; }
    .jenis-note { font-weight: normal; font-style: italic; font-size: 10px; }
    .jenis-item { display: flex; gap: 6px; margin: 1px 0 1px 18px; }
    .jenis-item .num { width: 14px; }
    .chk { font-size: 12px; }
    .sign-block { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 6px; }
    .sign-col { width: 48%; }
    .sign-img { width: auto; max-width: 180px; height: 45px; object-fit: contain; display: block; margin: 2px auto; }
    .sign-placeholder { border-bottom: 1px solid #000; height: 35px; width: 180px; margin: 2px auto; }
    .approval-line { display: flex; align-items: center; gap: 6px; margin: 2px 0; }
    .approval-line .chk { font-size: 12px; }
    .catatan-box { border-bottom: 1px dotted #444; min-height: 14px; margin: 2px 0 2px 18px; }
    .section-c-sign { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; margin-top: 8px; }
    .section-c-sign .line { border-bottom: 1px solid #000; width: 220px; margin: 4px auto 2px; }
    .notes { margin-top: 10px; font-size: 9.5px; line-height: 1.15; }
    .notes p { margin: 1px 0; }
    .page-break { page-break-before: always; break-before: page; }
    .attachments-grid { margin-top: 8px; }
    .attachment-card { border: 1px solid #999; padding: 8px; margin-bottom: 8px; }
    .attachment-title { font-weight: bold; margin-bottom: 6px; }
    .attachment-preview { width: 100%; max-height: 240mm; object-fit: contain; }
    .attachment-file-note { font-size: 10px; word-break: break-word; }
</style></head><body>

<div class="ref-line">RUJUKAN: ${item.no_tiket}</div>
<div class="form-title">Kelulusan Perjalanan Pegawai Jabatan Hutan Sarawak</div>

<div class="section-title">A. DILENGKAPKAN OLEH PEMOHON</div>

<div class="field-line"><div class="field-num">1</div><div class="field-label">Bahagian/Unit/Seksyen</div><div class="field-colon">:</div><div class="field-value">${item.bahagian || ''}</div></div>
<div class="field-line"><div class="field-num">2</div><div class="field-label">Nama Pegawai</div><div class="field-colon">:</div><div class="field-value">${item.nama || ''}</div></div>
<div class="field-line"><div class="field-num">3</div><div class="field-label">Jawatan dan Gred</div><div class="field-colon">:</div><div class="field-value">${item.jawatan || ''}</div></div>

<div class="field-line"><div class="field-num">4</div><div class="field-label">Pegawai Lain Yang Turut Serta &amp; Gred</div><div class="field-colon">:</div><div class="field-value"></div></div>
<div class="pegawai-grid">
    ${pegawaiSlots.map(function (v, i) {
        return '<div class="pegawai-slot"><span class="num">' + (i + 1) + '.</span><span class="value">' + v + '</span></div>';
    }).join('')}
</div>

<div class="field-line"><div class="field-num">5</div><div class="field-label">Destinasi Perjalanan</div><div class="field-colon">:</div><div class="field-value">${item.destinasi_perjalanan || ''}</div></div>
<div class="field-line"><div class="field-num">6</div><div class="field-label">Tarikh Perjalanan</div><div class="field-colon">:</div><div class="field-value">${item.tarikh_perjalanan || ''}</div></div>
<div class="field-line"><div class="field-num">7</div><div class="field-label">Tarikh Kembali</div><div class="field-colon">:</div><div class="field-value">${item.tarikh_kembali || ''}</div></div>

<div class="field-line"><div class="field-num">8</div><div class="field-label">Jenis Permohonan (sila isi diruangan bertanda)</div></div>

<div class="jenis-block">
    <div class="jenis-main"><span class="chk">${box(jenis.kenderaanSendiri)}</span><span>a) Menggunakan Kenderaan Sendiri</span></div>
    ${kenderaanRows}
</div>
<div class="jenis-block">
    <div class="jenis-main"><span class="chk">${box(jenis.penerbangan)}</span><span>b) Penerbangan Selain Air Borneo</span><span class="jenis-note">(sila kepilkan dokumen sokongan)</span></div>
    ${penerbanganRows}
</div>

<div class="sign-block">
    <div class="sign-col"><div>Tarikh: ${item.created_at || ''}</div></div>
    <div class="section-c-sign">
        ${sigUser ? '<img class="sign-img" src="' + sigUser + '">' : '<div class="sign-placeholder"></div>'}
        <div class="line"></div>
        <div>Tandatangan Pemohon</div>
    </div>
</div>

<div class="section-title">B. SOKONGAN KETUA BAHAGIAN/UNIT/SEKSYEN</div>
<div class="approval-line"><span class="chk">${box(supervisorDisokong)}</span><span>Disokong (B210: ${item.supervisor_catatan_b210 || '-'} / P17: ${item.supervisor_catatan_p17 || '-'} / L: ${item.supervisor_catatan_l || '-'})</span></div>
<div class="approval-line"><span class="chk">${box(item.supervisor_status === 'Tidak disokong')}</span><span>Tidak Disokong</span></div>

<div class="sign-block">
    <div class="sign-col"><div>Tarikh: ${item.supervisor_reviewed_at || ''}</div></div>
    <div class="section-c-sign">
        ${sigSupervisor ? '<img class="sign-img" src="' + sigSupervisor + '">' : '<div class="sign-placeholder"></div>'}
        <div class="line"></div>
        <div>${item.supervisor_name || ''}</div>
        <div>${item.supervisor_jawatan || ''}</div>
    </div>
</div>

<div class="section-title">C. KELULUSAN PENGARAH/TIMBALAN PENGARAH/BAHAGIAN/UNIT PEGAWAI WILAYAH</div>
<div class="approval-line"><span class="chk">${box(hodDiluluskan)}</span><span>Diluluskan</span></div>
<div class="approval-line"><span class="chk">${box(item.hod_status === 'Tidak diluluskan')}</span><span>Tidak Diluluskan (catatan)</span></div>
<div class="catatan-box">${!hodDiluluskan ? (item.hod_catatan || '') : ''}</div>

<div class="sign-block">
    <div class="sign-col"><div>Tarikh: ${item.hod_reviewed_at || ''}</div></div>
    <div class="section-c-sign">
        ${sigHod ? '<img class="sign-img" src="' + sigHod + '">' : ''}
        <div class="line"></div>
        <div>${item.hod_name || ''}</div>
        <div>${item.hod_jawatan || ''}</div>
    </div>
</div>

<div class="notes">
    <div><strong>Nota:</strong></div>
    <p>* bagi pegawai yang sepatutnya menggunakan satu kenderaan (car pool) tetapi hendak menggunakan kenderaan sendiri.</p>
    <p>* bagi pegawai yang menggunakan kenderaan sendiri (melebihi 240km) tertakluk arahan/kawalan dalaman semasa jabatan/pekeliling.</p>
    <p>* *Potong mana yang tidak berkenaan sekiranya ketiadaan Pengarah/telah diberi penurunan kuasa.</p>
</div>

${attachmentPageHtml}

</body></html>`);

    win.document.close();

    win.onload = function() {
        win.focus();
        win.print();
    };
    setTimeout(function() {
        win.focus();
        win.print();
    }, 250);
}

function closeModal() {
	document.getElementById('modalOverlay').classList.remove('active');
}

function closeOnOverlay(event) {
	if (event.target === document.getElementById('modalOverlay')) {
		closeModal();
	}
}
</script>

</body>
</html>