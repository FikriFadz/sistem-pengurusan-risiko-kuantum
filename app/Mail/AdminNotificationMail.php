<?php

namespace App\Mail;

use App\Models\DaftarRisiko;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public DaftarRisiko $daftarRisiko;

    /**
     * Create a new message instance.
     */
    public function __construct(DaftarRisiko $daftarRisiko)
    {
        $this->daftarRisiko = $daftarRisiko;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Notifikasi: Risk Berkategori Tinggi Telah Didaftar',
            from: config('mail.from.address', 'noreply@sistem-risiko.local'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail/admin-notification',
            with: [
                'riskName' => $this->daftarRisiko->risiko?->nama ?? 'Risk Tidak Diketahui',
                'agensiName' => $this->daftarRisiko->agensi?->nama_agensi ?? 'Agensi Tidak Diketahui',
                'riskLevel' => $this->daftarRisiko->tahap_risiko,
                'riskScore' => $this->daftarRisiko->skor_risiko,
                'impak' => $this->daftarRisiko->impak,
                'kebarangkalian' => $this->daftarRisiko->kebarangkalian,
                'assetName' => $this->daftarRisiko->aset?->nama ?? 'Asset Tidak Diketahui',
                'pemilikRisiko' => $this->daftarRisiko->pemilik_risiko,
                'daftarRisikoId' => $this->daftarRisiko->id,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
