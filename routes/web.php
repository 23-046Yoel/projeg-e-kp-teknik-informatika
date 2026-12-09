<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\KoordinatorController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\TuController;
use Illuminate\Support\Facades\Route;

// Public & Auth Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/logout', fn () => redirect()->route('login'));
Route::get('/demo-login', fn () => redirect()->route('login'));
Route::post('/demo-reset', [AuthController::class, 'resetDemo'])->name('demo.reset');

// Verifikasi QR Code Dokumen Publik
Route::get('/verifikasi/{kode?}', [DocumentController::class, 'verifyQr'])->name('verifikasi.qr');

// Aktivasi Akun & Magic Link Undangan Pembimbing Mitra
Route::get('/mitra/aktivasi/{token?}', [AuthController::class, 'showMitraAktivasi'])->name('mitra.aktivasi');
Route::post('/mitra/aktivasi/{token?}', [AuthController::class, 'activateMitra'])->name('mitra.aktivasi.post');

// Dokumen Digital Ber-QR & Unduh Laporan (Terautentikasi)
Route::middleware('auth')->prefix('dokumen')->name('dokumen.')->group(function () {
    Route::get('/surat-pengantar/{kp}', [DocumentController::class, 'suratPengantar'])->name('surat_pengantar');
    Route::get('/berita-acara/{kp}', [DocumentController::class, 'beritaAcara'])->name('berita_acara');
    Route::get('/e-dossier/{kp}', [DocumentController::class, 'edossier'])->name('edossier');
    Route::get('/e-kuitansi/{kp}', [DocumentController::class, 'kuitansi'])->name('kuitansi');
    Route::get('/nilai-kp6/{kp}', [DocumentController::class, 'nilaiKp6'])->name('nilai_kp6');
    Route::get('/laporan/{kp}', [DocumentController::class, 'downloadLaporan'])->name('laporan');
    Route::get('/lampiran/{kp}/{jenis}', [DocumentController::class, 'viewLampiran'])->name('lampiran');
    Route::get('/logbook-file/{logbook}', [DocumentController::class, 'viewLogbookFile'])->name('logbook_file');
});

// POV 1: Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan', [MahasiswaController::class, 'pengajuan'])->name('pengajuan');
    Route::post('/pengajuan', [MahasiswaController::class, 'storePengajuan'])->name('pengajuan.store');
    Route::get('/surat-balasan', [MahasiswaController::class, 'suratBalasan'])->name('surat_balasan');
    Route::post('/surat-balasan', [MahasiswaController::class, 'updateSuratBalasan'])->name('surat_balasan.update');
    Route::get('/logbook', [MahasiswaController::class, 'logbook'])->name('logbook');
    Route::post('/logbook', [MahasiswaController::class, 'storeLogbook'])->name('logbook.store');
    Route::get('/seminar-revisi', [MahasiswaController::class, 'seminarRevisi'])->name('seminar_revisi');
    Route::post('/seminar-usulan', [MahasiswaController::class, 'proposeSeminar'])->name('seminar.propose');
    Route::post('/seminar-mitra-usulan', [MahasiswaController::class, 'proposeSeminarMitra'])->name('seminar_mitra.propose');
    Route::post('/seminar-dokumentasi/{jenis}', [MahasiswaController::class, 'uploadSeminarDokumentasi'])->name('seminar_dok.upload');
    Route::post('/upload-berkas-kp', [MahasiswaController::class, 'storeBerkasKp'])->name('berkas.upload');
    Route::post('/upload-laporan', [MahasiswaController::class, 'uploadLaporan'])->name('laporan.upload');
    Route::get('/dokumen-akhir', [MahasiswaController::class, 'dokumenAkhir'])->name('dokumen_akhir');
    Route::get('/unduh-template/{jenis}', [MahasiswaController::class, 'downloadTemplate'])->name('template.download');
});

