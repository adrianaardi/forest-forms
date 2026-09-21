<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BookingKursus;
use App\Models\BookingKursusApplication;
use App\Models\BookingUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\SuratTawaranMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\BrevoMailer;

class KursusController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::guard('booking_user')->user();

        // Fetch user's applications with course details
        $applications = BookingKursusApplication::query()
            ->with(['kursus', 'forwardedHod', 'forwardedHod2'])
            ->where('booking_user_id', $user->id)
            ->latest()
            ->get();

        // Summary statistics
        $stats = [
            'total_applied' => $applications->count(),
            'approved' => $applications->where('status', 'approved')->count(),
            'pending_supervisor' => $applications->where('status', 'pending_supervisor')->count(),
            'pending_hod2' => $applications->where('status', 'pending_hod2')->count(),
            'pending_kursusadmin' => $applications->where('status', 'pending_kursusadmin')->count(),
            'pending_hod' => $applications->where('status', 'pending_hod')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];

        return view('kursus.user.dashboard', compact('applications', 'stats', 'user'));
    }

    private function authorizeKursusAdmin(): BookingUser
    {
        $bookingUser = Auth::guard('booking_user')->user();
        abort_unless($bookingUser && $bookingUser->is_kursusadmin, 403);

        return $bookingUser;
    }

    public function index(Request $request): View
    {
        $scope = $request->string('scope')->toString();
        $search = trim($request->string('q')->toString());
        $bookingUser = Auth::guard('booking_user')->user();

        $query = BookingKursus::query()
            ->with('creator')
            ->withCount('applications')
            ->orderBy('tarikh_mula')
            ->orderByDesc('created_at');

        if ($scope === 'dalam') {
            $query->where('is_dalam_sarawak', true);
        } elseif ($scope === 'luar') {
            $query->where('is_dalam_sarawak', false);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('tajuk', 'like', '%' . $search . '%')
                    ->orWhere('penganjur', 'like', '%' . $search . '%')
                    ->orWhere('kod_kursus', 'like', '%' . $search . '%')
                    ->orWhere('lokasi', 'like', '%' . $search . '%');
            });
        }

        $kursusList = $query->get();
        $appliedCourseIds = collect();

        if ($bookingUser) {
            $bookingUser->load('supervisor');
            $appliedCourseIds = BookingKursusApplication::where('booking_user_id', $bookingUser->id)
                ->where('status', '!=', 'rejected')
                ->pluck('kursus_id');
        }

        $stats = [
            'total' => BookingKursus::count(),
            'dalam' => BookingKursus::where('is_dalam_sarawak', true)->count(),
            'luar' => BookingKursus::where('is_dalam_sarawak', false)->count(),
        ];

        return view('kursus.index', [
            'kursusList' => $kursusList,
            'scope' => $scope,
            'search' => $search,
            'stats' => $stats,
            'bookingUser' => $bookingUser,
            'appliedCourseIds' => $appliedCourseIds,
        ]);
    }

    public function show(BookingKursus $kursus): View
    {
        $kursus->load('creator');
        $bookingUser = Auth::guard('booking_user')->user();
        $hasApplied = false;

        if ($bookingUser) {
            $bookingUser->load('supervisor');
            $hasApplied = BookingKursusApplication::where('booking_user_id', $bookingUser->id)
                ->where('status', '!=', 'rejected')
                ->pluck('kursus_id');
        }

        return view('kursus.show', [
            'kursus' => $kursus,
            'bookingUser' => $bookingUser,
            'hasApplied' => $hasApplied,
        ]);
    }

    public function create(): View
    {
        $this->authorizeKursusAdmin();

        return view('kursus.subadmin.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $bookingUser = $this->authorizeKursusAdmin();

        $validated = $this->validateKursus($request);
        $validated['created_by'] = $bookingUser->id;

        if ($request->hasFile('poster')) {
            $validated['poster_path'] = $request->file('poster')->store('kursus-poster', 'public');
        }

        BookingKursus::create($validated);

        return redirect()->route('kursus.index')
            ->with('success', 'Kursus baharu berjaya ditambah ke dalam katalog.');
    }

    public function edit(BookingKursus $kursus): View
    {
        $this->authorizeKursusAdmin();

        return view('kursus.subadmin.edit', compact('kursus'));
    }

    public function update(Request $request, BookingKursus $kursus): RedirectResponse
    {
        $this->authorizeKursusAdmin();

        $validated = $this->validateKursus($request);

        if ($request->hasFile('poster')) {
            if ($kursus->poster_path) {
                Storage::disk('public')->delete($kursus->poster_path);
            }
            $validated['poster_path'] = $request->file('poster')->store('kursus-poster', 'public');
        }

        $kursus->update($validated);

        return redirect()->route('kursus.show', $kursus)
            ->with('success', 'Kursus berjaya dikemaskini.');
    }

public function approvedList(BookingKursus $kursus): View
{
    $this->authorizeKursusAdmin();

    $applications = $kursus->applications()
        ->with(['user', 'forwardedHod', 'forwardedHod2']) 
        ->where('status', 'approved')
        ->orderBy('created_at')
        ->get();

    $pendingApplications = $kursus->applications()
        ->with(['user.wilayah', 'forwardedHod', 'forwardedHod2'])
        ->where('status', 'pending_kursusadmin')
        ->orderBy('created_at')
        ->get();

    $hasYuran = (float) $kursus->yuran > 0;

    $pendingApplications->transform(function ($application) use ($hasYuran) {
        if ($hasYuran) {
            // Paid course: ultimately routes to HOD; blade for paid reads available_hod2s
            $candidates = BookingUser::query()
                ->where('is_hod', true)
                ->where('wilayah_id', $application->user?->wilayah_id)
                ->orderBy('name')
                ->get(['id', 'name', 'jawatan']);

            $application->setAttribute('available_hod2s', $candidates);
            $application->setAttribute('available_hods', collect());
        } else {
            // Free course: ultimately routes to HOD2; blade for free reads available_hods
            $candidates = BookingUser::query()
                ->where('is_hod2', true)
                ->where('wilayah_id', $application->user?->wilayah_id)
                ->orderBy('name')
                ->get(['id', 'name', 'jawatan']);

            $application->setAttribute('available_hods', $candidates);
            $application->setAttribute('available_hod2s', collect());
        }

        return $application;
    });

    return view('kursus.subadmin.list-excel', compact('kursus', 'applications', 'pendingApplications'));
}

    public function approvedListExport(BookingKursus $kursus): StreamedResponse
    {
        $this->authorizeKursusAdmin();

        $applications = $kursus->applications()
            ->with(['user', 'forwardedHod', 'forwardedHod2'])   // added forwardedHod/forwardedHod2
            ->where('status', 'approved')
            ->orderBy('created_at')
            ->get();

        $filename = Str::slug($kursus->tajuk) . '-senarai-lulus.csv';

        return response()->streamDownload(function () use ($applications) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Nama', 'Emel', 'Bahagian', 'Jawatan', 'Telefon', 'Tarikh Mohon']);

            foreach ($applications as $application) {
                fputcsv($handle, [
                    $application->user?->name,
                    $application->user?->email,
                    $application->user?->bahagian,
                    $application->user?->jawatan,
                    $application->user?->phone,
                    $application->created_at->format('d/m/Y'),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function validateKursus(Request $request): array
    {
        $rawCoordinators = $request->input('coordinators');
        $rawModules = $request->input('modules');

        $validated = $request->validate([
            'kod_kursus' => 'nullable|string|max:50',
            'tajuk' => 'required|string|max:255',
            'penganjur' => 'required|string|max:255',
            'anjuran_bahagian' => 'nullable|string|max:255',
            'anjuran_jabatan' => 'nullable|string|max:255',
            'anjuran_kementerian' => 'nullable|string|max:255',
            'ringkasan' => 'required|string|max:1200',
            'sinopsis' => 'nullable|string|max:5000',
            'objektif' => 'nullable|string|max:3000',
            'syarat_tambahan' => 'nullable|string|max:2000',
            'lokasi' => 'required|string|max:255',
            'tarikh_mula' => 'required|date',
            'tarikh_tamat' => 'required|date|after_or_equal:tarikh_mula',
            'tarikh_buka_permohonan' => 'nullable|date',
            'tarikh_tutup_permohonan' => 'nullable|date|after_or_equal:tarikh_buka_permohonan',
            'jumlah_tempat' => 'required|integer|min:1|max:999',
            'yuran' => 'nullable|numeric|min:0|max:999999.99',
            'is_dalam_sarawak' => 'required|boolean',
            'poster' => 'nullable|image|max:4096',
        ]);

        $validated['objektif'] = $this->linesToArray($request->input('objektif'));
        $validated['coordinators'] = $this->jsonToArray($rawCoordinators);
        $validated['modules'] = $this->jsonToArray($rawModules);

        unset($validated['poster']);

        return $validated;
    }

    private function linesToArray(?string $value): ?array
    {
        if (blank($value)) {
            return null;
        }

        $lines = array_values(array_filter(array_map('trim', explode("\n", $value)), fn ($line) => $line !== ''));

        return $lines ?: null;
    }

    private function jsonToArray($value): ?array
    {
        if (blank($value)) {
            return null;
        }

        if (is_array($value)) {
            return $value !== [] ? $value : null;
        }

        $decoded = json_decode((string) $value, true);

        return json_last_error() === JSON_ERROR_NONE && is_array($decoded) && $decoded !== [] ? $decoded : null;
    }

    public function apply(Request $request, BookingKursus $kursus): RedirectResponse
    {
        $bookingUser = Auth::guard('booking_user')->user();

        $existingApplication = BookingKursusApplication::where('kursus_id', $kursus->id)
            ->where('booking_user_id', $bookingUser->id)
            ->first();

        if ($existingApplication && $existingApplication->status !== 'rejected') {
            return redirect()->route('kursus.index')
                ->with('info', 'Anda telah menghantar permohonan untuk kursus ini sebelum ini.');
        }

        if (empty($bookingUser->supervisor_id)) {
            return redirect()->route('kursus.index')->with('error', 'Penyelia belum ditetapkan. Sila kemas kini penyelia anda di halaman profil sebelum memohon kursus.');
        }

        $validated = $request->validate([
            'keterangan_tugas' => 'required|string|max:250',
            'is_kelulusan_penyelia' => 'required|accepted',
            'is_pengakuan_benar' => 'required|accepted',
            'is_bersetuju_syarat' => 'required|accepted',
        ]);

        $data = [
            'status' => 'pending_supervisor',
            'keterangan_tugas' => $validated['keterangan_tugas'],
            'is_kelulusan_penyelia' => true,
            'is_pengakuan_benar' => true,
            'is_bersetuju_syarat' => true,
            'catatan_penyelia' => null,
            'catatan_kursusadmin' => null,
            'catatan_hod' => null,
            'catatan_hod2' => null,
            'forwarded_hod_id' => null,
            'forwarded_hod2_id' => null,
            'supervisor_reviewed_at' => null,
            'kursusadmin_reviewed_at' => null,
            'hod_reviewed_at' => null,
            'hod2_reviewed_at' => null,
        ];

        if ($existingApplication) {
            $existingApplication->update($data);
        } else {
            BookingKursusApplication::create($data + [
                'kursus_id' => $kursus->id,
                'booking_user_id' => $bookingUser->id,
            ]);
        }

        return redirect()->route('kursus.index')
            ->with('success', 'Permohonan kursus anda telah dihantar.');
    }

    public function supervisorIndex(Request $request): View
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_supervisor, 403);

        $search = trim($request->string('search')->toString());
        $status = strtolower($request->string('status')->toString());

        $query = BookingKursusApplication::query()
            ->with(['user.wilayah', 'kursus'])
            ->whereHas('user', fn ($builder) => $builder->where('supervisor_id', $user->id));

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('kursus', fn ($kursusQuery) => $kursusQuery->where('tajuk', 'like', '%' . $search . '%'));
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('kursus.supervisor.view', compact('applications'));
    }

    public function supervisorReview(Request $request, BookingKursusApplication $application): RedirectResponse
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

            return back()->with('success', 'Permohonan kursus telah ditolak.');
        }

        $application->update([
            'status' => 'pending_kursusadmin',
            'catatan_penyelia' => $validated['catatan'],
            'supervisor_reviewed_at' => now(),
        ]);

        return back()->with('success', 'Permohonan disokong dan dihantar kepada Unit Training.');
    }

    // --- STEP 2 (FREE COURSES): HOD2 ---
    public function hod2Index(Request $request): View
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_hod2, 403);

        $search = trim($request->string('search')->toString());
        $status = strtolower($request->string('status')->toString());

        $query = BookingKursusApplication::query()
            ->with(['user.wilayah', 'kursus'])
            ->where('forwarded_hod2_id', $user->id);

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('kursus', fn ($kursusQuery) => $kursusQuery->where('tajuk', 'like', '%' . $search . '%'));
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('kursus.hod2.view', compact('applications'));
    }

