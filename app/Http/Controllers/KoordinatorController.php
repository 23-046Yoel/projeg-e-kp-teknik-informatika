<?php

namespace App\Http\Controllers;

use App\Models\AutomationLog;
use App\Models\KpApplication;
use App\Models\KpSetting;
use App\Models\KpTemplate;
use App\Services\KpWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KoordinatorController extends Controller
{
    public function __construct(private readonly KpWorkflowService $workflow)
    {
    }

    public function dashboard(Request $request): View
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = KpApplication::with(['mahasiswa', 'dosen', 'mitra', 'logbooks'])->latest('updated_at');

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul_kp', 'like', "%{$search}%")
                    ->orWhere('nama_instansi', 'like', "%{$search}%")
                    ->orWhereHas('mahasiswa', fn ($mq) => $mq->where('name', 'like', "%{$search}%")->orWhere('identifier', 'like', "%{$search}%"));
            });
        }

        $applications = $query->get();
        $all = KpApplication::all();

        $stats = [
            'total' => $all->count(),
            'menunggu_surat' => $all->where('status', 'menunggu_surat')->count(),
            'berjalan' => $all->whereIn('status', ['pelaksanaan', 'seminar_terjadwal', 'menunggu_revisi', 'menunggu_pengesahan'])->count(),
            'selesai' => $all->where('status', 'selesai')->count(),
        ];

        $logs = AutomationLog::with('kpApplication.mahasiswa')->latest('id')->take(12)->get();

        return view('koordinator.dashboard', compact('user', 'applications', 'stats', 'logs', 'statusFilter', 'search'));
    }

    public function suratPengantar(): View
    {
        return $this->pengajuanMasuk();
    }

    public function pengajuanMasuk(): View
    {
        $user = auth()->user();
        $pending = KpApplication::with(['mahasiswa', 'dosen'])
            ->where('status', 'menunggu_surat')
            ->latest('updated_at')
            ->get();

        $rejected = KpApplication::with(['mahasiswa'])
            ->where('status', 'ditolak_sks')
            ->latest('updated_at')
            ->get();

        return view('koordinator.pengajuan_masuk', compact('user', 'pending', 'rejected'));
    }

    public function sudahAcc(): View
    {
        $user = auth()->user();
        $approved = KpApplication::with(['mahasiswa', 'dosen', 'mitra', 'logbooks'])
            ->whereNotNull('surat_pengantar_signed_at')
            ->latest('surat_pengantar_signed_at')
            ->get();

        $justSignedKp = session('just_approved_kp_id')
            ? $approved->firstWhere('id', session('just_approved_kp_id'))
            : null;

        return view('koordinator.sudah_acc', compact('user', 'approved', 'justSignedKp'));
    }

    public function signSurat(Request $request, KpApplication $kp): RedirectResponse
    {
        if ($kp->status !== 'menunggu_surat') {
            return back()->with('error', 'Pengajuan ini tidak dalam antrean persetujuan.');
        }

        $data = $request->validate([
            'catatan_koordinator' => ['nullable', 'string', 'max:500'],
        ]);

        $updated = $this->workflow->approveAndDispatchSurat($kp, auth()->user(), $data['catatan_koordinator'] ?? null);

        $redirect = redirect()->route('koordinator.acc')
            ->with('just_approved_kp_id', $updated->id)
            ->with('success', "Pengajuan {$updated->mahasiswa->name} di-ACC! Surat {$updated->surat_pengantar_nomor} dan kode pendaftaran Mitra diterbitkan untuk {$updated->email_instansi}.");

        if ($this->workflow->lastMailError) {
            $redirect->with('error', 'Email ke Gmail Mitra belum terkirim otomatis: ' . $this->workflow->lastMailError . ' (Gunakan pratinjau link di bawah atau lengkapi MAIL_USERNAME & MAIL_PASSWORD Gmail di .env lalu klik Kirim Ulang Email).');
        }

        return $redirect;
    }

    public function resendMitraInvite(KpApplication $kp): RedirectResponse
    {
        if (!$kp->surat_pengantar_signed_at) {
            return back()->with('error', 'Surat Pengantar belum disahkan oleh Koordinator KP.');
        }

        $result = $this->workflow->sendMitraInviteEmail($kp);
        if (!$result['sent']) {
            return back()->with('error', "Gagal mengirim email ke {$kp->email_instansi}: {$result['error']}");
        }

        return back()->with('success', "Email link pendaftaran akun Pembimbing Mitra berhasil dikirim ke Gmail {$kp->email_instansi}!");
    }

    public function rejectPengajuan(Request $request, KpApplication $kp): RedirectResponse
    {
        if ($kp->status !== 'menunggu_surat') {
            return back()->with('error', 'Pengajuan ini tidak dalam antrean verifikasi.');
        }

        $data = $request->validate([
            'catatan_koordinator' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'catatan_koordinator.required' => 'Ketik catatan/alasan penolakan agar mahasiswa tahu apa yang harus diperbaiki.',
            'catatan_koordinator.min' => 'Alasan penolakan minimal 3 karakter.',
        ]);

        $this->workflow->rejectApplication($kp, auth()->user(), $data['catatan_koordinator']);

        return redirect()->route('koordinator.pengajuan')
            ->with('info', "Pengajuan {$kp->mahasiswa->name} ditolak dan catatan perbaikan sudah dikirim ke mahasiswa.");
    }

    public function periksaBerkas(KpApplication $kp): View
    {
        $user = auth()->user();
        $kp->load(['mahasiswa', 'dosen', 'mitra', 'logbooks']);

        return view('koordinator.periksa_berkas', compact('user', 'kp'));
    }

    public function approveBerkasKoordinator(Request $request, KpApplication $kp): RedirectResponse
    {
        $data = $request->validate([
            'catatan_berkas_koordinator' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'catatan_berkas_koordinator.required' => 'Ketik catatan pemeriksaan berkas & laporan mahasiswa.',
        ]);

        $kp->update([
            'catatan_berkas_koordinator' => $data['catatan_berkas_koordinator'],
            'berkas_approved_koordinator_at' => now(),
        ]);

        $this->workflow->logAutomation(
            $kp,
            'Review Berkas Koordinator',
            'Pemeriksaan Berkas & Laporan oleh Koordinator KP',
            auth()->user()->name . " memeriksa berkas & laporan {$kp->mahasiswa->name}: {$data['catatan_berkas_koordinator']}",
            'success'
        );

        return redirect()->route('koordinator.berkas.show', $kp)
            ->with('success', "Pemeriksaan berkas & laporan {$kp->mahasiswa->name} berhasil disimpan.");
    }

    public function templates(): View
    {
        $user = auth()->user();
        $templates = KpTemplate::with('updater')->orderBy('id')->get();
        $periodeAktif = KpSetting::getValue('periode_aktif', 'Semester Ganjil 2026/2027');
        $batasPengumpulan = KpSetting::getValue('batas_pengumpulan', '11 November 2026, Pukul 14.00 WIB');

        return view('koordinator.templates', compact('user', 'templates', 'periodeAktif', 'batasPengumpulan'));
    }

    public function updateTemplate(Request $request, KpTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'min:5', 'max:180'],
            'deskripsi' => ['required', 'string', 'min:5', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:docx,doc,pdf', 'max:15360'],
        ], [
            'file.mimes' => 'File template harus berformat DOCX, DOC, atau PDF.',
            'file.max' => 'Ukuran file maksimal 15 MB.',
        ]);

        $fileName = $template->file_name;
        $filePath = $template->file_path;

        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');
            $fileName = $uploaded->getClientOriginalName();
            $filePath = $uploaded->storeAs(
                'berkas_kp_template',
                $template->slug . '_' . time() . '_' . $fileName,
                'local'
            );
        }

        $template->update([
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'file_name' => $fileName,
            'file_path' => $filePath,
            'updated_by' => auth()->id(),
        ]);

        $this->workflow->logAutomation(
            null,
            'Berkas & Template KP',
            'Pembaruan Template oleh Koordinator KP',
            auth()->user()->name . " memperbarui {$template->judul} ({$fileName}).",
            'success'
        );

        return redirect()->route('koordinator.templates')
            ->with('success', "Berkas '{$template->judul}' berhasil diperbarui.");
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'periode_aktif' => ['required', 'string', 'max:100'],
            'batas_pengumpulan' => ['required', 'string', 'max:150'],
        ]);

        KpSetting::setValue('periode_aktif', $data['periode_aktif']);
        KpSetting::setValue('batas_pengumpulan', $data['batas_pengumpulan']);

        $this->workflow->logAutomation(
            null,
            'Pengaturan Periode',
            'Pembaruan Periode & Tenggat KP',
            auth()->user()->name . " mengatur periode: {$data['periode_aktif']} (Batas: {$data['batas_pengumpulan']}).",
            'success'
        );

        return redirect()->route('koordinator.templates')
            ->with('success', 'Periode aktif dan batas pengumpulan berhasil diperbarui.');
    }
}