// POV 2: Dosen Pembimbing & Penguji
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dashboard');
    Route::get('/logbook', [DosenController::class, 'logbook'])->name('logbook');
    Route::post('/logbook/{logbook}/approve', [DosenController::class, 'approveLogbook'])->name('logbook.approve');
    Route::get('/seminar', [DosenController::class, 'seminar'])->name('seminar');
    Route::post('/seminar/{kp}/acc-jadwal', [DosenController::class, 'approveSeminarSchedule'])->name('seminar.acc_jadwal');
    Route::post('/seminar/{kp}/tolak-jadwal', [DosenController::class, 'rejectSeminarSchedule'])->name('seminar.tolak_jadwal');
    Route::post('/seminar/{kp}', [DosenController::class, 'submitSeminar'])->name('seminar.submit');
    Route::get('/pengesahan', [DosenController::class, 'pengesahan'])->name('pengesahan');
    Route::post('/pengesahan/{kp}', [DosenController::class, 'approvePengesahan'])->name('pengesahan.approve');
    Route::post('/pengesahan/{kp}/tolak', [DosenController::class, 'rejectRevisi'])->name('pengesahan.reject');
});

// POV 3: Pembimbing Lapangan (Mitra)
Route::middleware(['auth', 'role:mitra'])->prefix('mitra')->name('mitra.')->group(function () {
    Route::get('/dashboard', [MitraController::class, 'dashboard'])->name('dashboard');
    Route::get('/logbook', [MitraController::class, 'logbook'])->name('logbook');
    Route::post('/logbook/{logbook}/approve', [MitraController::class, 'approveLogbook'])->name('logbook.approve');
    Route::get('/nilai-lapangan', [MitraController::class, 'nilaiLapangan'])->name('nilai');
    Route::post('/seminar/{kp}/acc-jadwal', [MitraController::class, 'approveSeminarSchedule'])->name('seminar.acc_jadwal');
    Route::post('/seminar/{kp}/tolak-jadwal', [MitraController::class, 'rejectSeminarSchedule'])->name('seminar.tolak_jadwal');
    Route::post('/nilai-lapangan/{kp}', [MitraController::class, 'submitNilaiLapangan'])->name('nilai.submit');
    Route::get('/berkas-laporan', [MitraController::class, 'berkasLaporan'])->name('berkas');
    Route::post('/berkas-laporan/{kp}/acc', [MitraController::class, 'approveBerkas'])->name('berkas.acc');
});

// POV 4: Koordinator KP (Prodi)
Route::middleware(['auth', 'role:koordinator'])->prefix('koordinator')->name('koordinator.')->group(function () {
    Route::get('/dashboard', [KoordinatorController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan-masuk', [KoordinatorController::class, 'pengajuanMasuk'])->name('pengajuan');
    Route::get('/sudah-acc', [KoordinatorController::class, 'sudahAcc'])->name('acc');
    Route::get('/periksa-berkas/{kp}', [KoordinatorController::class, 'periksaBerkas'])->name('berkas.show');
    Route::post('/periksa-berkas/{kp}/acc', [KoordinatorController::class, 'approveBerkasKoordinator'])->name('berkas.acc');
    Route::post('/periksa-berkas/{kp}/kirim-email-mitra', [KoordinatorController::class, 'resendMitraInvite'])->name('mitra.resend');
    Route::get('/surat-pengantar', [KoordinatorController::class, 'suratPengantar'])->name('surat');
    Route::post('/surat-pengantar/{kp}/sign', [KoordinatorController::class, 'signSurat'])->name('surat.sign');
    Route::post('/pengajuan/{kp}/tolak', [KoordinatorController::class, 'rejectPengajuan'])->name('pengajuan.reject');
    Route::get('/berkas-template', [KoordinatorController::class, 'templates'])->name('templates');
    Route::post('/berkas-template/{template}', [KoordinatorController::class, 'updateTemplate'])->name('templates.update');
    Route::post('/pengaturan-periode', [KoordinatorController::class, 'updateSettings'])->name('settings.update');
});

// POV 5: Tata Usaha (TU) Prodi
Route::middleware(['auth', 'role:tu'])->prefix('tu')->name('tu.')->group(function () {
    Route::get('/dashboard', [TuController::class, 'dashboard'])->name('dashboard');
    Route::post('/surat/{kp}/approve', [TuController::class, 'approveSurat'])->name('surat.approve');
});
