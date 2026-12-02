<?php

namespace App\Http\Controllers;

use App\Models\KpApplication;
use App\Models\Logbook;
use App\Services\KpWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DosenController extends Controller
{
    public function __construct(private readonly KpWorkflowService $workflow)
    {
    }

    public function dashboard(): View
    {
        $user = auth()->user();
        $applications = KpApplication::with(['mahasiswa', 'logbooks'])
            ->where('dosen_id', $user->id)
            ->latest('updated_at')
            ->get();

        $pendingLogbooks = Logbook::whereHas('kpApplication', fn ($q) => $q->where('dosen_id', $user->id))
            ->whereNull('approved_dosen_at')
            ->count();

        return view('dosen.dashboard', compact('user', 'applications', 'pendingLogbooks'));
    }

    public function logbook(): View
    {
        $user = auth()->user();
        $applications = KpApplication::with(['mahasiswa', 'logbooks'])
            ->where('dosen_id', $user->id)
            ->whereNotIn('status', ['ditolak_sks', 'menunggu_surat'])
            ->latest('updated_at')
            ->get();

        return view('dosen.logbook', compact('user', 'applications'));
    }

    public function approveLogbook(Request $request, Logbook $logbook): RedirectResponse
    {
        $kp = $logbook->kpApplication;
        abort_if($kp->dosen_id !== auth()->id(), 403);

        $data = $request->validate(['catatan_dosen' => ['nullable', 'string', 'max:255']]);

        $logbook->update([
            'approved_dosen_at' => now(),
            'catatan_dosen' => $data['catatan_dosen'] ?: 'Disetujui oleh Dosen Pembimbing.',
        ]);

        $this->workflow->logAutomation(
            $kp,
            'e-Logbook',
            'e-Approval Logbook oleh Dosen',
            "Logbook minggu ke-{$logbook->minggu_ke} ({$kp->mahasiswa->name}) disetujui oleh " . auth()->user()->name . '.'
        );

        $updated = $this->workflow->checkAndScheduleSeminar($kp);
        $msg = 'e-Logbook berhasil disetujui.';
        if ($updated->status === 'seminar_terjadwal') {
            $msg .= ' Syarat seminar terpenuhi — sistem otomatis menjadwalkan Seminar KP!';
        }

        return redirect()->route('dosen.logbook')->with('success', $msg);
    }

    public function seminar(): View
    {
        $user = auth()->user();
        $applications = KpApplication::with(['mahasiswa', 'mitra', 'logbooks'])
            ->where('dosen_id', $user->id)
            ->whereIn('status', ['seminar_terjadwal', 'menunggu_revisi', 'menunggu_pengesahan', 'selesai'])
            ->latest('updated_at')
            ->get();

        return view('dosen.seminar', compact('user', 'applications'));
    }

    public function submitSeminar(Request $request, KpApplication $kp): RedirectResponse
    {
        abort_if($kp->dosen_id !== auth()->id(), 403);

        $adaRevisi = $request->input('ada_revisi', '1') === '1';

        $data = $request->validate([
            'materi' => ['required', 'integer', 'min:0', 'max:100'],
            'sistematika' => ['required', 'integer', 'min:0', 'max:100'],
            'presentasi' => ['required', 'integer', 'min:0', 'max:100'],
            'tanya_jawab' => ['required', 'integer', 'min:0', 'max:100'],
            'ada_revisi' => ['nullable', 'in:0,1'],
            'catatan_revisi' => [$adaRevisi ? 'required' : 'nullable', 'string', $adaRevisi ? 'min:5' : 'max:500'],
        ]);

        $updated = $this->workflow->submitSeminarAndSignBeritaAcara(
            $kp,
            auth()->user(),
            [
                'materi' => (int) $data['materi'],
                'sistematika' => (int) $data['sistematika'],
                'presentasi' => (int) $data['presentasi'],
                'tanya_jawab' => (int) $data['tanya_jawab'],
            ],
            $data['catatan_revisi'] ?? null,
            $adaRevisi
        );

        $msg = $updated->status === 'menunggu_pengesahan'
            ? 'Nilai KP-6b tersimpan & Berita Acara KP-5 di-e-Sign (Lulus Tanpa Revisi). Laporan KP siap langsung disahkan di menu Verifikasi & Pengesahan!'
            : 'Nilai ujian KP-6b tersimpan dan Berita Acara KP-5 berhasil ditandatangani digital (e-Sign QR)! Menunggu mahasiswa upload laporan final.';

        return redirect()->route('dosen.seminar')->with('success', $msg);
    }

    public function approveSeminarSchedule(Request $request, KpApplication $kp): RedirectResponse
    {
        abort_if($kp->dosen_id !== auth()->id(), 403);

        $data = $request->validate([
            'seminar_usulan_at' => ['nullable', 'date'],
            'seminar_usulan_ruang' => ['nullable', 'string', 'max:160'],
        ]);

        $updated = $this->workflow->approveSeminarByDosen(
            $kp,
            auth()->user(),
            $data['seminar_usulan_at'] ?? null,
            $data['seminar_usulan_ruang'] ?? null
        );

        $msg = $updated->seminar_acc_mitra
            ? 'Jadwal seminar disetujui Dosen & Mitra. Jadwal resmi telah ditetapkan!'
            : 'Jadwal seminar disetujui Dosen Pembimbing. Menunggu persetujuan Pembimbing Mitra.';

        return redirect()->route('dosen.seminar')->with('success', $msg);
    }

    public function rejectSeminarSchedule(KpApplication $kp): RedirectResponse
    {
        abort_if($kp->dosen_id !== auth()->id(), 403);

        $kp->update([
            'seminar_usulan_at' => null,
            'seminar_usulan_ruang' => null,
            'seminar_acc_dosen' => false,
            'seminar_acc_dosen_at' => null,
        ]);

        return redirect()->route('dosen.seminar')
            ->with('success', 'Usulan jadwal seminar ditolak. Mahasiswa diminta mengajukan ulang jadwal.');
    }

    public function pengesahan(): View
    {
        $user = auth()->user();
        $applications = KpApplication::with(['mahasiswa', 'mitra', 'logbooks'])
            ->where('dosen_id', $user->id)
            ->whereNotIn('status', ['ditolak_sks', 'menunggu_surat'])
            ->latest('updated_at')
            ->get();

        return view('dosen.pengesahan', compact('user', 'applications'));
    }

    public function rejectRevisi(Request $request, KpApplication $kp): RedirectResponse
    {
        abort_if($kp->dosen_id !== auth()->id(), 403);
        if ($kp->status !== 'menunggu_pengesahan') {
            return back()->with('error', 'Pengembalian revisi hanya dapat dilakukan saat menunggu verifikasi pengesahan.');
        }

        $data = $request->validate([
            'catatan_revisi' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'catatan_revisi.required' => 'Tuliskan catatan perbaikan yang harus dilengkapi mahasiswa.',
            'catatan_revisi.min' => 'Catatan perbaikan minimal 5 karakter.',
        ]);

        $this->workflow->rejectRevisiLaporan($kp, auth()->user(), $data['catatan_revisi']);

        return redirect()->route('dosen.pengesahan')
            ->with('success', "Naskah laporan {$kp->mahasiswa->name} dikembalikan untuk revisi ulang.");
    }

    public function approvePengesahan(KpApplication $kp): RedirectResponse
    {
        abort_if($kp->dosen_id !== auth()->id(), 403);
        if ($kp->status !== 'menunggu_pengesahan') {
            return back()->with('error', 'Mahasiswa belum mengunggah naskah laporan revisi final.');
        }

        $completed = $this->workflow->signPengesahanAndComplete($kp, auth()->user());

        return redirect()->route('dosen.pengesahan')
            ->with('success', "Lembar Pengesahan di-e-Sign! Sistem otomatis membundel e-Dossier ({$completed->edossier_kode}), mendorong nilai {$completed->nilai_akhir_angka} ({$completed->nilai_akhir_huruf}) ke SIAKAD, dan menerbitkan e-Kuitansi KP-7.");
    }
}
