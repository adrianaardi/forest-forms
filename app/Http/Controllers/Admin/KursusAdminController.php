<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingUser;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class KursusAdminController extends Controller
{
    private const ALLOWED_EMAIL = 'admin.kursus@sarawak.gov.my';

    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        if (!$user || $user->email !== self::ALLOWED_EMAIL) {
            abort(403);
        }
    }

    public function index(): View
    {
        $this->authorizeAdmin();

        $kursusAdmins = BookingUser::where('is_kursusadmin', true)->get();
        $hods = BookingUser::where('is_hod', true)->get();
        $hod2s = BookingUser::where('is_hod2', true)->get();

        return view('kursus.admin.add-subadmin', compact('kursusAdmins', 'hods', 'hod2s'));
    }

    public function assign(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $request->validate([
            'user_id' => 'required|exists:booking_users,id',
            'role' => 'required|in:kursusadmin,hod,hod2',
        ]);

        $fieldMap = [
            'kursusadmin' => 'is_kursusadmin',
            'hod' => 'is_hod',
            'hod2' => 'is_hod2',
        ];

        $user = BookingUser::findOrFail($request->user_id);
        $user->update([$fieldMap[$request->role] => true]);

        return back()->with('success', 'Peranan pengguna berjaya dikemaskini.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $request->validate([
            'user_id' => 'required|exists:booking_users,id',
            'role' => 'required|in:kursusadmin,hod,hod2',
        ]);

        $fieldMap = [
            'kursusadmin' => 'is_kursusadmin',
            'hod' => 'is_hod',
            'hod2' => 'is_hod2',
        ];

        $user = BookingUser::findOrFail($request->user_id);
        $user->update([$fieldMap[$request->role] => false]);

        return back()->with('success', 'Peranan pengguna berjaya dibuang.');
    }

    public function search(Request $request): JsonResponse
    {
        $this->authorizeAdmin();

        $q = trim($request->query('q', ''));
        $role = $request->query('role', 'kursusadmin');

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $columnMap = [
            'kursusadmin' => 'is_kursusadmin',
            'hod' => 'is_hod',
            'hod2' => 'is_hod2',
        ];

        $column = $columnMap[$role] ?? 'is_kursusadmin';

        // Filters out only users who already have THIS specific role, allowing them to hold multiple roles
        $users = BookingUser::query()
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', '%' . $q . '%')
                      ->orWhere('email', 'like', '%' . $q . '%');
            })
            ->where(function ($query) use ($column) {
                $query->whereNull($column)
                      ->orWhere($column, false);
            })
            ->orderBy('email')
            ->limit(8)
            ->get(['id', 'name', 'email']);

        return response()->json($users);
    }
}