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

        $complaints = $query->latest()->paginate(15)->withQueryString();
        
        // Fetch wilayahs so Blade view has access to $wilayahs
        $wilayahs = Wilayah::all();

        return view('admin.ict-aduan', compact('complaints', 'wilayahs'));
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

    public function dashboardIct()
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

        // ── MONTHLY ──
        $months = collect(range(2, 0))->map(function($i) use ($query) {
            $month = \Carbon\Carbon::now()->subMonths($i);

            return [
                'label' => $month->translatedFormat('M Y'),
                'count' => (clone $query)
                    ->whereYear('tarikh_aduan', $month->year)
                    ->whereMonth('tarikh_aduan', $month->month)
                    ->count(),
            ];
        });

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
        $belumSelesai = $status['Belum Selesai'] ?? 0;
        $selesai      = $status['Selesai'] ?? 0;

        // Still waiting for action for more than 7 days (Selesai and Tangguh/KIV are not counted)
        $lewat7Hari = (clone $query)
            ->whereIn('status', self::ICT_ACTIVE_STATUSES)
            ->whereDate('tarikh_aduan', '<=', \Carbon\Carbon::now()->subDays(7)->toDateString())
            ->count();

        $total = (clone $query)->count();

        return view('admin.dashboard-ict', compact(
            'months',
            'kategori',
            'byBahagian',
            'status',
            'wilayah',
            'total',
            'belumSelesai',
            'selesai',
            'lewat7Hari'
        ));
    }
    public function dashboardMohon()
    {
        if (Auth::user()->email !== 'admin.mohon@sarawak.gov.my') abort(403);

        // permohonan by month (last 3 months)
        $months = collect(range(2, 0))->map(function($i) {
            $month = \Carbon\Carbon::now()->subMonths($i);
            return [
                'label' => $month->translatedFormat('M Y'),
                'count' => \App\Models\BorangMuatNaikBahan::whereYear('created_at', $month->year)
                            ->whereMonth('created_at', $month->month)
                            ->count(),
            ];
        });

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
            'months', 'pengemaskinian', 'byBahagian', 'status', 'kandungan', 'total'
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

    public function updateIctStatus(Request $request, $id)
    {
        $aduan = \App\Models\BorangAduanKerosakan::findOrFail($id);

        $aduan->status = $request->status;
        $aduan->remarks = $request->remarks;

        if ($request->status === 'Tindakan Pembekal SAINS/Luar') {
            $aduan->nama_syarikat = $request->nama_syarikat;
            $aduan->no_tel_syarikat = $request->no_tel_syarikat;
            $aduan->tarikh_tindakan = $request->tarikh_tindakan;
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