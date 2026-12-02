<?php

namespace App\Mail;

use App\Models\KpApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MitraUndanganMail extends Mailable
{
    use Queueable, SerializesModels;

    public KpApplication $kp;

    public function __construct(KpApplication $kp)
    {
        $this->kp = $kp->loadMissing(['mahasiswa', 'dosen', 'koordinator', 'mitra']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Portal e-KP TI UTM] Surat Pengantar KP {$this->kp->surat_pengantar_nomor} & Pendaftaran Akun Mitra",
        );
    }

    public function content(): Content
    {
        $inviteUrl = $this->kp->mitra_invite_token
            ? route('mitra.aktivasi', $this->kp->mitra_invite_token)
            : route('mitra.aktivasi');

        return new Content(
            view: 'emails.mitra_undangan',
            with: [
                'kp' => $this->kp,
                'inviteUrl' => $inviteUrl,
                'qrVerifyUrl' => route('verifikasi.qr', $this->kp->surat_pengantar_qr),
            ],
        );
    }
}
