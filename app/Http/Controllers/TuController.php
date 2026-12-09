<?php

namespace App\Http\Controllers;

use App\Models\KpApplication;
use App\Services\KpWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TuController extends Controller
{
    public function __construct(private readonly KpWorkflowService $workflow)
    {
    }

    public function dashboard(): View
    {
        $user = auth()->user();
        $pending = KpApplication::with(['mahasiswa', 'dosen'])
            ->where('status', 'menunggu_surat')
            ->latest('updated_at')
            ->get();

        $issued = KpApplication::with(['mahasiswa', 'dosen'])
            ->whereNotNull('surat_pengantar_nomor')
            ->latest('surat_pengantar_signed_at')
            ->take(20)
            ->get();

        return view('tu.dashboard', compact('user', 'pending', 'issued'));
    }

    public function approveSurat(Request $request, KpApplication $kp): RedirectResponse
    {
        if ($kp->status !== 'menunggu_surat') {
            return back()->with('error', 'Pengajuan ini tidak dalam antrean penerbitan Surat Pengantar TU.');
        }

        $this->workflow->approveAndDispatchSurat(
            $kp,
            auth()->user(),
            $request->input('catatan_validasi')
        );

        return redirect()->route('tu.dashboard')
            ->with('success', 'Surat Pengantar KP resmi dari Kampus berhasil diterbitkan oleh TU!');
    }
}
