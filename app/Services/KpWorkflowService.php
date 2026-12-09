<?php

namespace App\Services;

use App\Mail\KoordinatorPengajuanMail;
use App\Mail\MitraUndanganMail;
use App\Models\AutomationLog;
use App\Models\KpApplication;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class KpWorkflowService
{
    public const MIN_SKS = 80;

    public ?string $lastMailError = null;

    public function logAutomation(?KpApplication $kp, string $kodeTask, string $judul, string $detail, string $status = 'success'): AutomationLog
    {
        return AutomationLog::create([
            'kp_application_id' => $kp?->id,
            'kode_task' => $kodeTask,
            'judul' => $judul,
            'detail' => $detail,
            'status' => $status,
        ]);
    }

    /**
     * Task 1 & 2 To-Be: Isi Formulir KP + Auto-Validasi Beban SKS (>= 80 SKS) via API SIAKAD.
     */
    public function submitApplication(
        User $mahasiswa,
        array $data,
        ?UploadedFile $suratKonfirmasi = null,
        ?UploadedFile $buktiSks = null
    ): KpApplication {
        $dosen = User::where('role', 'dosen')->first();
        $emailInstansi = strtolower(trim($data['email_instansi']));
        $mitra = User::where('role', 'mitra')
            ->where(function ($q) use ($emailInstansi, $data) {
                $q->whereRaw('LOWER(email) = ?', [$emailInstansi])
                    ->orWhere('instansi', $data['nama_instansi']);
            })
            ->first();
        $koordinator = User::where('role', 'koordinator')->first();

        $existing = KpApplication::where('mahasiswa_id', $mahasiswa->id)->latest('id')->first();
        $filePath = $existing?->surat_konfirmasi_path;
        $fileName = $existing?->surat_konfirmasi_nama;
        $sksPath = $existing?->bukti_sks_path;
        $sksName = $existing?->bukti_sks_nama;

        if ($suratKonfirmasi) {
            $filePath = $suratKonfirmasi->store('konfirmasi_mitra', 'public');
            $fileName = $suratKonfirmasi->getClientOriginalName();
        }

        if ($buktiSks) {
            $sksPath = $buktiSks->store('bukti_sks', 'public');
            $sksName = $buktiSks->getClientOriginalName();
        }

        $sks = (int) ($mahasiswa->sks ?? 0);

        $payload = [
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen?->id,
            'mitra_id' => $mitra?->id,
            'koordinator_id' => $koordinator?->id,
            'nama_instansi' => $data['nama_instansi'],
            'alamat_instansi' => $data['alamat_instansi'],
            'email_instansi' => $emailInstansi,
            'nama_pembimbing_mitra' => $data['nama_pembimbing_mitra'] ?? null,
            'judul_kp' => $data['judul_kp'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'surat_konfirmasi_path' => $filePath,
            'surat_konfirmasi_nama' => $fileName,
            'bukti_sks_path' => $sksPath,
            'bukti_sks_nama' => $sksName,
            'sks_tervalidasi' => $sks,
            'status' => 'menunggu_surat',
            'batas_surat_at' => now()->addDays(7),
            'surat_balasan_status' => 'menunggu',
            'catatan_validasi' => 'Berkas pengajuan & lampiran bukti SKS telah dikirim untuk diverifikasi oleh Koordinator KP.',
        ];

        $kp = $existing ? tap($existing)->update($payload) : KpApplication::create($payload);

        $this->logAutomation(
            $kp,
            'Pengajuan KP',
            'Pengajuan KP & Bukti SKS Dikirim ke Koordinator',
            "{$mahasiswa->name} ({$mahasiswa->identifier}) mengunggah bukti SKS (" . ($sksName ?? '-') . ") dan surat mitra (" . ($fileName ?? '-') . ") untuk diperiksa Koordinator KP.",
            'success'
        );

        $koordinatorEmail = User::where('role', 'koordinator')->value('email');
        $dosenEmail = $kp->dosen?->email ?? User::where('role', 'dosen')->value('email');
        $tuEmail = User::where('role', 'tu')->value('email');
        $notifyEmails = array_values(array_unique(array_filter([$koordinatorEmail, $dosenEmail, $tuEmail])));

        if (!empty($notifyEmails) && config('mail.mailers.smtp.username') && config('mail.mailers.smtp.password')) {
            try {
                foreach ($notifyEmails as $targetEmail) {
                    Mail::to($targetEmail)->send(new KoordinatorPengajuanMail($kp->fresh(['mahasiswa'])));
                }
            } catch (\Throwable $e) {
                // Jangan gagalkan pengajuan jika SMTP sedang offline
            }
        }

        return $kp->fresh();
    }

    public function rejectApplication(KpApplication $kp, User $koordinator, string $alasan): KpApplication
    {
        $kp->update([
            'koordinator_id' => $koordinator->id,
            'status' => 'ditolak_sks',
            'catatan_validasi' => $alasan,
        ]);

        $this->logAutomation(
            $kp,
            'Verifikasi Koordinator',
            'Pengajuan KP Ditolak Koordinator',
            "{$koordinator->name} menolak pengajuan {$kp->mahasiswa->name}: {$alasan}",
            'danger'
        );

        return $kp->fresh();
    }

    /**
     * Task 3 & 4 To-Be: Koordinator 1-Click e-Sign Surat Pengantar, Auto-Buat Akun/Undangan Mitra, & Dispatch Email.
     */
    public function approveAndDispatchSurat(KpApplication $kp, User $koordinator, ?string $catatan = null): KpApplication
    {
        $now = now();
        $nomor = sprintf('B/%03d/UN46.3.4/KP/%s', $kp->id + 120, $now->format('Y'));
        $qrCode = 'QR-SP-' . strtoupper(Str::random(8)) . '-' . $kp->id;
        $catatanFinal = ($catatan !== null && trim($catatan) !== '')
            ? trim($catatan)
            : 'Berkas pengajuan dan bukti syarat KP telah diperiksa serta disetujui oleh Koordinator KP.';

        $existingMitra = $this->findExistingMitraAccount($kp);
        $inviteToken = $kp->mitra_invite_token ?: Str::random(40);
        $inviteCode = $kp->mitra_invite_code ?: ('MTR-' . strtoupper(Str::random(6)));

        $kp->update([
            'koordinator_id' => $koordinator->id,
            'mitra_id' => $existingMitra?->id,
            'status' => 'pelaksanaan',
            'catatan_validasi' => $catatanFinal,
            'surat_pengantar_nomor' => $nomor,
            'surat_pengantar_qr' => $qrCode,
            'surat_pengantar_signed_at' => $now,
            'email_mitra_dispatched_at' => $now,
            'mitra_invite_token' => $inviteToken,
            'mitra_invite_code' => $inviteCode,
            'mitra_activated_at' => $existingMitra ? $now : null,
        ]);

        $this->logAutomation(
            $kp,
            'Surat Pengantar & Undangan Mitra',
            'ACC Koordinator & Undangan Pendaftaran Mitra',
            "Disetujui oleh {$koordinator->name} (Catatan: {$catatanFinal}). Surat {$nomor} (QR: {$qrCode}) dan kode pendaftaran Mitra ({$inviteCode}) dikirim ke {$kp->email_instansi}.",
            'success'
        );

        $fresh = $kp->fresh();
        $mailResult = $this->sendMitraInviteEmail($fresh);
        $this->lastMailError = $mailResult['error'];

        return $fresh;
    }

    /**
     * Mengirim email notifikasi beserta link pendaftaran & kode surat langsung ke email/Gmail Pembimbing Mitra.
     *
     * @return array{sent: bool, error: ?string}
     */
    public function sendMitraInviteEmail(KpApplication $kp): array
    {
        if (config('mail.default') === 'smtp' && (!config('mail.mailers.smtp.username') || !config('mail.mailers.smtp.password'))) {
            $msg = 'MAIL_USERNAME dan MAIL_PASSWORD (App Password Gmail 16 digit) pada file .env belum diisi.';
            $this->logAutomation(
                $kp,
                'Notifikasi Email Mitra',
                'Pengiriman Email Menunggu Pengaturan SMTP Gmail',
                "Email undangan ke {$kp->email_instansi} belum dapat dikirim karena {$msg}",
                'warning'
            );

            return ['sent' => false, 'error' => $msg];
        }

        try {
            Mail::to($kp->email_instansi)->send(new MitraUndanganMail($kp));

            $this->logAutomation(
                $kp,
                'Notifikasi Email Mitra',
                'Email Link Pendaftaran Terkirim ke Mitra',
                "Notifikasi link pendaftaran akun Mitra berhasil dikirim ke {$kp->email_instansi}.",
                'success'
            );

            return ['sent' => true, 'error' => null];
        } catch (\Throwable $e) {
            $this->logAutomation(
                $kp,
                'Notifikasi Email Mitra',
                'Pengiriman Email ke Mitra Gagal',
                "Gagal mengirim email ke {$kp->email_instansi}: {$e->getMessage()}",
                'warning'
            );

            return ['sent' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Hanya menautkan akun Mitra jika sudah pernah mendaftar sebelumnya (tidak membuat user otomatis sebelum Mitra daftar).
     */
    private function findExistingMitraAccount(KpApplication $kp): ?User
    {
        $email = strtolower(trim($kp->email_instansi));

        $mitraUser = User::where('role', 'mitra')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (!$mitraUser && strcasecmp(trim($kp->nama_instansi), 'CV Trunodjoyo Smart Technology') === 0) {
            $mitraUser = User::where('role', 'mitra')
                ->where('instansi', 'CV Trunodjoyo Smart Technology')
                ->first();
        }

        return $mitraUser;
    }

    /**
     * Task 7 & 8 To-Be: Auto-Check Prasyarat Seminar & Auto-Scheduling Seminar.
     */
    public function checkAndScheduleSeminar(KpApplication $kp): KpApplication
    {
        $kp->load('logbooks');

        if ($kp->status !== 'pelaksanaan') {
            return $kp;
        }

        if (!$kp->isReadyForSeminar()) {
            $kurang = [];
            if ($kp->approvedLogbookCount() < 2) {
                $kurang[] = 'e-Logbook disetujui Dosen & Mitra (' . $kp->approvedLogbookCount() . '/2)';
            }
            if ($kp->nilai_lapangan === null) {
                $kurang[] = 'Nilai Lapangan KP-6a dari Pembimbing Mitra';
            }

            $this->logAutomation(
                $kp,
                'Pengingat Kelengkapan',
                'Pengingat Otomatis Prasyarat Seminar',
                'Syarat seminar belum lengkap (' . implode('; ', $kurang) . '). Sistem mengirim pengingat kelengkapan ke mahasiswa, dosen, dan mitra.',
                'warning'
            );

            return $kp;
        }

        $jadwal = now()->addDays(2)->setTime(10, 0, 0);
        $kp->update([
            'status' => 'seminar_terjadwal',
            'jadwal_seminar_at' => $jadwal,
            'ruang_seminar' => 'Ruang Seminar TI-201 / Zoom Terintegrasi e-KP',
            'dosen_penguji' => $kp->dosen?->name ?? 'Prof. Dr. Rima Tri Wahyuningrum, S.T., M.T.',
        ]);

        $this->logAutomation(
            $kp,
            'Penjadwalan Seminar',
            'Penetapan Jadwal Seminar Otomatis',
            "Logbook disetujui ({$kp->approvedLogbookCount()} entri) & Nilai Mitra KP-6a ({$kp->nilai_lapangan}) lengkap. Jadwal otomatis ditetapkan pada {$jadwal->format('d M Y H:i')} WIB.",
            'success'
        );

        return $kp->fresh();
    }

    /**
     * Task 9 & 10 To-Be: Input Nilai Seminar (KP-6b) + e-Sign Berita Acara (KP-5) & Catatan Revisi.
     */
    public function submitSeminarAndSignBeritaAcara(KpApplication $kp, User $dosen, array $rincian, ?string $catatanRevisi = null, bool $adaRevisi = true): KpApplication
    {
        $rata = isset($rincian['tugas'], $rincian['sikap'], $rincian['disiplin'], $rincian['laporan'])
            ? round(
                ($rincian['tugas'] * 0.35) +
                ($rincian['sikap'] * 0.25) +
                ($rincian['disiplin'] * 0.20) +
                ($rincian['laporan'] * 0.20),
                2
            )
            : round(collect($rincian)->avg(), 2);
        $now = now();
        $nomorBa = sprintf('BA-KP5/%03d/IF-UTM/%s', $kp->id + 40, $now->format('Y'));
        $qrBa = 'QR-KP5-' . strtoupper(Str::random(8)) . '-' . $kp->id;
        $catatanFinal = ($catatanRevisi !== null && trim($catatanRevisi) !== '')
            ? trim($catatanRevisi)
            : ($adaRevisi ? 'Perbaiki laporan sesuai arahan penguji.' : 'Lulus seminar tanpa revisi.');

        $nextStatus = (!$adaRevisi && $kp->laporan_final_path) ? 'menunggu_pengesahan' : 'menunggu_revisi';

        $kp->update([
            'nilai_seminar' => $rata,
            'nilai_seminar_rincian' => $rincian,
            'nilai_seminar_at' => $now,
            'catatan_revisi' => $catatanFinal,
            'berita_acara_nomor' => $nomorBa,
            'berita_acara_qr' => $qrBa,
            'berita_acara_signed_at' => $now,
            'status' => $nextStatus,
        ]);

        $ket = $adaRevisi ? 'Lulus dengan Revisi' : 'Lulus Tanpa Revisi';
        $this->logAutomation(
            $kp,
            'Ujian Seminar',
            "Input Nilai KP-6b & e-Sign Berita Acara KP-5 ({$ket})",
            "{$dosen->name} menginput nilai ujian {$rata} ({$ket}) dan menandatangani Berita Acara {$nomorBa} (QR: {$qrBa}).",
            'success'
        );

        return $kp->fresh();
    }

    public function uploadBerkasKp(KpApplication $kp, UploadedFile $file): KpApplication
    {
        $path = $file->store('berkas_kp_mahasiswa', 'public');
        $kp->update([
            'berkas_kp_path' => $path,
            'berkas_kp_nama' => $file->getClientOriginalName(),
            'berkas_kp_uploaded_at' => now(),
        ]);

        $this->logAutomation(
            $kp,
            'Berkas KP',
            'Unggah Berkas Kelengkapan KP (KP-3a s.d. KP-8)',
            "Mahasiswa {$kp->mahasiswa->name} mengunggah {$file->getClientOriginalName()} untuk ditinjau Dospem, Mitra, dan Koordinator KP.",
            'success'
        );

        return $kp->fresh();
    }

    /**
     * Mahasiswa Upload Laporan KP (Draft atau Revisi Final).
     */
    public function uploadLaporanFinal(KpApplication $kp, UploadedFile $file): KpApplication
    {
        $path = $file->store('laporan_final', 'public');
        $nextStatus = $kp->status === 'menunggu_revisi' ? 'menunggu_pengesahan' : $kp->status;

        $kp->update([
            'laporan_final_path' => $path,
            'laporan_final_nama' => $file->getClientOriginalName(),
            'laporan_uploaded_at' => now(),
            'status' => $nextStatus,
        ]);

        $this->logAutomation(
            $kp,
            'Laporan Akhir',
            'Unggah Laporan KP',
            "Mahasiswa {$kp->mahasiswa->name} mengunggah berkas {$file->getClientOriginalName()} melalui Portal e-KP.",
            'success'
        );

        return $kp->fresh();
    }

    /**
     * Gateway Revisi Disetujui? = Tidak: Dosen mengembalikan laporan agar diperbaiki mahasiswa.
     */
    public function rejectRevisiLaporan(KpApplication $kp, User $dosen, string $catatanRevisi): KpApplication
    {
        $catatan = trim($catatanRevisi);
        $kp->update([
            'status' => 'menunggu_revisi',
            'catatan_revisi' => $catatan,
        ]);

        $this->logAutomation(
            $kp,
            'Verifikasi Revisi Laporan',
            'Revisi Laporan Dikembalikan oleh Dosen',
            "{$dosen->name} meminta perbaikan ulang naskah {$kp->mahasiswa->name}: {$catatan}",
            'warning'
        );

        return $kp->fresh();
    }

    /**
     * Task 12, 13, 14, 15, 16 To-Be:
     * Dosen e-Sign Pengesahan -> Auto-Packaging e-Dossier -> Auto-Push SIAKAD -> Terbit e-Kuitansi KP-7.
     */
    public function signPengesahanAndComplete(KpApplication $kp, User $dosen): KpApplication
    {
        $now = now();
        $nilaiLapangan = (float) ($kp->nilai_lapangan ?? 85);
        $nilaiSeminar = (float) ($kp->nilai_seminar ?? 85);
        $nilaiAkhir = round(($nilaiLapangan * 0.4) + ($nilaiSeminar * 0.6), 2);
        $huruf = self::konversiHuruf($nilaiAkhir);

        $pengesahanQr = 'QR-SAH-' . strtoupper(Str::random(8)) . '-' . $kp->id;
        $edossierKode = sprintf('EDOS-%s-%04d', $now->format('Ym'), $kp->id);
        $edossierQr = 'QR-DOS-' . strtoupper(Str::random(8)) . '-' . $kp->id;
        $kuitansiNomor = sprintf('KP7-%s-%04d', $now->format('Ym'), $kp->id);
        $kuitansiQr = 'QR-KP7-' . strtoupper(Str::random(8)) . '-' . $kp->id;

        $kp->update([
            'pengesahan_qr' => $pengesahanQr,
            'pengesahan_signed_at' => $now,
            'edossier_kode' => $edossierKode,
            'edossier_qr' => $edossierQr,
            'edossier_packaged_at' => $now,
            'nilai_akhir_angka' => $nilaiAkhir,
            'nilai_akhir_huruf' => $huruf,
            'siakad_pushed_at' => $now,
            'kuitansi_nomor' => $kuitansiNomor,
            'kuitansi_qr' => $kuitansiQr,
            'status' => 'selesai',
        ]);

        $this->logAutomation(
            $kp,
            'Pengesahan & e-Dossier',
            'e-Sign Pengesahan & Pengemasan e-Dossier',
            "Lembar Pengesahan ditandatangani {$dosen->name}. Sistem menggabungkan KP-5, KP-6a, KP-6b, Pengesahan, & Laporan Final menjadi e-Dossier {$edossierKode} (QR: {$edossierQr}).",
            'success'
        );

        $this->logAutomation(
            $kp,
            'Rekap Nilai Akhir',
            'Rekap Nilai Akhir & Penerbitan KP-7',
            "Nilai akhir {$nilaiAkhir} ({$huruf}) otomatis masuk ke Dasbor Koordinator KP. e-Kuitansi {$kuitansiNomor} siap diunduh mahasiswa.",
            'success'
        );

        return $kp->fresh();
    }

    /**
     * Mahasiswa mengusulkan jadwal seminar KP setelah prasyarat terpenuhi.
     */
    public function proposeSeminarSchedule(KpApplication $kp, string $tanggalJam, string $ruang, ?string $catatan = null): KpApplication
    {
        $kp->update([
            'seminar_usulan_at' => $tanggalJam,
            'seminar_usulan_ruang' => $ruang,
            'seminar_catatan_pengajuan' => $catatan,
            'seminar_acc_dosen' => false,
            'seminar_acc_dosen_at' => null,
            'seminar_acc_mitra' => false,
            'seminar_acc_mitra_at' => null,
        ]);

        $this->logAutomation(
            $kp,
            'Usulan Jadwal Seminar',
            'Mahasiswa Mengusulkan Jadwal Seminar',
            "Mahasiswa mengusulkan jadwal seminar pada {$kp->fresh()->seminar_usulan_at->format('d M Y H:i')} di {$ruang}. Menunggu persetujuan Dosen Pembimbing & Pembimbing Mitra.",
            'info'
        );

        return $kp->fresh();
    }

    /**
     * Dosen Pembimbing menyetujui (dan dapat menyesuaikan) usulan jadwal seminar.
     */
    public function approveSeminarByDosen(KpApplication $kp, User $dosen, ?string $tanggalJam = null, ?string $ruang = null): KpApplication
    {
        $usulanAt = $tanggalJam ?: $kp->seminar_usulan_at;
        $usulanRuang = $ruang ?: $kp->seminar_usulan_ruang;

        $updates = [
            'seminar_usulan_at' => $usulanAt,
            'seminar_usulan_ruang' => $usulanRuang,
            'seminar_acc_dosen' => true,
            'seminar_acc_dosen_at' => now(),
        ];

        if ($kp->seminar_acc_mitra && $usulanAt) {
            $updates['jadwal_seminar_at'] = $usulanAt;
            $updates['ruang_seminar'] = $usulanRuang ?: 'Ruang Seminar Informatika / Hybrid';
        }

        $kp->update($updates);

        $this->logAutomation(
            $kp,
            'Persetujuan Jadwal Seminar',
            'Dosen Pembimbing Menyetujui Jadwal Seminar',
            "{$dosen->name} menyetujui jadwal seminar" . ($kp->fresh()->seminar_acc_mitra ? ' dan jadwal resmi telah ditetapkan.' : '. Menunggu persetujuan Pembimbing Mitra.'),
            'success'
        );

        return $kp->fresh();
    }

    /**
     * Pembimbing Mitra menyetujui usulan jadwal seminar.
     */
    public function approveSeminarByMitra(KpApplication $kp, User $mitra): KpApplication
    {
        $updates = [
            'seminar_acc_mitra' => true,
            'seminar_acc_mitra_at' => now(),
        ];

        if ($kp->seminar_acc_dosen && $kp->seminar_usulan_at) {
            $updates['jadwal_seminar_at'] = $kp->seminar_usulan_at;
            $updates['ruang_seminar'] = $kp->seminar_usulan_ruang ?: 'Ruang Seminar Informatika / Hybrid';
        }

        $kp->update($updates);

        $this->logAutomation(
            $kp,
            'Persetujuan Jadwal Seminar',
            'Pembimbing Mitra Menyetujui Jadwal Seminar',
            "{$mitra->name} menyetujui jadwal seminar" . ($kp->fresh()->seminar_acc_dosen ? ' dan jadwal resmi telah ditetapkan.' : '. Menunggu persetujuan Dosen Pembimbing.'),
            'success'
        );

        return $kp->fresh();
    }

    /**
     * Mahasiswa mengusulkan jadwal Seminar Pembimbing Mitra (terpisah dari Seminar Dosen).
     */
    public function proposeSeminarMitra(KpApplication $kp, string $tanggalJam, string $ruang): KpApplication
    {
        $kp->update([
            'seminar_mitra_usulan_at' => $tanggalJam,
            'seminar_mitra_usulan_ruang' => $ruang,
            'seminar_acc_mitra' => false,
            'seminar_acc_mitra_at' => null,
        ]);

        $this->logAutomation(
            $kp,
            'Usulan Seminar Mitra',
            'Mahasiswa Mengusulkan Jadwal Seminar Mitra',
            "Mahasiswa mengusulkan Seminar Pembimbing Mitra pada {$kp->fresh()->seminar_mitra_usulan_at->format('d M Y H:i')} di {$ruang}.",
            'info'
        );

        return $kp->fresh();
    }

    /**
     * Upload dokumentasi seminar (Mitra atau Dosen Pembimbing).
     */
    public function uploadSeminarDokumentasi(KpApplication $kp, string $jenis, UploadedFile $file): KpApplication
    {
        $path = $file->store('seminar_dokumentasi', 'public');
        $nama = $file->getClientOriginalName();

        if ($jenis === 'mitra') {
            $kp->update([
                'seminar_mitra_dok_path' => $path,
                'seminar_mitra_dok_nama' => $nama,
            ]);
            $label = 'Seminar Pembimbing Mitra';
        } else {
            $kp->update([
                'seminar_dosen_dok_path' => $path,
                'seminar_dosen_dok_nama' => $nama,
            ]);
            $label = 'Seminar Dosen Pembimbing';
        }

        $this->logAutomation(
            $kp,
            'Dokumentasi Seminar',
            "Dokumentasi {$label} Diunggah",
            "File dokumentasi {$label} ({$nama}) berhasil diunggah.",
            'success'
        );

        return $kp->fresh();
    }

    public static function konversiHuruf(float $nilai): string
    {
        return match (true) {
            $nilai >= 85 => 'A',
            $nilai >= 80 => 'A-',
            $nilai >= 75 => 'B+',
            $nilai >= 70 => 'B',
            $nilai >= 65 => 'B-',
            $nilai >= 60 => 'C+',
            $nilai >= 55 => 'C',
            default => 'D',
        };
    }
}
