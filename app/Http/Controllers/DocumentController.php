<?php

namespace App\Http\Controllers;

use App\Models\KpApplication;
use App\Models\Logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DocumentController extends Controller
{
    private function authorizeAccess(KpApplication $kp): void
    {
        $user = auth()->user();
        $allowed = $user->role === 'koordinator'
            || $kp->mahasiswa_id === $user->id
            || $kp->dosen_id === $user->id
            || $kp->mitra_id === $user->id;

        if (!$allowed) {
            abort(403, 'Anda tidak memiliki izin mengakses dokumen ini.');
        }
    }

    public function suratPengantar(KpApplication $kp): View
    {
        $this->authorizeAccess($kp);
        abort_if(!$kp->surat_pengantar_qr, 404, 'Surat Pengantar belum diterbitkan.');
        $kp->load(['mahasiswa', 'koordinator', 'dosen']);

        return view('documents.surat_pengantar', compact('kp'));
    }

    public function beritaAcara(KpApplication $kp): View
    {
        $this->authorizeAccess($kp);
        abort_if(!$kp->berita_acara_qr, 404, 'Berita Acara KP-5 belum ditandatangani.');
        $kp->load(['mahasiswa', 'dosen', 'mitra']);

        return view('documents.berita_acara', compact('kp'));
    }

    public function edossier(KpApplication $kp): View
    {
        $this->authorizeAccess($kp);
        abort_if(!$kp->edossier_kode, 404, 'e-Dossier belum terbentuk.');
        $kp->load(['mahasiswa', 'dosen', 'mitra', 'koordinator', 'logbooks']);

        return view('documents.edossier', compact('kp'));
    }

    public function kuitansi(KpApplication $kp): View
    {
        $this->authorizeAccess($kp);
        abort_if(!$kp->kuitansi_nomor, 404, 'e-Kuitansi KP-7 belum terbit.');
        $kp->load(['mahasiswa', 'dosen', 'koordinator']);

        return view('documents.kuitansi', compact('kp'));
    }

    public function nilaiKp6(KpApplication $kp): View
    {
        $this->authorizeAccess($kp);
        abort_if($kp->nilai_lapangan === null && $kp->nilai_seminar === null, 404, 'Nilai KP-6a / KP-6b belum tersedia.');
        $kp->load(['mahasiswa', 'dosen', 'mitra', 'koordinator']);

        return view('documents.nilai_kp6', compact('kp'));
    }

    public function downloadLaporan(KpApplication $kp): Response
    {
        $this->authorizeAccess($kp);
        if ($kp->laporan_final_path && Storage::disk('public')->exists($kp->laporan_final_path)) {
            return Storage::disk('public')->download($kp->laporan_final_path, $kp->laporan_final_nama ?? 'Laporan_Final_KP.pdf');
        }

        return back()->with('info', 'File "' . ($kp->laporan_final_nama ?? 'Laporan_Final.pdf') . '" adalah data sampel awal. Silakan uji unggah file PDF baru pada skenario demo.');
    }

    public function viewLampiran(Request $request, KpApplication $kp, string $jenis): Response
    {
        $this->authorizeAccess($kp);

        $map = [
            'bukti-sks' => ['path' => $kp->bukti_sks_path, 'name' => $kp->bukti_sks_nama ?? 'Bukti_SKS'],
            'surat-mitra' => ['path' => $kp->surat_konfirmasi_path, 'name' => $kp->surat_konfirmasi_nama ?? 'Surat_Mitra'],
            'berkas-kp' => ['path' => $kp->berkas_kp_path, 'name' => $kp->berkas_kp_nama ?? 'Berkas_KP.docx'],
            'laporan-final' => ['path' => $kp->laporan_final_path, 'name' => $kp->laporan_final_nama ?? 'Laporan_KP.pdf'],
        ];

        abort_unless(isset($map[$jenis]), 404, 'Jenis lampiran tidak valid.');

        $filePath = $map[$jenis]['path'];
        $fileName = $map[$jenis]['name'];
        abort_if(!$filePath || !Storage::disk('public')->exists($filePath), 404, 'File belum diunggah atau tidak ditemukan.');

        if ($request->query('mode') === 'download') {
            return Storage::disk('public')->download($filePath, $fileName);
        }

        return response()->file(Storage::disk('public')->path($filePath), [
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function viewLogbookFile(Request $request, Logbook $logbook): Response
    {
        $kp = $logbook->kpApplication;
        $this->authorizeAccess($kp);

        abort_if(
            !$logbook->lampiran_path || !Storage::disk('public')->exists($logbook->lampiran_path),
            404,
            'Lampiran logbook tidak ditemukan.'
        );

        $fileName = $logbook->lampiran_nama ?? 'Lampiran_Logbook';
        if ($request->query('mode') === 'download') {
            return Storage::disk('public')->download($logbook->lampiran_path, $fileName);
        }

        return response()->file(Storage::disk('public')->path($logbook->lampiran_path), [
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function verifyQr(Request $request, ?string $kode = null): View
    {
        $kode = trim((string) ($kode ?? $request->query('kode', '')));
        $result = null;
        $jenis = null;
        $docMeta = null;
        $user = auth()->user();

        if ($kode !== '') {
            $kp = KpApplication::with(['mahasiswa', 'dosen', 'mitra', 'koordinator'])
                ->where('surat_pengantar_qr', $kode)
                ->orWhere('berita_acara_qr', $kode)
                ->orWhere('pengesahan_qr', $kode)
                ->orWhere('edossier_qr', $kode)
                ->orWhere('kuitansi_qr', $kode)
                ->first();

            if ($kp) {
                $result = $kp;
                $docMeta = $this->resolveQrMeta($kp, $kode);
                $jenis = $docMeta['label'];
            }
        }

        $availableQrs = $user ? $this->collectUserQrDocuments($user) : collect();

        $viewName = $user ? 'documents.verify_qr_portal' : 'documents.verify_qr';

        return view($viewName, compact('kode', 'result', 'jenis', 'docMeta', 'availableQrs'));
    }

    private function resolveQrMeta(KpApplication $kp, string $kode): array
    {
        $koordinatorName = $kp->koordinator?->name ?? 'Koordinator KP';
        $dosenName = $kp->dosen?->name ?? 'Dosen Pembimbing';

        return match ($kode) {
            $kp->surat_pengantar_qr => [
                'label' => 'Surat Pengantar Kerja Praktik (' . $kp->surat_pengantar_nomor . ')',
                'nomor' => $kp->surat_pengantar_nomor,
                'penanda_tangan' => "{$koordinatorName} (Koordinator KP)",
                'waktu_sah' => $kp->surat_pengantar_signed_at?->format('d M Y, H:i') . ' WIB',
                'doc_route' => route('dokumen.surat_pengantar', $kp),
            ],
            $kp->berita_acara_qr => [
                'label' => 'Berita Acara Ujian Seminar KP-5 (' . $kp->berita_acara_nomor . ')',
                'nomor' => $kp->berita_acara_nomor,
                'penanda_tangan' => "{$dosenName} (Dosen Pembimbing & Penguji)",
                'waktu_sah' => $kp->berita_acara_signed_at?->format('d M Y, H:i') . ' WIB',
                'doc_route' => route('dokumen.berita_acara', $kp),
            ],
            $kp->pengesahan_qr => [
                'label' => 'Lembar Pengesahan Laporan KP Digital',
                'nomor' => $kp->edossier_kode ?? 'Pengesahan Digital',
                'penanda_tangan' => "{$dosenName} (Dosen Pembimbing)",
                'waktu_sah' => $kp->pengesahan_signed_at?->format('d M Y, H:i') . ' WIB',
                'doc_route' => $kp->edossier_kode ? route('dokumen.edossier', $kp) : null,
            ],
            $kp->edossier_qr => [
                'label' => 'Bundel Arsip Terpadu e-Dossier (' . $kp->edossier_kode . ')',
                'nomor' => $kp->edossier_kode,
                'penanda_tangan' => "Sistem e-KP Terverifikasi ({$dosenName} & {$koordinatorName})",
                'waktu_sah' => $kp->edossier_packaged_at?->format('d M Y, H:i') . ' WIB',
                'doc_route' => route('dokumen.edossier', $kp),
            ],
            $kp->kuitansi_qr => [
                'label' => 'Tanda Terima Digital e-Kuitansi KP-7 (' . $kp->kuitansi_nomor . ')',
                'nomor' => $kp->kuitansi_nomor,
                'penanda_tangan' => "{$koordinatorName} (Koordinator KP & SIAKAD)",
                'waktu_sah' => $kp->siakad_pushed_at?->format('d M Y, H:i') . ' WIB',
                'doc_route' => route('dokumen.kuitansi', $kp),
            ],
            default => [
                'label' => 'Dokumen Digital Terverifikasi',
                'nomor' => '-',
                'penanda_tangan' => '-',
                'waktu_sah' => '-',
                'doc_route' => null,
            ],
        };
    }

    private function collectUserQrDocuments(\App\Models\User $user)
    {
        $query = KpApplication::with(['mahasiswa', 'dosen', 'mitra', 'koordinator'])
            ->whereNotNull('surat_pengantar_qr')
            ->latest('updated_at');

        if ($user->role === 'mahasiswa') {
            $query->where('mahasiswa_id', $user->id);
        } elseif ($user->role === 'dosen') {
            $query->where('dosen_id', $user->id);
        } elseif ($user->role === 'mitra') {
            $query->where('mitra_id', $user->id);
        }

        return $query->get()->flatMap(function (KpApplication $kp) {
            $slots = [
                ['jenis' => 'Surat Pengantar KP', 'nomor' => $kp->surat_pengantar_nomor, 'qr' => $kp->surat_pengantar_qr, 'doc_url' => route('dokumen.surat_pengantar', $kp)],
                ['jenis' => 'Berita Acara KP-5', 'nomor' => $kp->berita_acara_nomor, 'qr' => $kp->berita_acara_qr, 'doc_url' => $kp->berita_acara_qr ? route('dokumen.berita_acara', $kp) : null],
                ['jenis' => 'Lembar Pengesahan Digital', 'nomor' => $kp->edossier_kode ?? '-', 'qr' => $kp->pengesahan_qr, 'doc_url' => $kp->edossier_kode ? route('dokumen.edossier', $kp) : null],
                ['jenis' => 'Bundel Arsip e-Dossier', 'nomor' => $kp->edossier_kode, 'qr' => $kp->edossier_qr, 'doc_url' => $kp->edossier_qr ? route('dokumen.edossier', $kp) : null],
                ['jenis' => 'e-Kuitansi KP-7', 'nomor' => $kp->kuitansi_nomor, 'qr' => $kp->kuitansi_qr, 'doc_url' => $kp->kuitansi_qr ? route('dokumen.kuitansi', $kp) : null],
            ];

            return collect($slots)
                ->filter(fn (array $item) => !empty($item['qr']))
                ->map(fn (array $item) => array_merge($item, [
                    'mahasiswa_nama' => $kp->mahasiswa->name,
                    'mahasiswa_nim' => $kp->mahasiswa->identifier,
                ]));
        })->values();
    }
}
