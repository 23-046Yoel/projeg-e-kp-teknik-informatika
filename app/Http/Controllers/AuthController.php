<?php

namespace App\Http\Controllers;

use App\Models\KpApplication;
use App\Models\User;
use App\Services\KpWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardRoute());
        }

        $demoUsers = User::orderByRaw("CASE role WHEN 'mahasiswa' THEN 1 WHEN 'koordinator' THEN 2 WHEN 'dosen' THEN 3 WHEN 'mitra' THEN 4 ELSE 5 END")
            ->orderBy('id')
            ->get();

        return view('auth.login', compact('demoUsers'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Masukkan Email Kampus atau NIM/NIP.',
            'password.required' => 'Masukkan password akun Anda.',
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'identifier';

        if (Auth::attempt([$loginField => $credentials['login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(Auth::user()->dashboardRoute())
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()
            ->withInput($request->only('login'))
            ->withErrors(['login' => 'Email / NIM / NIP atau password tidak sesuai.']);
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        $request->validate(['user_id' => ['required', 'exists:users,id']]);
        $user = User::findOrFail($request->input('user_id'));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardRoute())
            ->with('success', "Berhasil masuk sebagai {$user->name} ({$user->roleLabel()}).");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari Portal e-KP.');
    }

    public function resetDemo(): RedirectResponse
    {
        if (!app()->environment('local')) {
            abort(403);
        }

        Artisan::call('migrate:fresh --seed --force');
        Auth::logout();

        return redirect()->route('login')->with('success', 'Data demo berhasil di-reset ke kondisi awal.');
    }

    public function showMitraAktivasi(?string $token = null): View
    {
        $kp = null;
        $invalidToken = false;

        if ($token !== null && $token !== '') {
            $kp = KpApplication::with(['mahasiswa', 'mitra', 'koordinator'])
                ->where('mitra_invite_token', $token)
                ->whereNotNull('surat_pengantar_signed_at')
                ->first();

            if (!$kp) {
                $invalidToken = true;
            }
        }

        return view('auth.mitra_aktivasi', compact('kp', 'token', 'invalidToken'));
    }

    public function activateMitra(Request $request, ?string $token = null): RedirectResponse
    {
        $isTokenMode = $token !== null && $token !== '';

        if ($isTokenMode) {
            $data = $request->validate([
                'nama_pembimbing' => ['required', 'string', 'min:3', 'max:120'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ], [
                'nama_pembimbing.required' => 'Masukkan nama lengkap Pembimbing Lapangan.',
                'password.min' => 'Kata sandi minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]);

            $kp = KpApplication::with(['mahasiswa', 'mitra'])
                ->where('mitra_invite_token', $token)
                ->whereNotNull('surat_pengantar_signed_at')
                ->first();

            if (!$kp) {
                return back()->with('error', 'Tautan undangan Mitra tidak valid atau Surat Pengantar belum disahkan.');
            }
        } else {
            $data = $request->validate([
                'email_instansi' => ['required', 'email', 'max:150'],
                'kode_akses' => ['required', 'string', 'max:100'],
                'nama_pembimbing' => ['required', 'string', 'min:3', 'max:120'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ], [
                'email_instansi.required' => 'Masukkan email resmi mitra sesuai pengajuan KP.',
                'kode_akses.required' => 'Masukkan Nomor Surat Pengantar, Kode QR, atau Kode Undangan Mitra.',
                'nama_pembimbing.required' => 'Masukkan nama lengkap Pembimbing Lapangan.',
                'password.min' => 'Kata sandi minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]);

            $email = strtolower(trim($data['email_instansi']));
            $kodeUpper = strtoupper(trim($data['kode_akses']));

            $kp = KpApplication::with(['mahasiswa', 'mitra'])
                ->whereNotNull('surat_pengantar_signed_at')
                ->whereRaw('LOWER(email_instansi) = ?', [$email])
                ->where(function ($q) use ($kodeUpper) {
                    $q->whereRaw('UPPER(mitra_invite_code) = ?', [$kodeUpper])
                        ->orWhereRaw('UPPER(surat_pengantar_nomor) = ?', [$kodeUpper])
                        ->orWhereRaw('UPPER(surat_pengantar_qr) = ?', [$kodeUpper]);
                })
                ->latest('id')
                ->first();

            if (!$kp) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors(['kode_akses' => 'Email resmi mitra atau Nomor/Kode Surat Pengantar tidak cocok atau belum disetujui Koordinator KP.']);
            }
        }

        if ($kp->mitra_activated_at !== null) {
            return redirect()->route('login')
                ->with('info', 'Akun Pembimbing Mitra ini sudah aktif sebelumnya. Silakan login menggunakan Email dan Kata Sandi Anda.');
        }

        $email = strtolower(trim($kp->email_instansi));
        $mitraUser = $kp->mitra
            ?? User::where('role', 'mitra')->whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$mitraUser) {
            $loginEmail = User::whereRaw('LOWER(email) = ?', [$email])->exists()
                ? str_replace('@', '+mitra' . $kp->id . '@', $email)
                : $email;

            $mitraUser = User::create([
                'name' => trim($data['nama_pembimbing']),
                'email' => $loginEmail,
                'identifier' => 'MTR-' . strtoupper(Str::random(6)),
                'role' => 'mitra',
                'instansi' => $kp->nama_instansi,
                'prodi' => 'Mitra Industri',
                'password' => Hash::make($data['password']),
            ]);
        } else {
            $mitraUser->update([
                'name' => trim($data['nama_pembimbing']),
                'instansi' => $kp->nama_instansi,
                'password' => Hash::make($data['password']),
            ]);
        }

        $kp->update([
            'mitra_id' => $mitraUser->id,
            'nama_pembimbing_mitra' => trim($data['nama_pembimbing']),
            'mitra_activated_at' => now(),
        ]);

        // Tautkan juga jika ada mahasiswa lain dari email instansi yang sama
        KpApplication::whereNull('mitra_id')
            ->whereNotNull('surat_pengantar_signed_at')
            ->whereRaw('LOWER(email_instansi) = ?', [$email])
            ->update([
                'mitra_id' => $mitraUser->id,
                'mitra_activated_at' => now(),
            ]);

        app(KpWorkflowService::class)->logAutomation(
            $kp,
            'Pendaftaran Mitra',
            'Pendaftaran Akun Pembimbing Lapangan',
            "{$mitraUser->name} ({$mitraUser->email}) mendaftarkan akun Pembimbing Mitra melalui Surat Pengantar {$kp->surat_pengantar_nomor} dan siap memeriksa e-Logbook & Nilai KP-6a.",
            'success'
        );

        Auth::login($mitraUser);
        $request->session()->regenerate();

        return redirect()->route('mitra.dashboard')
            ->with('success', "Selamat datang, {$mitraUser->name}! Pendaftaran akun Pembimbing Mitra untuk {$kp->nama_instansi} berhasil. Kunjungan berikutnya silakan login memakai email {$mitraUser->email}.");
    }
}
