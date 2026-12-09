<?php

namespace App\Http\Controllers;

use App\Models\KpApplication;
use App\Models\Logbook;
use App\Services\KpWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MitraController extends Controller
{
    public function __construct(private readonly KpWorkflowService $workflow)
    {
    }

    public function dashboard(): View
    {
        $user = auth()->user();
        $applications = KpApplication::with(['mahasiswa', 'dosen', 'logbooks'])
            ->where('mitra_id', $user->id)
            ->whereNotIn('status', ['ditolak_sks', 'menunggu_surat'])
            ->latest('updated_at')
            ->get();

        return view('mitra.dashboard', compact('user', 'applications'));
    }

    public function logbook(): View
    {
        $user = auth()->user();
        $applications = KpApplication::with(['mahasiswa', 'logbooks'])
            ->where('mitra_id', $user->id)
            ->whereNotIn('status', ['ditolak_sks', 'menunggu_surat'])
            ->latest('updated_at')
            ->get();

        return view('mitra.logbook', compact('user', 'applications'));
    }

    public function approveLogbook(Request $request, Logbook $logbook): RedirectResponse
    {
        $kp = $logbook->kpApplication;
        abort_if($kp->mitra_id !== auth()->id(), 403);

        $data = $request->validate(['catatan_mitra' => ['nullable', 'string', 'max:255']]);

        $logbook->update([
            'approved_mitra_at' => now(),
            'catatan_mitra' => $data['catatan_mitra'] ?: 'Disetujui oleh Pembimbing Lapangan.',
        ]);

        $this->workflow->logAutomation(
            $kp,
            'e-Logbook',
            'e-Approval Logbook oleh Mitra',
            "Logbook minggu ke-{$logbook->minggu_ke} ({$kp->mahasiswa->name}) disetujui pembimbing lapangan " . auth()->user()->name . '.'
        );

        $updated = $this->workflow->checkAndScheduleSeminar($kp);
        $msg = 'e-Logbook lapangan berhasil disetujui.';
        if ($updated->status === 'seminar_terjadwal') {
            $msg .= ' Syarat seminar terpenuhi — sistem otomatis menjadwalkan Seminar KP!';
        }

        return redirect()->route('mitra.logbook')->with('success', $msg);
    }

    public function nilaiLapangan(): View
    {
        $user = auth()->user();
        $applications = KpApplication::with(['mahasiswa', 'logbooks'])
            ->where('mitra_id', $user->id)
            ->whereNotIn('status', ['ditolak_sks', 'menunggu_surat'])
            ->latest('updated_at')
            ->get();

        return view('mitra.nilai', compact('user', 'applications'));
    }

    public function submitNilaiLapangan(Request $request, KpApplication $kp): RedirectResponse
    {
        abort_if($kp->mitra_id !== auth()->id(), 403);

        $data = $request->validate([
            'tugas' => ['required', 'integer', 'min:0', 'max:100'],
            'sikap' => ['required', 'integer', 'min:0', 'max:100'],
            'disiplin' => ['required', 'integer', 'min:0', 'max:100'],
            'laporan' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $rata = round(
            ($data['tugas'] * 0.35) +
            ($data['sikap'] * 0.25) +
            ($data['disiplin'] * 0.20) +
            ($data['laporan'] * 0.20),
            2
        );
        $kp->update([
            'nilai_lapangan' => $rata,
            'nilai_lapangan_rincian' => array_map('intval', $data),
            'nilai_lapangan_at' => now(),
        ]);

        $this->workflow->logAutomation(
            $kp,
            'Nilai KP-6a',
            'Input Nilai Lapangan KP-6a oleh Mitra',
            "Pembimbing lapangan " . auth()->user()->name . " menginput nilai KP-6a sebesar {$rata} untuk {$kp->mahasiswa->name}."
        );

        $updated = $this->workflow->checkAndScheduleSeminar($kp);
        $msg = "Nilai Lapangan KP-6a ({$rata}) berhasil disimpan.";
        if ($updated->status === 'seminar_terjadwal') {
            $msg .= ' Logbook & nilai mitra lengkap — sistem otomatis menjadwalkan Seminar KP!';
        }

        return redirect()->route('mitra.nilai')->with('success', $msg);
    }

    public function approveSeminarSchedule(KpApplication $kp): RedirectResponse
    {
        abort_if($kp->mitra_id !== auth()->id(), 403);

        $updated = $this->workflow->approveSeminarByMitra($kp, auth()->user());

        $msg = $updated->seminar_acc_dosen
            ? 'Jadwal seminar disetujui Mitra & Dosen. Jadwal resmi telah ditetapkan!'
            : 'Jadwal seminar disetujui Pembimbing Mitra. Menunggu persetujuan Dosen Pembimbing.';

        return redirect()->route('mitra.nilai')->with('success', $msg);
    }

    public function rejectSeminarSchedule(KpApplication $kp): RedirectResponse
    {
        abort_if($kp->mitra_id !== auth()->id(), 403);

        $kp->update([
            'seminar_mitra_usulan_at' => null,
            'seminar_mitra_usulan_ruang' => null,
            'seminar_acc_mitra' => false,
            'seminar_acc_mitra_at' => null,
        ]);

        return redirect()->route('mitra.nilai')
            ->with('success', 'Usulan jadwal Seminar Mitra ditolak. Mahasiswa diminta mengajukan ulang jadwal.');
    }

    public function berkasLaporan(): View
    {
        $user = auth()->user();
        $applications = KpApplication::with(['mahasiswa', 'dosen', 'logbooks'])
            ->where('mitra_id', $user->id)
            ->whereNotIn('status', ['ditolak_sks', 'menunggu_surat'])
            ->latest('updated_at')
            ->get();

        return view('mitra.berkas', compact('user', 'applications'));
    }

    public function approveBerkas(Request $request, KpApplication $kp): RedirectResponse
    {
        abort_if($kp->mitra_id !== auth()->id(), 403);

        $data = $request->validate([
            'catatan_berkas_mitra' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'catatan_berkas_mitra.required' => 'Ketik catatan pemeriksaan berkas & laporan untuk mahasiswa.',
        ]);

        $kp->update([
            'catatan_berkas_mitra' => $data['catatan_berkas_mitra'],
            'berkas_approved_mitra_at' => now(),
        ]);

        $this->workflow->logAutomation(
            $kp,
            'Review Berkas Mitra',
            'Pemeriksaan Berkas & Laporan oleh Mitra',
            auth()->user()->name . " memeriksa berkas & laporan {$kp->mahasiswa->name}: {$data['catatan_berkas_mitra']}",
            'success'
        );

        return redirect()->route('mitra.berkas')
            ->with('success', "Catatan & persetujuan berkas untuk {$kp->mahasiswa->name} berhasil disimpan.");
    }
}
