<?php

namespace App\Http\Controllers;

use App\Models\KpTemplate;
use App\Models\Logbook;
use App\Services\KpWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MahasiswaController extends Controller
{
    public function __construct(private readonly KpWorkflowService $workflow)
    {
    }

    public function dashboard(): View
    {
        $user = auth()->user();
        $kp = $user->kpApplication()->with(['dosen', 'mitra', 'koordinator', 'logbooks', 'automationLogs'])->first();

        return view('mahasiswa.dashboard', compact('user', 'kp'));
    }

    public function pengajuan(): View
    {
        $user = auth()->user();
        $kp = $user->kpApplication()->with(['koordinator', 'automationLogs'])->first();

        return view('mahasiswa.pengajuan', compact('user', 'kp'));
    }

    public function storePengajuan(Request $request): RedirectResponse
    {
        $existing = auth()->user()->kpApplication()->first();
        $data = $request->validate([
            'nama_instansi' => ['required', 'string', 'min:3', 'max:150'],
            'alamat_instansi' => ['required', 'string', 'min:5', 'max:255'],
            'email_instansi' => ['required', 'email', 'max:150'],
            'nama_pembimbing_mitra' => ['nullable', 'string', 'max:120'],
            'judul_kp' => ['required', 'string', 'min:10', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'bukti_sks' => [$existing?->bukti_sks_path ? 'nullable' : 'required', 'file', 'extensions:pdf,jpg,jpeg,png,doc,docx', 'max:4096'],
            'surat_konfirmasi' => ['nullable', 'file', 'extensions:pdf,jpg,jpeg,png,doc,docx', 'max:4096'],
        ], [
            'nama_instansi.required' => 'Nama instansi mitra wajib diisi.',
            'email_instansi.email' => 'Format email resmi mitra tidak valid.',
            'judul_kp.min' => 'Judul rencana KP minimal 10 karakter.',
            'tanggal_selesai.after' => 'Tanggal selesai harus lebih akhir dari tanggal mulai.',
            'bukti_sks.required' => 'Wajib mengunggah bukti pemenuhan syarat SKS (Transkrip / KHS).',
        ]);

        $this->workflow->submitApplication(
            auth()->user(),
            $data,
            $request->file('surat_konfirmasi'),
            $request->file('bukti_sks')
        );

        return redirect()->route('mahasiswa.pengajuan')
            ->with('success', 'Pengajuan KP dan bukti SKS berhasil dikirim! Menunggu verifikasi dan persetujuan Koordinator KP.');
    }

    public function logbook(): View
    {
        $user = auth()->user();
        $kp = $user->kpApplication()->with(['logbooks', 'dosen', 'mitra'])->first();

        return view('mahasiswa.logbook', compact('user', 'kp'));
    }

    public function storeLogbook(Request $request): RedirectResponse
    {
        $kp = auth()->user()->kpApplication()->first();
        if (!$kp || in_array($kp->status, ['ditolak_sks', 'menunggu_surat'], true)) {
            return back()->with('error', 'e-Logbook hanya dapat diisi setelah Surat Pengantar disetujui Koordinator KP.');
        }

        $data = $request->validate([
            'minggu_ke' => ['required', 'integer', 'min:1', 'max:16'],
            'tanggal' => ['required', 'date'],
            'judul_kegiatan' => ['required', 'string', 'min:5', 'max:180'],
            'uraian' => ['required', 'string', 'min:10'],
            'lampiran' => ['nullable', 'file', 'extensions:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ]);

        $lampiranPath = null;
        $lampiranNama = null;
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $lampiranPath = $file->store('logbook_lampiran', 'public');
            $lampiranNama = $file->getClientOriginalName();
        }

        Logbook::create([
            'kp_application_id' => $kp->id,
            'minggu_ke' => $data['minggu_ke'],
            'tanggal' => $data['tanggal'],
            'judul_kegiatan' => $data['judul_kegiatan'],
            'uraian' => $data['uraian'],
            'lampiran_path' => $lampiranPath,
            'lampiran_nama' => $lampiranNama,
        ]);

        $this->workflow->logAutomation(
            $kp,
            'e-Logbook',
            'Entri e-Logbook Mingguan Disimpan',
            "Minggu ke-{$data['minggu_ke']} ({$data['judul_kegiatan']}) dikirim ke antrean e-Approval Dosen & Pembimbing Mitra."
        );

        return redirect()->route('mahasiswa.logbook')
            ->with('success', 'e-Logbook berhasil disimpan dan diteruskan untuk e-Approval Dosen & Mitra.');
    }

    public function seminarRevisi(): View
    {
        $user = auth()->user();
        $kp = $user->kpApplication()->with(['logbooks', 'dosen', 'mitra'])->first();

        return view('mahasiswa.seminar_revisi', compact('user', 'kp'));
    }

    public function storeBerkasKp(Request $request): RedirectResponse
    {
        $kp = auth()->user()->kpApplication()->first();
        if (!$kp || !$kp->canDownloadTemplates() || $kp->status === 'selesai') {
            return back()->with('error', 'Unggah berkas KP hanya dibuka selama masa pelaksanaan hingga sebelum pengesahan akhir.');
        }

        $request->validate([
            'berkas_kp' => ['required', 'file', 'extensions:pdf,doc,docx,jpg,jpeg,png', 'max:15360'],
        ], [
            'berkas_kp.required' => 'Pilih file Berkas Kelengkapan KP (KP-3a s.d. KP-8).',
        ]);

        $this->workflow->uploadBerkasKp($kp, $request->file('berkas_kp'));

        return redirect()->route('mahasiswa.seminar_revisi')
            ->with('success', 'Berkas Kelengkapan KP berhasil diunggah dan kini dapat dipreview/diunduh oleh Dospem, Mitra, dan Koordinator KP.');
    }

    public function uploadLaporan(Request $request): RedirectResponse
    {
        $kp = auth()->user()->kpApplication()->first();
        if (!$kp || !$kp->canDownloadTemplates() || $kp->status === 'selesai') {
            return back()->with('error', 'Upload laporan KP dibuka setelah pengajuan KP disetujui hingga tahap pengesahan.');
        }

        $request->validate([
            'laporan_final' => ['required', 'file', 'extensions:pdf,doc,docx', 'max:15360'],
        ], [
            'laporan_final.required' => 'Pilih file naskah laporan KP (PDF/DOCX).',
        ]);

        $this->workflow->uploadLaporanFinal($kp, $request->file('laporan_final'));

        return redirect()->route('mahasiswa.seminar_revisi')
            ->with('success', 'Laporan KP berhasil diunggah dan kini dapat diperiksa (Preview & Download) oleh Dospem, Mitra, dan Koordinator KP.');
    }

    public function proposeSeminar(Request $request): RedirectResponse
    {
        $kp = auth()->user()->kpApplication;
        abort_if(!$kp, 404);

        $data = $request->validate([
            'seminar_usulan_at' => ['required', 'date'],
            'seminar_usulan_ruang' => ['required', 'string', 'max:160'],
            'seminar_catatan_pengajuan' => ['nullable', 'string', 'max:500'],
        ], [
            'seminar_usulan_at.required' => 'Pilih tanggal dan jam usulan seminar.',
            'seminar_usulan_ruang.required' => 'Isi ruang atau link pertemuan seminar.',
        ]);

        $this->workflow->proposeSeminarSchedule(
            $kp,
            $data['seminar_usulan_at'],
            $data['seminar_usulan_ruang'],
            $data['seminar_catatan_pengajuan'] ?? null
        );

        return redirect()->route('mahasiswa.seminar_revisi')
            ->with('success', 'Usulan jadwal seminar berhasil dikirim ke Dosen Pembimbing & Pembimbing Mitra.');
    }

    public function proposeSeminarMitra(Request $request): RedirectResponse
    {
        $kp = auth()->user()->kpApplication;
        abort_if(!$kp, 404);

        $data = $request->validate([
            'seminar_mitra_usulan_at' => ['required', 'date'],
            'seminar_mitra_usulan_ruang' => ['required', 'string', 'max:160'],
        ], [
            'seminar_mitra_usulan_at.required' => 'Pilih tanggal dan jam Seminar Mitra.',
            'seminar_mitra_usulan_ruang.required' => 'Isi ruang atau link Seminar Mitra.',
        ]);

        $this->workflow->proposeSeminarMitra($kp, $data['seminar_mitra_usulan_at'], $data['seminar_mitra_usulan_ruang']);

        return redirect()->route('mahasiswa.seminar_revisi')
            ->with('success', 'Usulan jadwal Seminar Pembimbing Mitra berhasil dikirim.');
    }

    public function uploadSeminarDokumentasi(Request $request, string $jenis): RedirectResponse
    {
        abort_unless(in_array($jenis, ['mitra', 'dosen'], true), 404);
        $kp = auth()->user()->kpApplication;
        abort_if(!$kp, 404);

        $request->validate([
            'dokumentasi' => ['required', 'file', 'extensions:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
        ], [
            'dokumentasi.required' => 'Pilih file dokumentasi seminar (Foto/PDF/DOCX).',
        ]);

        $this->workflow->uploadSeminarDokumentasi($kp, $jenis, $request->file('dokumentasi'));

        return redirect()->route('mahasiswa.seminar_revisi')
            ->with('success', 'Dokumentasi seminar berhasil diunggah.');
    }

    public function suratBalasan(): View
    {
        $user = auth()->user();
        $kp = $user->kpApplication;

        return view('mahasiswa.surat_balasan', compact('user', 'kp'));
    }

    public function updateSuratBalasan(Request $request): RedirectResponse
    {
        $kp = auth()->user()->kpApplication;
        abort_if(!$kp, 404);

        $data = $request->validate([
            'surat_balasan_status' => ['required', 'in:diterima,ditolak'],
            'surat_balasan_catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $isDitolak = $data['surat_balasan_status'] === 'ditolak';

        $kp->update([
            'surat_balasan_status' => $data['surat_balasan_status'],
            'surat_balasan_catatan' => $data['surat_balasan_catatan'] ?? null,
            'batas_surat_at' => $isDitolak ? now()->addDays(3) : $kp->batas_surat_at,
        ]);

        $label = $isDitolak
            ? 'DITOLAK oleh Instansi — diberikan jeda 3 hari (' . now()->addDays(3)->format('d M Y') . ') sebelum mengajukan ulang'
            : 'DITERIMA oleh Instansi — siap diproses Surat Pengantar KP';

        return redirect()->route('mahasiswa.pengajuan')
            ->with('success', "Status Surat Balasan Instansi (50:50) diperbarui: {$label}.");
    }

    public function dokumenAkhir(): View
    {
        $user = auth()->user();
        $kp = $user->kpApplication()->with(['dosen', 'mitra', 'koordinator', 'automationLogs'])->first();

        return view('mahasiswa.dokumen_akhir', compact('user', 'kp'));
    }

    public function downloadTemplate(string $jenis): BinaryFileResponse
    {
        $template = KpTemplate::where('slug', $jenis)->firstOrFail();

        $kp = auth()->user()->kpApplication()->first();
        abort_if(
            !$kp || !$kp->canDownloadTemplates(),
            403,
            'Berkas KP dan Template Laporan hanya dapat diunduh setelah pengajuan disetujui dan Surat Pengantar terbit.'
        );

        abort_unless($template->existsOnDisk(), 404, 'File template belum tersedia di server.');

        return response()->download($template->fullPath(), $template->file_name);
    }
}
