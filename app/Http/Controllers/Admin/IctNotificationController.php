<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IctNotificationRecipient;
use App\Support\IctNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Who gets an email when an ICT complaint in a given kategori masalah is submitted. Main admin only. */
class IctNotificationController extends Controller
{
    private function mainAdminOnly(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->email === AccountController::MAIN_ADMIN_EMAIL,
            403,
            'Hanya admin utama dibenarkan mengurus notifikasi.'
        );
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'nama'       => 'required|string|max:255',
            'emel'       => ['required', 'email', 'max:255', Rule::unique('ict_notification_recipients', 'emel')->ignore($ignoreId)],
            'kategori'   => 'required|array|min:1',
            'kategori.*' => ['string', Rule::in(array_keys(IctNotificationRecipient::KATEGORI))],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required'     => 'Nama penerima diperlukan.',
            'emel.required'     => 'Emel penerima diperlukan.',
            'emel.email'        => 'Format emel tidak sah.',
            'emel.unique'       => 'Emel ini sudah didaftarkan. Sila edit penerima sedia ada untuk menambah kategori.',
            'kategori.required' => 'Pilih sekurang-kurangnya satu kategori masalah.',
            'kategori.min'      => 'Pilih sekurang-kurangnya satu kategori masalah.',
            'kategori.*.in'     => 'Kategori yang dipilih tidak sah.',
        ];
    }

    /** Emails are stored lower-case and trimmed so duplicates cannot slip in. */
    private function clean(Request $request): void
    {
        $request->merge(['emel' => mb_strtolower(trim((string) $request->input('emel')))]);
    }

    public function store(Request $request)
    {
        $this->mainAdminOnly();
        $this->clean($request);
        $data = $request->validate($this->rules(), $this->messages());

        IctNotificationRecipient::create([
            'nama'      => trim($data['nama']),
            'emel'      => $data['emel'],
            'kategori'  => array_values(array_unique($data['kategori'])),
            'is_active' => true,
        ]);

        return back()->with('success', 'Penerima notifikasi berjaya ditambah.');
    }

    public function update(Request $request, $id)
    {
        $this->mainAdminOnly();
        $recipient = IctNotificationRecipient::findOrFail($id);

        $this->clean($request);
        $data = $request->validate($this->rules($recipient->id), $this->messages());

        $recipient->update([
            'nama'     => trim($data['nama']),
            'emel'     => $data['emel'],
            'kategori' => array_values(array_unique($data['kategori'])),
        ]);

        return back()->with('success', 'Penerima notifikasi berjaya dikemaskini.');
    }

    public function toggle($id)
    {
        $this->mainAdminOnly();
        $recipient = IctNotificationRecipient::findOrFail($id);
        $recipient->update(['is_active' => !$recipient->is_active]);

        return back()->with('success', $recipient->is_active
            ? 'Notifikasi untuk ' . $recipient->emel . ' diaktifkan.'
            : 'Notifikasi untuk ' . $recipient->emel . ' dihentikan buat sementara.');
    }

    public function destroy($id)
    {
        $this->mainAdminOnly();
        IctNotificationRecipient::findOrFail($id)->delete();

        return back()->with('success', 'Penerima notifikasi berjaya dipadam.');
    }

    /** Sends one sample email so the admin can confirm it reaches the inbox (important for government mail gateways). */
    public function test($id)
    {
        $this->mainAdminOnly();
        $recipient = IctNotificationRecipient::findOrFail($id);

        $kategori  = (array) $recipient->kategori;
        $complaint = IctNotifier::sampleComplaint($kategori[0] ?? 'lain');

        if (IctNotifier::sendTo($recipient, $complaint, true)) {
            return back()->with('success', 'Emel ujian telah dihantar ke ' . $recipient->emel . '. Semak peti masuk (dan folder spam/quarantine).');
        }

        return back()->withErrors(['notif' => 'Emel ujian gagal dihantar ke ' . $recipient->emel . '. Semak BREVO_API_KEY dan alamat penghantar, atau lihat storage/logs/laravel.log.']);
    }
}
