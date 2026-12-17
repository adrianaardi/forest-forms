<?php

namespace App\Http\Controllers\Admin;

use App\Mail\BrevoMailer;
use App\Http\Controllers\Controller;
use App\Models\BorangAduanKerosakan;
use App\Models\BorangMuatNaikBahan;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use App\Mail\SupervisorApprovalMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Mail\ICTStatusMail;


class DashboardController extends Controller
{
    /** Statuses that still need action (Selesai and Tangguh/KIV are left out). */
    private const ICT_ACTIVE_STATUSES = ['Belum Selesai', 'Dalam Tindakan', 'Tindakan Pembekal SAINS/Luar'];

    public function index()
    {
        $stats = [
            'total_ict'         => BorangAduanKerosakan::count(),
            'pending_upload'    => BorangMuatNaikBahan::where('status', 'Pending')->count(),
            'selesai_ict'       => BorangAduanKerosakan::where('status', 'Selesai')->count(),
            'total_upload'      => BorangMuatNaikBahan::count(),
        ];

        $recentIct    = BorangAduanKerosakan::latest()->take(3)->get();
        $recentUpload = BorangMuatNaikBahan::latest()->take(3)->get();

        return view('admin.dashboard', compact('stats', 'recentIct', 'recentUpload'));
    }

    public function ictAduan(Request $request)
    {
        $complaints = $this->filteredIctQuery($request)->latest()->paginate(15)->withQueryString();

        // Fetch wilayahs so Blade view has access to $wilayahs
        $wilayahs = Wilayah::all();

        return view('admin.ict-aduan', compact('complaints', 'wilayahs'));
    }

