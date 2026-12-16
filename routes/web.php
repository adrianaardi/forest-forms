<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AktivitiController;
use App\Http\Controllers\Admin\BahagianController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DisplayController;
use App\Http\Controllers\Admin\IctNotificationController;
use App\Http\Controllers\Admin\KelulusanController;
use App\Http\Controllers\Admin\KursusAdminController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PergerakanDashboardController;
use App\Http\Controllers\Admin\ProfileController;

// Form Controllers
use App\Http\Controllers\BorangAduanKerosakanController;
use App\Http\Controllers\BorangKelulusanPerjalananController;
use App\Http\Controllers\BorangMuatNaikBahanController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\KursusController;

// Booking System Controllers
use App\Http\Controllers\Booking\AdminBookingController;
use App\Http\Controllers\Booking\BookingAuthController;
use App\Http\Controllers\Booking\BookingController;
use App\Http\Controllers\Booking\BookingPasswordController;
use App\Http\Controllers\Booking\BookingUserProfileController;
use App\Http\Controllers\KursusPeribadiController;

// ── 1. Homepage & Public Displays ──────────────────────────────────────────
Route::get('/', fn() => view('index'));
Route::get('/help', [HelpController::class, 'index'])->name('help.index');

Route::prefix('display')->name('display.')->group(function () {
    Route::get('/pergerakan', [DisplayController::class, 'pergerakan'])->name('pergerakan');
    Route::get('/full-display', [DisplayController::class, 'fullDisplay'])->name('full-display');
});

// ── 2. Ticket Tracking & Supervisor Verification ───────────────────────────
Route::get('/semak-tiket', fn() => view('track'))->name('track');
Route::post('/semak-tiket', function (Request $request) {
    $tiket  = strtoupper(trim($request->no_tiket));
    $result = null;
    $type   = null;

    $id = null;
    if (preg_match('/\((?:0*)(\d+)\)\s*$/', $tiket, $matches)) {
        $id = (int) $matches[1];
    } elseif (preg_match('/MSD-(\d+)\//', $tiket, $matches)) {
        $id = (int) $matches[1];
    }

    if ($id) {
        if (str_contains($tiket, '/ICT/')) {
            $record = \App\Models\BorangAduanKerosakan::find($id);
            if ($record && $record->no_tiket === $tiket) {
                $result = $record;
                $type   = 'ict';
            }
        } elseif (str_contains($tiket, '/MNB/')) {
            $record = \App\Models\BorangMuatNaikBahan::find($id);
            if ($record && $record->no_tiket === $tiket) {
                $result = $record;
                $type   = 'mnb';
            }
        } elseif (str_contains($tiket, '/KP/')) {
            $record = \App\Models\BorangKelulusanPerjalanan::find($id);
            if ($record && strtoupper($record->no_tiket) === $tiket) {
                $result = $record;
                $type   = 'kp';
            }
        }
    }

    return view('index', compact('result', 'type', 'tiket'));
})->name('track.search');

Route::prefix('semak')->name('supervisor.')->group(function () {
    Route::get('/{token}', [BorangMuatNaikBahanController::class, 'supervisorView'])->name('view');
    Route::post('/{token}', [BorangMuatNaikBahanController::class, 'supervisorApprove'])->name('approve');
});

// ── 3. Public Forms & Approval Flows ───────────────────────────────────────
Route::prefix('forms')->group(function () {
    Route::get('/ict-aduan', [BorangAduanKerosakanController::class, 'create'])->name('ict-aduan');
    Route::post('/ict-aduan', [BorangAduanKerosakanController::class, 'store']);

    Route::get('/portal-upload', [BorangMuatNaikBahanController::class, 'create'])->name('portal-upload');
    Route::post('/portal-upload', [BorangMuatNaikBahanController::class, 'store']);

    Route::get('/kelulusan-perjalanan', [BorangKelulusanPerjalananController::class, 'create'])->name('kelulusan-perjalanan');
    Route::post('/kelulusan-perjalanan', [BorangKelulusanPerjalananController::class, 'store']);
});

