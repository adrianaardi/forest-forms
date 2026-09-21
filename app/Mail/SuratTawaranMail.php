<?php

namespace App\Mail;

use App\Models\BookingKursusApplication;
use App\Models\BookingUser;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SuratTawaranMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public BookingKursusApplication $application,
        public BookingUser $signer,
    ) {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Surat Tawaran - ' . $this->application->kursus->tajuk,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'kursus.mail.surat-tawaran-body',
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('kursus.pdf.surat-tawaran', [
            'application' => $this->application,
            'kursus' => $this->application->kursus,
            'pemohon' => $this->application->user,
            'signer' => $this->signer,
        ])->setPaper('a4');

        return [
            Attachment::fromData(
                fn () => $pdf->output(),
                'Surat-Tawaran-' . $this->application->id . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}