    /** Excel export of the complaints, using the same filters and role limits as the list. */
    public function exportIct(Request $request)
    {
        $query = $this->filteredIctQuery($request);

        $headers = [
            'No. Tiket', 'Tarikh Aduan', 'Masa', 'Nama', 'Jawatan', 'Bahagian', 'Wilayah', 'No. Telefon', 'Emel',
            'Kategori', 'Masalah Lain', 'No. Siri', 'Jenama', 'Keterangan Kerosakan', 'Status', 'Catatan Admin',
            'Nama Syarikat', 'No. Tel Syarikat', 'Tarikh Tindakan', 'Tarikh Selesai', 'Catatan Pembekal',
        ];
        $widths = [24, 13, 9, 26, 22, 34, 18, 16, 28, 14, 20, 16, 14, 44, 26, 34, 22, 16, 14, 14, 34];

        $rows = (function () use ($query) {
            foreach ($query->lazyById(500) as $c) {
                yield [
                    $c->no_tiket,
                    $c->tarikh_aduan ? \Carbon\Carbon::parse($c->tarikh_aduan)->format('d/m/Y') : '',
                    $c->masa_aduan ? substr((string) $c->masa_aduan, 0, 5) : '',
                    $c->nama,
                    $c->jawatan,
                    $c->bahagian,
                    $c->nama_wilayah,
                    $c->telefon,
                    $c->emel,
                    $c->kategori_masalah === 'lain' ? 'Lain-lain' : $c->kategori_masalah,
                    $c->masalah_lain,
                    $c->no_siri,
                    $c->jenama,
                    $c->keterangan_kerosakan,
                    $c->status,
                    $c->remarks,
                    $c->nama_syarikat,
                    $c->no_tel_syarikat,
                    $c->tarikh_tindakan ? \Carbon\Carbon::parse($c->tarikh_tindakan)->format('d/m/Y') : '',
                    $c->tarikh_selesai ? \Carbon\Carbon::parse($c->tarikh_selesai)->format('d/m/Y') : '',
                    $c->catatan_pembekal,
                ];
            }
        })();

        $path = \App\Support\SimpleXlsx::build('Aduan ICT', $headers, $rows, $widths);
        $filename = 'aduan-ict-' . now()->format('Ymd-His') . '.xlsx';

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /** The ICT complaint query with the search/status/wilayah/lewat filters and the sub-admin limit applied. */
    private function filteredIctQuery(Request $request)
    {

        $user = Auth::user();

        $query = BorangAduanKerosakan::query();

        $selectedWilayah = $request->input('wilayah_id', $request->input('wilayah'));

        if ($user->role === 'sub_admin') {

            $wilayah = \App\Models\Wilayah::find($user->wilayah_id);

            if ($user->wilayah_id || $wilayah) {
                $query->where(function ($q) use ($user, $wilayah) {
                    if ($user->wilayah_id) {
                        $q->where('wilayah_id', $user->wilayah_id);
                    }

                    if ($wilayah) {
                        $q->orWhere('wilayah', $wilayah->nama_wilayah);
                    }
                });
            }
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('bahagian', 'like', '%' . $request->search . '%')
                ->orWhere('kategori_masalah', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Dashboard "Belum Selesai" tile: everything that is not Selesai
        if ($request->boolean('belum')) {
            $query->where('status', '!=', 'Selesai');
        }

        // Dashboard "Lewat 7 Hari" tile: still open after more than 7 days
        if ($request->boolean('lewat')) {
            $query->whereIn('status', self::ICT_ACTIVE_STATUSES)
                  ->whereDate('tarikh_aduan', '<=', \Carbon\Carbon::now()->subDays(7)->toDateString());
        }

        // Admin can filter by either query key: wilayah_id or wilayah.
        if ($user->role === 'admin' && filled($selectedWilayah)) {
            if (is_numeric($selectedWilayah)) {
                $wilayahNama = Wilayah::whereKey((int) $selectedWilayah)->value('nama_wilayah');

                $query->where(function ($q) use ($selectedWilayah, $wilayahNama) {
                    $q->where('wilayah_id', (int) $selectedWilayah);

                    if ($wilayahNama) {
                        $q->orWhere('wilayah', $wilayahNama);
                    }
                });
            } else {
                $query->where('wilayah', $selectedWilayah);
            }
        }

        return $query;
    }

    public function portalUpload(Request $request)
    {
        if (Auth::user()->email !== 'admin.mohon@sarawak.gov.my') abort(403);

        $query = BorangMuatNaikBahan::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('tajuk_maklumat', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bahagian')) {
            $query->where('bahagian_nama', $request->bahagian);
        }

        $requests = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'   => BorangMuatNaikBahan::count(),
            'pending' => BorangMuatNaikBahan::where('status', 'Pending')->count(),
            'semakan' => BorangMuatNaikBahan::where('status', 'Dalam Semakan')->count(),
        ];

        $bahagianList = \App\Models\BahagianSupervisor::orderBy('nama_bahagian')->get();

        $chartData = [
            'Pending'       => \App\Models\BorangMuatNaikBahan::where('status', 'Pending')->count(),
            'Dalam Semakan' => \App\Models\BorangMuatNaikBahan::where('status', 'Dalam Semakan')->count(),
            'Diluluskan'    => \App\Models\BorangMuatNaikBahan::where('status', 'Diluluskan')->count(),
        ];

        return view('admin.portal-upload', compact('requests', 'stats', 'bahagianList', 'chartData'));
    }

    public function dashboardIct(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $query = \App\Models\BorangAduanKerosakan::query();

        // 🔒 SUB ADMIN FILTER (by wilayah)
        if ($user->role === 'sub_admin') {
            $wilayah = \App\Models\Wilayah::find($user->wilayah_id);

            if ($wilayah) {
                $query->where('wilayah', $wilayah->nama_wilayah);
            }
        }

        // ── MONTH FILTER (a single number; defaults to the current month) ──
        $now       = \Carbon\Carbon::now();
        $firstDate = (clone $query)->min('tarikh_aduan');
        $firstYear = $firstDate ? (int) \Carbon\Carbon::parse($firstDate)->year : $now->year;
        $yearOptions = range($now->year, min($firstYear, $now->year)); // newest year first

        $selectedMonth = (int) $request->input('bulan', $now->month);
        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = $now->month;
        }
        $selectedYear = (int) $request->input('tahun', $now->year);
        if (!in_array($selectedYear, $yearOptions, true)) {
            $selectedYear = $now->year;
        }

        $monthStart = \Carbon\Carbon::create($selectedYear, $selectedMonth, 1)->startOfMonth();
        $monthCount = (clone $query)
            ->whereBetween('tarikh_aduan', [$monthStart->toDateString(), $monthStart->copy()->endOfMonth()->toDateString()])
            ->count();
        $monthNames = ['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'];

        // ── KATEGORI ──
        $kategori = (clone $query)
            ->selectRaw('kategori_masalah, count(*) as count')
            ->groupBy('kategori_masalah')
            ->pluck('count', 'kategori_masalah')
            ->toArray();

        // ── BAHAGIAN ──
        $byBahagian = (clone $query)
            ->selectRaw("COALESCE(NULLIF(TRIM(bahagian), ''), 'Tidak dinyatakan') as bahagian_label, count(*) as count")
            ->groupBy('bahagian_label')
            ->orderByDesc('count')
            ->get();

        // ── STATUS ──
        $status = (clone $query)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // ── WILAYAH ──
        $wilayah = (clone $query)
            ->selectRaw('wilayah, count(*) as count')
            ->groupBy('wilayah')
            ->pluck('count', 'wilayah')
            ->mapWithKeys(fn ($count, $name) => [($name === null || $name === '') ? 'Tidak dinyatakan' : $name => $count])
            ->sortDesc()
            ->toArray();

        // ── SUMMARY NUMBERS ──
        $total   = (clone $query)->count();
        $selesai = $status['Selesai'] ?? 0;
        // Belum Selesai = every complaint that is not Selesai
        // (Belum Selesai, Dalam Tindakan, Tindakan Pembekal and Tangguh/KIV)
        $belumSelesai = $total - $selesai;

        // Status donut: "Belum Selesai" is left out, it is the sum of everything that is not Selesai
        $statusChart = [];
        foreach (['Selesai', 'Dalam Tindakan', 'Tindakan Pembekal SAINS/Luar', 'Tangguh/KIV'] as $name) {
            if (isset($status[$name])) {
                $statusChart[$name] = $status[$name];
            }
        }
        foreach ($status as $name => $count) {
            if ($name !== 'Belum Selesai' && !isset($statusChart[$name])) {
                $statusChart[$name] = $count;
            }
        }

        return view('admin.dashboard-ict', compact(
            'monthCount',
            'selectedMonth',
            'selectedYear',
            'yearOptions',
            'monthNames',
            'kategori',
            'byBahagian',
            'statusChart',
            'wilayah',
            'total',
            'belumSelesai',
            'selesai'
        ));
    }
    public function dashboardMohon(Request $request)
    {
        if (Auth::user()->email !== 'admin.mohon@sarawak.gov.my') abort(403);

        // ── YEAR FILTER (Permohonan Mengikut Bulan; defaults to the current year) ──
        $now         = \Carbon\Carbon::now();
        $firstDate   = \App\Models\BorangMuatNaikBahan::min('created_at');
        $firstYear   = $firstDate ? (int) \Carbon\Carbon::parse($firstDate)->year : $now->year;
        $yearOptions = range($now->year, min($firstYear, $now->year)); // newest year first

        $selectedYear = (int) $request->input('tahun', $now->year);
        if (!in_array($selectedYear, $yearOptions, true)) {
            $selectedYear = $now->year;
        }

        // permohonan by month: all 12 months of the selected year (0 when there are none)
        $perMonth = \App\Models\BorangMuatNaikBahan::whereYear('created_at', $selectedYear)
            ->selectRaw('MONTH(created_at) as m, count(*) as c')
            ->groupBy('m')
            ->pluck('c', 'm');

        $monthLabels = ['Jan', 'Feb', 'Mac', 'Apr', 'Mei', 'Jun', 'Jul', 'Ogo', 'Sep', 'Okt', 'Nov', 'Dis'];
        $months = collect(range(1, 12))->map(fn ($m) => [
            'label' => $monthLabels[$m - 1],
            'count' => (int) ($perMonth[$m] ?? 0),
        ]);

        // jenis pengemaskinian
        $pengemaskinian = [
            'Maklumat Baru'  => \App\Models\BorangMuatNaikBahan::where('jenis_pengemaskinian', 'Maklumat Baru')->count(),
            'Pembetulan'     => \App\Models\BorangMuatNaikBahan::where('jenis_pengemaskinian', 'Pembetulan')->count(),
            'Lain-lain'      => \App\Models\BorangMuatNaikBahan::where('jenis_pengemaskinian', 'Lain-lain')->count(),
        ];

        // permohonan by bahagian
        $byBahagian = \App\Models\BorangMuatNaikBahan::selectRaw('bahagian_nama, count(*) as count')
            ->groupBy('bahagian_nama')
            ->orderByDesc('count')
            ->get();

        // status
        $status = [
            'Pending'       => \App\Models\BorangMuatNaikBahan::where('status', 'Pending')->count(),
            'Dalam Semakan' => \App\Models\BorangMuatNaikBahan::where('status', 'Dalam Semakan')->count(),
            'Diluluskan'    => \App\Models\BorangMuatNaikBahan::where('status', 'Diluluskan')->count(),
        ];

        // jenis kandungan
        $kandungan = [
            'Pengumuman'     => \App\Models\BorangMuatNaikBahan::where('jenis_kandungan', 'Pengumuman')->count(),
            'Foto'           => \App\Models\BorangMuatNaikBahan::where('jenis_kandungan', 'Foto')->count(),
            'Event'          => \App\Models\BorangMuatNaikBahan::where('jenis_kandungan', 'Event')->count(),
            'Banner/Poster'  => \App\Models\BorangMuatNaikBahan::where('jenis_kandungan', 'Banner/Poster')->count(),
            'Jawatan Kosong' => \App\Models\BorangMuatNaikBahan::where('jenis_kandungan', 'Jawatan Kosong')->count(),
            'Lain-lain'      => \App\Models\BorangMuatNaikBahan::where('jenis_kandungan', 'Lain-lain')->count(),
        ];

        $total = \App\Models\BorangMuatNaikBahan::count();

        return view('admin.dashboard-mohon', compact(
            'months', 'selectedYear', 'yearOptions',
            'pengemaskinian', 'byBahagian', 'status', 'kandungan', 'total'
        ));
    }
    
    public function ictAduanDetail($id)
    {
        $item = BorangAduanKerosakan::findOrFail($id);
        return view('admin.ict-aduan-detail', compact('item'));
    }

    public function portalUploadDetail($id)
    {
        $item = BorangMuatNaikBahan::findOrFail($id);
        return view('admin.portal-upload-detail', compact('item'));
    }

    /**
     * Edit the complaint details (complainant + fault info) from the "Lihat" popup.
     * Status and supplier details are handled separately by updateIctStatus().
     */
    public function updateIctInfo(Request $request, $id)
    {
        // Editing complaint details is reserved for the main admin account
        // (the same account that manages other accounts).
        abort_unless(
            Auth::check() && Auth::user()->email === 'admin.aduan@sarawak.gov.my',
            403,
            'Hanya admin utama dibenarkan menyunting maklumat aduan.'
        );

        $aduan = BorangAduanKerosakan::findOrFail($id);

        $validated = $request->validate([
            'nama'                 => 'required|string|max:255',
            'jawatan'              => 'nullable|string|max:255',
            'bahagian'             => 'nullable|string|max:255',
            'wilayah_id'           => 'nullable|exists:wilayahs,id',
            'telefon'              => 'nullable|string|max:50',
            'emel'                 => 'nullable|email|max:255',
            'tarikh_aduan'         => 'required|date',
            'masa_aduan'           => 'nullable|date_format:H:i,H:i:s',
            'kategori_masalah'     => 'required|in:CPU,Monitor,Printer,Scanner,Perisian,Internet,ERMS,lain',
            'masalah_lain'         => 'nullable|string|max:255',
            'no_siri'              => 'required_if:kategori_masalah,CPU,Monitor|nullable|string|max:255',
            'jenama'               => 'required_if:kategori_masalah,CPU,Monitor|nullable|string|max:255',
            'keterangan_kerosakan' => 'nullable|string|max:5000',
        ], [
            'nama.required'          => 'Nama diperlukan.',
            'emel.email'             => 'Format emel tidak sah.',
            'tarikh_aduan.required'  => 'Tarikh aduan diperlukan.',
            'tarikh_aduan.date'      => 'Tarikh aduan tidak sah.',
            'masa_aduan.date_format' => 'Masa aduan tidak sah.',
            'no_siri.required_if'    => 'No. Siri diperlukan untuk aduan CPU dan Monitor.',
            'jenama.required_if'     => 'Jenama diperlukan untuk aduan CPU dan Monitor.',
        ]);

        // Serial number / brand only apply to CPU and Monitor; "other problem" text only to Lain-lain
        if (!in_array($validated['kategori_masalah'], ['CPU', 'Monitor'], true)) {
            $validated['no_siri'] = null;
            $validated['jenama']  = null;
        }
        if ($validated['kategori_masalah'] !== 'lain') {
            $validated['masalah_lain'] = null;
        }

        if (!empty($validated['masa_aduan']) && strlen($validated['masa_aduan']) === 5) {
            $validated['masa_aduan'] .= ':00';
        }

        // An empty wilayah choice leaves the current wilayah untouched.
        unset($validated['wilayah_id']);
        if ($request->filled('wilayah_id')) {
            $selected = Wilayah::find($request->wilayah_id);
            if ($selected) {
                $validated['wilayah_id'] = $selected->id;
                $validated['wilayah']    = $selected->nama_wilayah;
            }
        }

        $aduan->update($validated);

        return response()->json(['ok' => true, 'message' => 'Maklumat aduan berjaya dikemaskini.']);
    }

    public function updateIctStatus(Request $request, $id)
    {
        $aduan = \App\Models\BorangAduanKerosakan::findOrFail($id);

        $aduan->status = $request->status;
        $aduan->remarks = $request->remarks;

        // Tarikh Tindakan applies to every status (empty or invalid input clears it)
        $tarikhTindakan = $request->input('tarikh_tindakan');
        $aduan->tarikh_tindakan = ($tarikhTindakan && strtotime($tarikhTindakan))
            ? \Carbon\Carbon::parse($tarikhTindakan)->toDateString()
            : null;

        if ($request->status === 'Tindakan Pembekal SAINS/Luar') {
            $aduan->nama_syarikat = $request->nama_syarikat;
            $aduan->no_tel_syarikat = $request->no_tel_syarikat;
            $aduan->tarikh_selesai = $request->tarikh_selesai;
            $aduan->catatan_pembekal = $request->catatan_pembekal;
        }

        $oldStatus = $aduan->getOriginal('status');

        $aduan->save();

        // send email if status changed
        if ($oldStatus !== $aduan->status && $aduan->emel) {
            BrevoMailer::send(
                $aduan->emel,
                $aduan->nama,
                'Makluman Status Aduan Kerosakan ICT',
                view('emails.ict-status', ['aduan' => $aduan])->render()
            );
        }

        return back()->with('success', 'Status berjaya dikemaskini');
    }

    public function deleteIct(Request $request)
    {
        BorangAduanKerosakan::whereIn('id', $request->ids)->delete();
        return back();
    }

    public function updateUploadStatus(Request $request, $id)
    {
        $item = BorangMuatNaikBahan::findOrFail($id);
        $item->update(['status' => $request->status]);
        return back();
    }

    public function deleteUpload(Request $request)
    {
        BorangMuatNaikBahan::whereIn('id', $request->ids)->delete();
        return back();
    }

    public function resendSupervisorEmail(Request $request)
    {
        if (Auth::user()->email !== 'admin.mohon@sarawak.gov.my') abort(403);

        $ids = $request->ids ?? [];
        if (empty($ids)) return back()->with('error', 'Tiada rekod dipilih.');

        foreach ($ids as $id) {
            $item = BorangMuatNaikBahan::find($id);
            if ($item && ($item->status === 'Dalam Semakan' || $item->status === 'Pending')) {
                app(\App\Http\Controllers\BorangMuatNaikBahanController::class)->sendSupervisorEmail($item);
                $item->last_resent_at = now();
                $item->save();
            }
        }

        return back()->with('success', 'Emel telah dihantar semula kepada penyelia.');
    }
}