Route::prefix('kelulusan-flow')->name('kelulusan-flow.')->group(function () {
    Route::get('/supervisor-view', [BorangKelulusanPerjalananController::class, 'supervisorIndex'])->name('supervisor-view');
    Route::post('/supervisor-view/{borang}', [BorangKelulusanPerjalananController::class, 'supervisorReview'])->name('supervisor-review');
    Route::get('/supervisor-view/{borang}/hods', [BorangKelulusanPerjalananController::class, 'supervisorHods'])->name('supervisor-hods');

    Route::get('/hod-view', [BorangKelulusanPerjalananController::class, 'hodIndex'])->name('hod-view');
    Route::post('/hod-view/{borang}', [BorangKelulusanPerjalananController::class, 'hodReview'])->name('hod-review');

    Route::get('/accountant-view', [BorangKelulusanPerjalananController::class, 'accountantIndex'])->name('accountant-view');
});

// ── 4. Katalog Kursus (Course Catalog) ────────────────────────────────────
Route::prefix('katalog-kursus')->name('kursus.')->group(function () {
    // Static & Action Routes (Must come BEFORE dynamic /{kursus} parameters)
    Route::get('/', [KursusController::class, 'index'])->name('index');
    Route::get('/dashboard', [KursusController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/tambah', [KursusController::class, 'create'])->name('subadmin.create');
    Route::post('/', [KursusController::class, 'store'])->name('store');
    Route::get('/kursus-peribadi/mohon', [KursusPeribadiController::class, 'create'])->name('user.peribadi-apply');
    Route::post('/kursus-peribadi', [KursusPeribadiController::class, 'store'])->name('kursus-peribadi.store');

    // Supervisor
    Route::get('/kursus-peribadi/penyelia', [KursusPeribadiController::class, 'supervisorIndex'])->name('kursus-peribadi.supervisor.index');
    Route::post('/kursus-peribadi/penyelia/{application}/review', [KursusPeribadiController::class, 'supervisorReview'])->name('kursus-peribadi.supervisor.review');

    // Kursus Admin
    Route::get('/kursus-peribadi/subadmin', [KursusPeribadiController::class, 'adminApplicationsIndex'])->name('kursus-peribadi.subadmin.index');
    Route::post('/kursus-peribadi/subadmin/{application}/review', [KursusPeribadiController::class, 'adminReview'])->name('kursus-peribadi.subadmin.review');

    // HOD (paid)
    Route::get('/kursus-peribadi/hod', [KursusPeribadiController::class, 'hodIndex'])->name('kursus-peribadi.hod.index');
    Route::post('/kursus-peribadi/hod/{application}/review', [KursusPeribadiController::class, 'hodReview'])->name('kursus-peribadi.hod.review');

    // HOD2 (free)
    Route::get('/kursus-peribadi/hod2', [KursusPeribadiController::class, 'hod2Index'])->name('kursus-peribadi.hod2.index');
    Route::post('/kursus-peribadi/hod2/{application}/review', [KursusPeribadiController::class, 'hod2Review'])->name('kursus-peribadi.hod2.review');
    

    Route::get('/sahkan-permohonan', [KursusController::class, 'sahkanPermohonanIndex'])
    ->name('sahkan-permohonan.index');

    // Dynamic Route Binding
    Route::prefix('{kursus}')->group(function () {
        Route::get('/', [KursusController::class, 'show'])->name('show');
        Route::get('/edit', [KursusController::class, 'edit'])->name('subadmin.edit');
        Route::put('/', [KursusController::class, 'update'])->name('subadmin.update');
        Route::delete('/', [KursusController::class, 'destroy'])->name('destroy');
        Route::post('/mohon', [KursusController::class, 'apply'])->name('apply');

        Route::get('/senarai-lulus', [KursusController::class, 'approvedList'])->name('subadmin.approved-list');
        Route::get('/senarai-lulus/eksport', [KursusController::class, 'approvedListExport'])->name('subadmin.approved-list.export');
        
        Route::post('/permohonan/{application}/kelulusan', [KursusController::class, 'adminReview'])->name('subadmin.review');

        Route::post('diluluskan/{application}/hantar-semula', [KursusController::class, 'resendSuratTawaran'])
            ->name('subadmin.approved-list.resend');
        Route::delete('/diluluskan/{application}/buang', [KursusController::class, 'removeApproved'])
            ->name('subadmin.approved-list.remove');
            });
});

// Kursus Approvals Workflows
Route::prefix('kursus')->name('kursus.')->group(function () {
    Route::get('/supervisor', [KursusController::class, 'supervisorIndex'])->name('supervisor.index');
    Route::post('/supervisor/approve/{application}', [KursusController::class, 'supervisorReview'])->name('supervisor.review');
    Route::get('/hod', [KursusController::class, 'hodIndex'])->name('hod.index');
    Route::post('/hod/approve/{application}', [KursusController::class, 'hodReview'])->name('hod.review');
        Route::get('/supervisor', [KursusController::class, 'supervisorIndex'])->name('supervisor.index');
    Route::post('/supervisor/approve/{application}', [KursusController::class, 'supervisorReview'])->name('supervisor.review');

    Route::get('/hod', [KursusController::class, 'hodIndex'])->name('hod.index');
    Route::post('/hod/approve/{application}', [KursusController::class, 'hodReview'])->name('hod.review');

    Route::get('/hod2', [KursusController::class, 'hod2Index'])->name('hod2.index');
    Route::post('/hod2/approve/{application}', [KursusController::class, 'hod2Review'])->name('hod2.review');
});

// ── 5. JHS Admin Panel ─────────────────────────────────────────────────────
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // ICT Aduan Management
    Route::get('/dashboard-ict', [DashboardController::class, 'dashboardIct'])->name('dashboard-ict');
    Route::get('/ict-aduan', [DashboardController::class, 'ictAduan'])->name('ict-aduan');
    Route::get('/ict-aduan/export', [DashboardController::class, 'exportIct'])->name('ict-aduan.export');
    Route::get('/ict-aduan/{id}', [DashboardController::class, 'ictAduanDetail'])->name('ict-aduan.detail');
    Route::post('/ict-aduan/{id}/status', [DashboardController::class, 'updateIctStatus'])->name('ict-aduan.status');
    Route::post('/ict-aduan/{id}/maklumat', [DashboardController::class, 'updateIctInfo'])->name('ict-aduan.info');
    Route::post('/ict-aduan/delete', [DashboardController::class, 'deleteIct'])->name('ict-aduan.delete');

    // Portal Upload Management
    Route::get('/dashboard-mohon', [DashboardController::class, 'dashboardMohon'])->name('dashboard-mohon');
    Route::get('/portal-upload', [DashboardController::class, 'portalUpload'])->name('portal-upload');
    Route::get('/portal-upload/{id}', [DashboardController::class, 'portalUploadDetail'])->name('portal-upload.detail');
    Route::post('/portal-upload/{id}/status', [DashboardController::class, 'updateUploadStatus'])->name('portal-upload.status');
    Route::post('/portal-upload/delete', [DashboardController::class, 'deleteUpload'])->name('portal-upload.delete');
    Route::post('/portal-upload/resend', [DashboardController::class, 'resendSupervisorEmail'])->name('portal-upload.resend');

    // Admin Account & Profile Management
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifikasi Aduan ICT (who is emailed for which kategori masalah)
    Route::post('/accounts/notifikasi', [IctNotificationController::class, 'store'])->name('accounts.notifikasi.store');
    Route::put('/accounts/notifikasi/{id}', [IctNotificationController::class, 'update'])->name('accounts.notifikasi.update');
    Route::patch('/accounts/notifikasi/{id}/toggle', [IctNotificationController::class, 'toggle'])->name('accounts.notifikasi.toggle');
    Route::post('/accounts/notifikasi/{id}/ujian', [IctNotificationController::class, 'test'])->name('accounts.notifikasi.test');
    Route::delete('/accounts/notifikasi/{id}', [IctNotificationController::class, 'destroy'])->name('accounts.notifikasi.destroy');

    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts');
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');
    Route::put('/accounts/{id}', [AccountController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{id}', [AccountController::class, 'destroy'])->name('accounts.destroy');

    // Bahagian Supervisor
    Route::get('/bahagian', [BahagianController::class, 'index'])->name('bahagian');
    Route::post('/bahagian', [BahagianController::class, 'store'])->name('bahagian.store');
    Route::delete('/bahagian/{id}', [BahagianController::class, 'destroy'])->name('bahagian.destroy');

    // Pergerakan Pegawai
    Route::prefix('pergerakan-pegawai')->name('pergerakan.')->group(function () {
        Route::get('/', [PergerakanDashboardController::class, 'index'])->name('index');

        // Super Admin Bahagian & SubAdmin Management
        Route::post('/bahagian', [BahagianController::class, 'storeBahagian'])->name('bahagian.store');
        Route::put('/bahagian/{id}', [PergerakanDashboardController::class, 'updateBahagian'])->name('bahagian.update');
        Route::delete('/bahagian/{id}', [PergerakanDashboardController::class, 'destroyBahagian'])->name('bahagian.destroy');
        Route::post('/subadmin', [BahagianController::class, 'storeSubAdmin'])->name('subadmin.store');
        Route::put('/subadmin/{id}', [PergerakanDashboardController::class, 'updateSubAdmin'])->name('subadmin.update');
        Route::delete('/subadmin/{id}', [PergerakanDashboardController::class, 'destroySubAdmin'])->name('subadmin.destroy');

        // Pegawai
        Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
        Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
        Route::patch('/pegawai/{id}/toggle', [PegawaiController::class, 'toggleAttendance'])->name('pegawai.toggle');
        Route::patch('/pegawai/{id}/remarks', [PegawaiController::class, 'updateRemarks'])->name('pegawai.updateRemarks');

        // Aktiviti
        Route::post('/aktiviti', [AktivitiController::class, 'store'])->name('aktiviti.store');
        Route::patch('/aktiviti/{id}', [AktivitiController::class, 'update'])->name('aktiviti.update');
        Route::delete('/aktiviti/{id}', [AktivitiController::class, 'destroy'])->name('aktiviti.destroy');

        // News
        Route::post('/news', [NewsController::class, 'store'])->name('news.store');
        Route::delete('/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');
    });

    // Role Assignment: Kelulusan Perjalanan
    Route::prefix('kelulusan')->name('kelulusan.')->group(function () {
        Route::get('/', [KelulusanController::class, 'index'])->name('index');
        Route::get('/search', [KelulusanController::class, 'search'])->name('search');
        Route::post('/assign', [KelulusanController::class, 'assign'])->name('assign');
        Route::post('/remove', [KelulusanController::class, 'remove'])->name('remove');
    });

    // Role Assignment: Katalog Kursus
    Route::prefix('kursus-admin')->name('kursus-admin.')->group(function () {
        Route::get('/', [KursusAdminController::class, 'index'])->name('index');
        Route::get('/search', [KursusAdminController::class, 'search'])->name('search');
        Route::post('/assign', [KursusAdminController::class, 'assign'])->name('assign');
        Route::post('/remove', [KursusAdminController::class, 'remove'])->name('remove');
    });
});

// ── 6. Booking System ──────────────────────────────────────────────────────
Route::prefix('booking')->name('booking.')->group(function () {
    // Public Booking Routes
    Route::get('/', [BookingController::class, 'index'])->name('home');
    Route::get('/calendar', [BookingController::class, 'calendar'])->name('calendar');
    Route::post('/cancel/{token}', [BookingController::class, 'cancelBooking'])->name('cancel');

    // Authentication Routes
    Route::get('/login', fn() => redirect('/booking/calendar'))->name('login');
    Route::post('/login', [BookingAuthController::class, 'login'])->name('login.post');
    Route::get('/daftar', [BookingAuthController::class, 'showRegister'])->name('daftar');
    Route::post('/daftar', [BookingAuthController::class, 'register'])->name('daftar.post');
    Route::post('/resend-verification', [BookingAuthController::class, 'resendVerification'])->name('verify.resend');
    Route::get('/verify-email/{token}', [BookingAuthController::class, 'verifyEmail'])->name('verify');
    Route::post('/logout', [BookingAuthController::class, 'logout'])->name('logout');

    // Password Reset Routes
    Route::get('/forgot-password', [BookingPasswordController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [BookingPasswordController::class, 'sendReset'])->name('password.email');
    Route::get('/reset-password/{token}', [BookingPasswordController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [BookingPasswordController::class, 'resetPassword'])->name('password.store');

    // User Authenticated & Verified Routes
    Route::middleware('booking.verified')->group(function () {
        Route::get('/book/{bilik?}', [BookingController::class, 'showBook'])->name('book');
        Route::post('/book', [BookingController::class, 'storeBook'])->name('book.store');
        Route::post('/apply-booking-access', [BookingController::class, 'applyBookingAccess'])->name('apply-booking-access');
        Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my-bookings');

        // User Profile Management
        Route::prefix('profile')->name('user.profile')->group(function () {
            Route::get('/', [BookingUserProfileController::class, 'index']);
            Route::post('/', [BookingUserProfileController::class, 'update'])->name('.update');
            Route::post('/password', [BookingUserProfileController::class, 'updatePassword'])->name('.password');
            Route::delete('/delete', [BookingAuthController::class, 'deleteAccount'])->name('.delete');

            Route::get('/supervisors/search', [BookingUserProfileController::class, 'searchSupervisors'])->name('.supervisors.search');
            Route::post('/supervisor', [BookingUserProfileController::class, 'assignSupervisor'])->name('.supervisor.assign');
            Route::delete('/supervisor', [BookingUserProfileController::class, 'removeSupervisor'])->name('.supervisor.remove');
        });
    });

    // Booking Admin Routes
    Route::middleware('booking.admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminBookingController::class, 'dashboard'])->name('dashboard');
        Route::get('/activity-log', [AdminBookingController::class, 'activityLog'])->name('activity-log');
        Route::post('/logout', [BookingAuthController::class, 'logoutAdmin'])->name('logout');

        // User Management for Booking Admin
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [AdminBookingController::class, 'users'])->name('index');
            Route::post('/', [AdminBookingController::class, 'storeUser'])->name('store');
            Route::get('/search', [AdminBookingController::class, 'searchUsers'])->name('search');
            Route::post('/{id}/status', [AdminBookingController::class, 'updateUserStatus'])->name('status');
            Route::post('/{id}/can-book', [AdminBookingController::class, 'updateUserCanBook'])->name('can_book');
            Route::delete('/{id}', [AdminBookingController::class, 'deleteUser'])->name('delete');
            Route::post('/{id}/edit', [AdminBookingController::class, 'editUser'])->name('edit');
            Route::post('/{id}/reset-password', [AdminBookingController::class, 'resetPassword'])->name('reset_password');
            Route::post('/{id}/grant', [AdminBookingController::class, 'grantCanBook'])->name('grant');
            Route::post('/{id}/withdraw', [AdminBookingController::class, 'withdrawCanBook'])->name('withdraw');
        });
    });
});

// ── 7. Breeze Auth Routes ──────────────────────────────────────────────────
require __DIR__ . '/auth.php';