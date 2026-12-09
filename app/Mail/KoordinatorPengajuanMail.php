<?php

namespace App\Mail;

use App\Models\KpApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KoordinatorPengajuanMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public KpApplication $kp)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Portal e-KP UTM] Pendaftar KP Baru: ' . ($this->kp->mahasiswa?->name ?? 'Mahasiswa'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.koordinator_pengajuan',
        );
    }
}
