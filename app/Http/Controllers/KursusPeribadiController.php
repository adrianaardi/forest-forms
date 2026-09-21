<?php

namespace App\Http\Controllers;

use App\Models\BookingKursusPeribadi;
use App\Models\BookingUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KursusPeribadiController extends Controller
{
    private function authorizeKursusAdmin(): BookingUser
    {
        $bookingUser = Auth::guard('booking_user')->user();
        abort_unless($bookingUser && $bookingUser->is_kursusadmin, 403);

        return $bookingUser;
    }

    public function create()
    {
        $bookingUser = Auth::guard('booking_user')->user();

        return view('kursus.user.peribadi-apply',  [
            'bookingUser' => $bookingUser,
        ]);
    }

    public function store(Request $request)
    {
        $bookingUser = Auth::guard('booking_user')->user();

        $validated = $request->validate([
            'tajuk' => 'required|string|max:255',
            'penganjur' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tarikh_mula' => 'required|date',
            'tarikh_tamat' => 'required|date|after_or_equal:tarikh_mula',
            'is_dalam_sarawak' => 'required|boolean',
            'yuran' => 'nullable|numeric|min:0|max:999999.99',
            'keterangan_tugas' => ['nullable', 'string'],

            'pegawai_turut_serta' => ['nullable', 'array'],
            'pegawai_turut_serta.*' => ['nullable', 'string', 'max:255'],

            'katalog' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'surat_jemputan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'sebut_harga' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            'is_kelulusan_penyelia' => ['required', 'accepted'],
            'is_pengakuan_benar' => ['required', 'accepted'],
            'is_bersetuju_syarat' => ['required', 'accepted'],
        ]);

        // Drop empty repeatable rows
        $pegawai = collect($request->input('pegawai_turut_serta', []))
            ->filter(fn ($v) => trim((string) $v) !== '')
            ->values()
            ->all();

        $data = [
            'booking_user_id' => auth('booking_user')->id(),
            'keterangan_tugas' => $validated['keterangan_tugas'] ?? null,
            'pegawai_turut_serta' => $pegawai,
            'is_kelulusan_penyelia' => true,
            'is_pengakuan_benar' => true,
            'is_bersetuju_syarat' => true,
            'status' => 'pending_supervisor',
        ];

        foreach (['katalog', 'surat_jemputan', 'sebut_harga'] as $field) {
            if ($request->hasFile($field)) {
                $data["{$field}_path"] = $request->file($field)
                    ->store('kursus-peribadi', 'public');
            }
        }

        BookingKursusPeribadi::create($data + [
            'booking_user_id' => $bookingUser->id,
        ]);

        return redirect()
            ->route('kursus.index')
            ->with('success', 'Permohonan kursus peribadi telah dihantar untuk kelulusan penyelia.');
    }

    // --- STEP 1: SUPERVISOR ---
    public function supervisorIndex(Request $request): View
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_supervisor, 403);

        $search = trim($request->string('search')->toString());
        $status = strtolower($request->string('status')->toString());

        $query = BookingKursusPeribadi::query()
            ->with(['user.wilayah'])
            ->whereHas('user', fn ($builder) => $builder->where('supervisor_id', $user->id));

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'));
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('kursus-peribadi.supervisor.view', compact('applications'));
    }

    public function supervisorReview(Request $request, BookingKursusPeribadi $application): RedirectResponse
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_supervisor, 403);
        abort_unless(optional($application->user)->supervisor_id === $user->id, 403);
        abort_unless($application->status === 'pending_supervisor', 403);

        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'catatan' => 'required|string|max:1000',
        ]);

        if ($validated['action'] === 'reject') {
            $application->update([
                'status' => 'rejected',
                'catatan_penyelia' => $validated['catatan'],
                'supervisor_reviewed_at' => now(),
            ]);

            return back()->with('success', 'Permohonan kursus peribadi telah ditolak.');
        }

        $application->update([
            'status' => 'pending_kursusadmin',
            'catatan_penyelia' => $validated['catatan'],
            'supervisor_reviewed_at' => now(),
        ]);

        return back()->with('success', 'Permohonan disokong dan dihantar kepada Unit Training.');
    }

    // --- STEP 2: KURSUS ADMIN (routes to HOD2 if free, HOD if paid) ---
    public function adminApplicationsIndex(Request $request): View
    {
        $this->authorizeKursusAdmin();

        $search = trim($request->string('search')->toString());
        $status = strtolower($request->string('status')->toString());

        $query = BookingKursusPeribadi::query()
            ->with(['user.wilayah'])
            ->where('status', 'pending_kursusadmin');

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'));
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        $applications->getCollection()->transform(function ($application) {
            $isFree = (float) ($application->yuran ?? 0) == 0;

            if ($isFree) {
                // Free: Kursus Admin forwards to HOD2
                $application->available_hods = BookingUser::where('is_hod2', true)
                    ->where('wilayah_id', $application->user?->wilayah_id)
                    ->orderBy('name')
                    ->get(['id', 'name', 'jawatan']);
                $application->available_hod2s = collect();
            } else {
                // Paid: Kursus Admin forwards to HOD
                $application->available_hod2s = BookingUser::where('is_hod', true)
                    ->where('wilayah_id', $application->user?->wilayah_id)
                    ->orderBy('name')
                    ->get(['id', 'name', 'jawatan']);
                $application->available_hods = collect();
            }

            return $application;
        });

        return view('kursus-peribadi.subadmin.applications', compact('applications'));
    }

    public function adminReview(Request $request, BookingKursusPeribadi $application): RedirectResponse
    {
        $this->authorizeKursusAdmin();
        abort_unless($application->status === 'pending_kursusadmin', 403);

        $isFree = (float) ($application->yuran ?? 0) == 0;

        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'catatan' => 'required|string|max:1000',
            'forwarded_hod_id' => [
                ($isFree && $request->input('action') === 'approve') ? 'required' : 'nullable',
                'integer',
                'exists:booking_users,id',
            ],
            'forwarded_hod2_id' => [
                (!$isFree && $request->input('action') === 'approve') ? 'required' : 'nullable',
                'integer',
                'exists:booking_users,id',
            ],
        ]);

        if ($validated['action'] === 'reject') {
            $application->update([
                'status' => 'rejected',
                'catatan_kursusadmin' => $validated['catatan'],
                'kursusadmin_reviewed_at' => now(),
            ]);

            return back()->with('success', 'Permohonan kursus peribadi telah ditolak.');
        }

        if ($isFree) {
            // yuran == 0: Kursus Admin -> HOD2 (final stage handled by hod2Review)
            $forwardedHod2 = BookingUser::where('id', $validated['forwarded_hod_id'] ?? null)
                ->where('is_hod2', true)
                ->first();

            if (!$forwardedHod2 || (int) $forwardedHod2->wilayah_id !== (int) $application->user?->wilayah_id) {
                return back()->withErrors(['forwarded_hod_id' => 'HOD2 yang dipilih tidak sah untuk wilayah pemohon ini.']);
            }

            $application->update([
                'status' => 'pending_hod2',
                'catatan_kursusadmin' => $validated['catatan'],
                'forwarded_hod2_id' => $forwardedHod2->id,
                'kursusadmin_reviewed_at' => now(),
            ]);

            return back()->with('success', 'Permohonan disokong dan dihantar kepada Ketua Jabatan/Timbalan Pengarah.');
        }

        // yuran > 0: Kursus Admin -> HOD (final stage handled by hodReview)
        $forwardedHod = BookingUser::where('id', $validated['forwarded_hod2_id'] ?? null)
            ->where('is_hod', true)
            ->first();

        if (!$forwardedHod || (int) $forwardedHod->wilayah_id !== (int) $application->user?->wilayah_id) {
            return back()->withErrors(['forwarded_hod2_id' => 'HOD yang dipilih tidak sah untuk wilayah pemohon ini.']);
        }

        $application->update([
            'status' => 'pending_hod',
            'catatan_kursusadmin' => $validated['catatan'],
            'forwarded_hod_id' => $forwardedHod->id,
            'kursusadmin_reviewed_at' => now(),
        ]);

        return back()->with('success', 'Permohonan disokong dan dihantar kepada Pengarah/Timbalan Pengarah.');
    }

    // --- STEP 3a (PAID COURSES): HOD ---
    public function hodIndex(Request $request): View
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_hod, 403);

        $search = trim($request->string('search')->toString());
        $status = strtolower($request->string('status')->toString());

        $query = BookingKursusPeribadi::query()
            ->with(['user.wilayah'])
            ->where('forwarded_hod_id', $user->id);

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'));
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('kursus-peribadi.hod.view', compact('applications'));
    }

    public function hodReview(Request $request, BookingKursusPeribadi $application): RedirectResponse
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_hod, 403);
        abort_unless((int) $application->forwarded_hod_id === (int) $user->id, 403);
        abort_unless($application->status === 'pending_hod', 403);

        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'catatan' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => $validated['action'] === 'approve' ? 'approved' : 'rejected',
            'catatan_hod' => $validated['catatan'],
            'hod_reviewed_at' => now(),
        ]);

        // No surat tawaran here — kursus peribadi isn't a system-catalogued course.
        // Add later if you want a confirmation letter for this too.

        return back()->with('success', $validated['action'] === 'approve'
            ? 'Permohonan kursus peribadi telah diluluskan secara rasmi.'
            : 'Permohonan kursus peribadi telah ditolak.');
    }

    // --- STEP 3b (FREE COURSES): HOD2 ---
    public function hod2Index(Request $request): View
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_hod2, 403);

        $search = trim($request->string('search')->toString());
        $status = strtolower($request->string('status')->toString());

        $query = BookingKursusPeribadi::query()
            ->with(['user.wilayah'])
            ->where('forwarded_hod2_id', $user->id);

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'));
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('kursus-peribadi.hod2.view', compact('applications'));
    }

    public function hod2Review(Request $request, BookingKursusPeribadi $application): RedirectResponse
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_hod2, 403);
        abort_unless((int) $application->forwarded_hod2_id === (int) $user->id, 403);
        abort_unless($application->status === 'pending_hod2', 403);

        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'catatan' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => $validated['action'] === 'approve' ? 'approved' : 'rejected',
            'catatan_hod2' => $validated['catatan'],
            'hod2_reviewed_at' => now(),
        ]);

        return back()->with('success', $validated['action'] === 'approve'
            ? 'Permohonan kursus peribadi telah diluluskan secara rasmi.'
            : 'Permohonan kursus peribadi telah ditolak.');
    }
}