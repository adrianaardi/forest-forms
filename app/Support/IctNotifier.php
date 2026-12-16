<?php

namespace App\Support;

use App\Mail\BrevoMailer;
use App\Models\BorangAduanKerosakan;
use App\Models\IctNotificationRecipient;
use Illuminate\Support\Facades\Log;

/**
 * Emails the staff who watch a complaint's category. Never throws: a failed
 * notification must not stop the complaint from being saved.
 */
class IctNotifier
{
    /** Notify every active recipient watching this complaint's category. Returns how many emails went out. */
    public static function notify(BorangAduanKerosakan $complaint): int
    {
        try {
            $recipients = IctNotificationRecipient::forCategory($complaint->kategori_masalah)->get();
        } catch (\Throwable $e) {
            Log::error('ICT notification lookup failed: ' . $e->getMessage());
            return 0;
        }

        $sent = 0;
        foreach ($recipients as $recipient) {
            if (self::sendTo($recipient, $complaint)) {
                $sent++;
            }
        }

        return $sent;
    }

    /** Send one notification email. $isTest marks it as a test message with sample data. */
    public static function sendTo(IctNotificationRecipient $recipient, BorangAduanKerosakan $complaint, bool $isTest = false): bool
    {
        try {
            $label = IctNotificationRecipient::KATEGORI[$complaint->kategori_masalah] ?? $complaint->kategori_masalah;
            $ticket = $isTest ? 'JHS/ICT/A/' . date('Y') . '(CONTOH)' : $complaint->no_tiket;

            $html = view('emails.ict-notifikasi', [
                'complaint'     => $complaint,
                'recipient'     => $recipient,
                'kategoriLabel' => $label,
                'noTiket'       => $ticket,
                'isTest'        => $isTest,
            ])->render();

            return BrevoMailer::send(
                $recipient->emel,
                $recipient->nama,
                ($isTest ? '[UJIAN] ' : '') . '[Aduan ICT Baharu] ' . $label . ' — ' . $ticket,
                $html
            );
        } catch (\Throwable $e) {
            Log::error('ICT notification to ' . $recipient->emel . ' failed: ' . $e->getMessage());
            return false;
        }
    }

    /** A made-up complaint used by the "Hantar ujian" button. Never saved. */
    public static function sampleComplaint(string $kategori): BorangAduanKerosakan
    {
        $c = new BorangAduanKerosakan([
            'nama'                 => 'Ahmad Faizal',
            'jawatan'              => 'Pegawai Hutan',
            'bahagian'             => 'Bahagian Perhutanan',
            'wilayah'              => 'IFRC Semenggok',
            'telefon'              => '019-8234567',
            'emel'                 => 'ahmad.faizal@sarawak.gov.my',
            'kategori_masalah'     => $kategori,
            'masalah_lain'         => $kategori === 'lain' ? 'Contoh masalah lain' : null,
            'no_siri'              => in_array($kategori, ['CPU', 'Monitor'], true) ? 'SN-0000000' : null,
            'jenama'               => in_array($kategori, ['CPU', 'Monitor'], true) ? 'Contoh' : null,
            'keterangan_kerosakan' => 'Ini ialah emel ujian. Tiada aduan sebenar dihantar dan tiada data disimpan.',
            'status'               => 'Belum Selesai',
        ]);
        $c->created_at = now();

        return $c;
    }
}