public function hod2Review(Request $request, BookingKursusApplication $application): RedirectResponse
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

if ($validated['action'] === 'approve') {
    $this->sendSuratTawaran($application->fresh(['kursus', 'user']), $user);
}

return back()->with('success', $validated['action'] === 'approve'
    ? 'Permohonan telah diluluskan secara rasmi.'
    : 'Permohonan kursus telah ditolak.');
}

public function adminApplicationsIndex(Request $request): View
{
    $this->authorizeKursusAdmin();

    $search = trim($request->string('search')->toString());
    $status = strtolower($request->string('status')->toString());

    $query = BookingKursusApplication::query()
        ->with(['user.wilayah', 'kursus'])
        ->where('status', 'pending_kursusadmin');

    if ($status !== '') {
        $query->where('status', $status);
    }

    if ($search !== '') {
        $query->where(function ($builder) use ($search) {
            $builder->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'))
                ->orWhereHas('kursus', fn ($kursusQuery) => $kursusQuery->where('tajuk', 'like', '%' . $search . '%'));
        });
    }

    $applications = $query->latest()->paginate(15)->withQueryString();

    $applications->getCollection()->transform(function ($application) {
        $isFree = $application->kursus && (float) $application->kursus->yuran == 0;

        if ($isFree) {
            // Free course: Kursus Admin forwards to HOD2
            $application->available_hods = BookingUser::where('is_hod2', true)
                ->where('wilayah_id', $application->user?->wilayah_id)
                ->orderBy('name')
                ->get(['id', 'name', 'jawatan']);
            $application->available_hod2s = collect();
        } else {
            // Paid course: Kursus Admin forwards to HOD
            $application->available_hod2s = BookingUser::where('is_hod', true)
                ->where('wilayah_id', $application->user?->wilayah_id)
                ->orderBy('name')
                ->get(['id', 'name', 'jawatan']);
            $application->available_hods = collect();
        }

        return $application;
    });

    return view('kursus.subadmin.applications', compact('applications'));
}

