<?php

namespace App\Http\Controllers;

use App\Mail\BrevoMailer;
use App\Models\BorangAduanKerosakan;
use Illuminate\Http\Request;
use App\Mail\ICTStatusMail;
use App\Mail\ICTSubmissionMail;
use App\Models\Wilayah;
use Illuminate\Support\Facades\Mail;

class BorangAduanKerosakanController extends Controller
{
        public function create()
        {
            $wilayahs = Wilayah::all();

            return view('forms.ict-aduan', compact('wilayahs'));
        }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'                 => 'required|string|max:255',
            'jawatan'              => 'nullable|string|max:255',

            // EXISTING
            'bahagian'             => 'nullable|string|max:255',
            'bahagian_lain'       => 'nullable|string|max:255',

            // WILAYAH (supports both old and new form keys)
            'wilayah_id'           => 'nullable|exists:wilayahs,id',
            'wilayah'              => 'nullable|string|max:255',
            'wilayah_lain'         => 'nullable|string|max:255',

            'telefon'              => 'nullable|string|max:50',
            'emel'                 => 'nullable|string|max:255',
            'kategori_masalah'     => 'required|string',
            'masalah_lain'         => 'nullable|string|max:255',
            'no_siri'              => 'required_if:kategori_masalah,CPU,Monitor|nullable|string|max:255',
            'jenama'               => 'required_if:kategori_masalah,CPU,Monitor|nullable|string|max:255',
            'keterangan_kerosakan' => 'nullable|string',

            'attachments'          => 'nullable|array|max:5',
            'attachments.*'        => 'file|max:5120|mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip',
        ], [
            'no_siri.required_if' => 'No. Siri diperlukan untuk aduan CPU dan Monitor.',
            'jenama.required_if'  => 'Jenama diperlukan untuk aduan CPU dan Monitor.',
        ]);

        // Serial number / brand only apply to CPU and Monitor complaints
        if (!in_array($validated['kategori_masalah'], ['CPU', 'Monitor'], true)) {
            $validated['no_siri'] = null;
            $validated['jenama']  = null;
        }

        $validated['tarikh_aduan'] = now()->toDateString();
        $validated['masa_aduan']   = now()->toTimeString();

        // ✅ CLEAN LOGIC FOR BAHAGIAN
        $validated['bahagian'] = $request->bahagian == 'lain'
            ? $request->bahagian_lain
            : $request->bahagian;

        // Normalize wilayah from either wilayah_id or wilayah input.
        if ($request->filled('wilayah_id')) {
            $selectedWilayah = Wilayah::find($request->wilayah_id);
            $validated['wilayah_id'] = $request->wilayah_id;
            $validated['wilayah'] = $selectedWilayah?->nama_wilayah;
        } else {
            $validated['wilayah'] = $request->wilayah == 'lain'
                ? $request->wilayah_lain
                : $request->wilayah;

            if (!empty($validated['wilayah'])) {
                $validated['wilayah_id'] = Wilayah::where('nama_wilayah', $validated['wilayah'])->value('id');
            }
        }

        $files = [];

        if ($request->hasFile('attachments')) {

            if (count($request->file('attachments')) > 5) {
                return back()
                    ->withErrors(['attachments' => 'Maksimum 5 fail sahaja dibenarkan.'])
                    ->withInput();
            }

            foreach ($request->file('attachments') as $file) {
                $files[] = $file->store('complaints', 'public');
            }
        }

        $validated['attachments'] = json_encode($files);
        $validated['status']= 'Belum Selesai';

        $complaint = BorangAduanKerosakan::create($validated);

        // Tell the staff who watch this category (never blocks the submission)
        \App\Support\IctNotifier::notify($complaint);

        BrevoMailer::send(
            $complaint->emel,
            $complaint->nama,
            'Makluman Aduan Kerosakan ICT',
            view('emails.ict-submission', ['complaint' => $complaint])->render()
        );
        return redirect('/')->with('new_tiket', $complaint->no_tiket);

    }

    public function updateStatus(Request $request, $id)
    {
        $aduan = BorangAduanKerosakan::findOrFail($id);

        $request->validate([
            'status' => 'required|string',
            'remarks' => 'nullable|string'
        ]);

        $oldStatus = $aduan->status;

        $aduan->status = $request->status;
        $aduan->remarks = $request->remarks;
        $aduan->nama_syarikat = $request->nama_syarikat;
        $aduan->no_tel_syarikat = $request->no_tel_syarikat;
        $aduan->tarikh_tindakan = $request->tarikh_tindakan;
        $aduan->tarikh_selesai = $request->tarikh_selesai;
        $aduan->catatan_pembekal = $request->catatan_pembekal;

        $aduan->save();

        // send email ONLY if status changed
        if ($oldStatus !== $request->status || $request->remarks) {
            BrevoMailer::send(
                $aduan->emel,
                $aduan->nama,
                'Makluman Status Aduan Kerosakan ICT',
                view('emails.ict-status', ['aduan' => $aduan])->render()
            );
        }
        

        return back()->with('success', 'Status berjaya dikemaskini');
    }
}