public function adminReview(Request $request, BookingKursus $kursus, BookingKursusApplication $application): RedirectResponse
{
    $this->authorizeKursusAdmin();
    abort_unless($application->status === 'pending_kursusadmin', 403);

    $isFree = (float) ($application->kursus?->yuran ?? 0) == 0;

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

        return back()->with('success', 'Permohonan kursus telah ditolak.');
    }

    if ($isFree) {
    // yuran == 0: Kursus Admin -> HOD2 (final stage handled by hod2Review)
        $forwardedHod2 = BookingUser::where('id', $validated['forwarded_hod_id'] ?? null)   // read the field actually submitted
            ->where('is_hod2', true)
            ->first();

        if (!$forwardedHod2 || (int) $forwardedHod2->wilayah_id !== (int) $application->user?->wilayah_id) {
            return back()->withErrors(['forwarded_hod_id' => 'HOD2 yang dipilih tidak sah untuk wilayah pemohon ini.']);
        }

        $application->update([
            'status' => 'pending_hod2',   // must match hod2Review's guard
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

    public function hodIndex(Request $request): View
    {
        $user = Auth::guard('booking_user')->user();
        abort_unless($user && $user->is_hod, 403);

        $search = trim($request->string('search')->toString());
        $status = strtolower($request->string('status')->toString());

        $query = BookingKursusApplication::query()
            ->with(['user.wilayah', 'kursus'])
            ->where('forwarded_hod_id', $user->id);

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('kursus', fn ($kursusQuery) => $kursusQuery->where('tajuk', 'like', '%' . $search . '%'));
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('kursus.hod.view', compact('applications'));
    }

public function hodReview(Request $request, BookingKursusApplication $application): RedirectResponse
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

if ($validated['action'] === 'approve') {
    $this->sendSuratTawaran($application->fresh(['kursus', 'user']), $user);
}

return back()->with('success', $validated['action'] === 'approve'
    ? 'Permohonan telah diluluskan secara rasmi.'
    : 'Permohonan kursus telah ditolak.');
}

    public function destroy(BookingKursus $kursus): RedirectResponse
    {
        $this->authorizeKursusAdmin();

        if ($kursus->poster_path) {
            Storage::disk('public')->delete($kursus->poster_path);
        }

        $kursus->delete();

        return redirect()->route('kursus.index')
            ->with('success', 'Kursus berjaya dipadam.');
    }

    private function sendSuratTawaran(BookingKursusApplication $application, BookingUser $signer): void
{
    $applicant = $application->user;

    if (!$applicant || !$applicant->email) {
        return;
    }

    $pdf = Pdf::loadView('kursus.pdf.surat-tawaran', [
        'application' => $application,
        'kursus' => $application->kursus,
        'pemohon' => $applicant,
        'signer' => $signer,
    ])->setPaper('a4');

    $htmlContent = view('kursus.mail.surat-tawaran-body', [
        'application' => $application,
    ])->render();

    BrevoMailer::send(
        $applicant->email,
        $applicant->name,
        'Surat Tawaran - ' . $application->kursus->tajuk,
        $htmlContent,
        [
            [
                'name' => 'Surat-Tawaran-' . $application->id . '.pdf',
                'content' => base64_encode($pdf->output()),
            ],
        ]
    );
}

public function resendSuratTawaran(BookingKursus $kursus, BookingKursusApplication $application)
{
    $this->authorizeKursusAdmin();

    abort_unless((int) $application->kursus_id === (int) $kursus->id, 404);
    abort_unless($application->status === 'approved', 404);

    $signer = $this->resolveFinalSigner($application);

    if (!$signer) {
        return back()->withErrors(['resend' => 'Tidak dapat mengenal pasti pegawai yang meluluskan permohonan ini.']);
    }

    $this->sendSuratTawaran($application->fresh(['kursus', 'user']), $signer);

    return back()->with('success', 'Surat tawaran telah dihantar semula kepada ' . $application->user?->name . '.');
}

public function removeApproved(BookingKursus $kursus, BookingKursusApplication $application)
{
    $this->authorizeKursusAdmin();

    abort_unless((int) $application->kursus_id === (int) $kursus->id, 404);

    $namaPemohon = $application->user?->name;

    $application->delete();

    return back()->with('success', 'Pemohon ' . $namaPemohon . ' telah dikeluarkan daripada senarai diluluskan.');
}

private function resolveFinalSigner(BookingKursusApplication $application): ?BookingUser
{
    $isFree = (float) ($application->kursus?->yuran ?? 0) == 0;

    // Free courses: HOD2 is the final approver. Paid courses: HOD is the final approver.
    return $isFree ? $application->forwardedHod2 : $application->forwardedHod;
}

    private function issueSuratTawaran(BookingKursusApplication $application, BookingUser $signer): void
    {
        $application->load(['user.supervisor', 'kursus']);

        $signatureBase64 = null;
        if ($signer->signature && Storage::disk('public')->exists($signer->signature)) {
            $mime = Storage::disk('public')->mimeType($signer->signature);
            $data = Storage::disk('public')->get($signer->signature);
            $signatureBase64 = "data:{$mime};base64," . base64_encode($data);
        }

        $kursus = $application->kursus;

        $pdf = Pdf::loadView('pdf.surat-tawaran', [
            'application' => $application,
            'signer' => $signer,
            'signatureBase64' => $signatureBase64,
            'melaluiText' => 'Ketua Bahagian Khidmat Pengurusan', // adjust if this varies
            'tarikhRingkas' => $kursus->tarikh_mula->isSameDay($kursus->tarikh_tamat)
                ? $kursus->tarikh_mula->translatedFormat('d F Y')
                : $kursus->tarikh_mula->format('d') . ' - ' . $kursus->tarikh_tamat->translatedFormat('d F Y'),
            'tarikhPenuh' => $kursus->tarikh_mula->isSameDay($kursus->tarikh_tamat)
                ? $kursus->tarikh_mula->translatedFormat('d F Y (l)')
                : $kursus->tarikh_mula->translatedFormat('d F Y') . ' hingga ' . $kursus->tarikh_tamat->translatedFormat('d F Y'),
            'masa' => $kursus->tarikh_mula->format('g.i A') . ' hingga ' . $kursus->tarikh_tamat->format('g.i A'),
            'tarikhSurat' => now()->translatedFormat('d F Y'),
        ]);

        $binary = $pdf->output();
        $filename = Str::slug($kursus->tajuk) . '-surat-tawaran-' . $application->id . '.pdf';

        $path = 'surat-tawaran/' . $filename;
        Storage::disk('local')->put($path, $binary); // private disk — contains PII

        $application->update([
            'surat_tawaran_path' => $path,
            'surat_tawaran_sent_at' => now(),
        ]);

        if ($application->user?->email) {
            Mail::to($application->user->email)->send(
                new SuratTawaranMail($application, $binary, $filename)
            );
        }
    }

    public function sahkanPermohonanIndex(Request $request): View
{
    $user = Auth::guard('booking_user')->user();
    abort_unless($user && ($user->is_supervisor || $user->is_hod || $user->is_hod2), 403);

    $supervisorApplications = null;

    if ($user->is_supervisor) {
        $search = trim($request->string('penyelia_search')->toString());
        $status = strtolower($request->string('penyelia_status')->toString());

        $query = BookingKursusApplication::query()
            ->with(['user.wilayah', 'kursus'])
            ->whereHas('user', fn ($builder) => $builder->where('supervisor_id', $user->id));

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->whereHas('user', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('kursus', fn ($q) => $q->where('tajuk', 'like', '%' . $search . '%'));
            });
        }

        $supervisorApplications = $query->latest()
            ->paginate(15, ['*'], 'penyelia_page')
            ->withQueryString();
    }

    $kelulusanApplications = null;

    if ($user->is_hod || $user->is_hod2) {
        $search = trim($request->string('kelulusan_search')->toString());
        $status = strtolower($request->string('kelulusan_status')->toString());

        // HOD and HOD2 share the same table here — a row belongs to this
        // user either as the forwarded HOD or the forwarded HOD2.
        $query = BookingKursusApplication::query()
            ->with(['user.wilayah', 'kursus'])
            ->where(function ($builder) use ($user) {
                $builder->where('forwarded_hod_id', $user->id)
                    ->orWhere('forwarded_hod2_id', $user->id);
            });

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->whereHas('user', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('kursus', fn ($q) => $q->where('tajuk', 'like', '%' . $search . '%'));
            });
        }

        $kelulusanApplications = $query->latest()
            ->paginate(15, ['*'], 'kelulusan_page')
            ->withQueryString();
    }

    $activeTab = $request->string('active')->toString();
    if (!in_array($activeTab, ['penyelia', 'kelulusan'], true)) {
        $activeTab = $user->is_supervisor ? 'penyelia' : 'kelulusan';
    }

    return view('kursus.sahkan-permohonan.view', [
        'user' => $user,
        'supervisorApplications' => $supervisorApplications,
        'kelulusanApplications' => $kelulusanApplications,
        'activeTab' => $activeTab,
    ]);
}
}