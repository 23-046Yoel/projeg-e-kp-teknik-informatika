<?php

namespace Tests\Feature;

use App\Mail\MitraUndanganMail;
use App\Models\KpApplication;
use App\Models\KpSetting;
use App\Models\KpTemplate;
use App\Models\Logbook;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalEkpToBeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_page_and_role_guard_work(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sistem Informasi Kerja Praktik (e-KP)')
            ->assertSee('images/logo-utm.png')
            ->assertDontSee('BPMN Task');

        $mhs = User::where('identifier', '230411100046')->firstOrFail();

        $this->post('/login', [
            'login' => '230411100046',
            'password' => 'password123',
        ])->assertRedirect(route('mahasiswa.pengajuan'));

        // Mahasiswa tidak boleh mengakses rute Koordinator
        $this->actingAs($mhs)
            ->get(route('koordinator.dashboard'))
            ->assertRedirect(route('mahasiswa.pengajuan'));
    }

    public function test_koordinator_can_reject_unqualified_submission(): void
    {
        Storage::fake('public');
        $andi = User::where('identifier', '240411100099')->firstOrFail();
        $koor = User::where('role', 'koordinator')->firstOrFail();

        $fakeBukti = UploadedFile::fake()->createWithContent(
            'Transkrip_Andi.pdf',
            "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<<>>\n%%EOF"
        );

        $this->actingAs($andi)
            ->post(route('mahasiswa.pengajuan.store'), [
                'nama_instansi' => 'CV Trunodjoyo Smart Technology',
                'alamat_instansi' => 'Jl. Raya Telang No. 12',
                'email_instansi' => 'hr@trunodjoyo.co.id',
                'judul_kp' => 'Sistem Informasi Pengarsipan Surat Berbasis Web',
                'tanggal_mulai' => now()->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(60)->format('Y-m-d'),
                'bukti_sks' => $fakeBukti,
            ])
            ->assertRedirect(route('mahasiswa.pengajuan'));

        $kp = KpApplication::where('mahasiswa_id', $andi->id)->firstOrFail();
        $this->assertSame('menunggu_surat', $kp->status);

        // Koordinator melihat file bukti SKS yang diunggah di halaman Pengajuan Masuk (tanpa Catatan SIAKAD otomatis), lalu menolak dengan alasan sendiri
        $this->actingAs($koor)->get(route('koordinator.pengajuan'))
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertDontSee('Catatan SIAKAD:');
        $this->actingAs($koor)->get(route('dokumen.lampiran', [$kp, 'bukti-sks']))->assertOk();

        $this->actingAs($koor)
            ->post(route('koordinator.pengajuan.reject', $kp), [
                'catatan_koordinator' => 'Jumlah SKS pada bukti transkrip masih 72 SKS (minimal 80 SKS).',
            ])
            ->assertRedirect(route('koordinator.pengajuan'));

        $kp->refresh();
        $this->assertSame('ditolak_sks', $kp->status);
        $this->actingAs($andi)->get(route('mahasiswa.pengajuan'))
            ->assertSee('Jumlah SKS pada bukti transkrip masih 72 SKS (minimal 80 SKS).');
    }

    public function test_complete_end_to_end_to_be_workflow_across_4_povs(): void
    {
        Storage::fake('public');

        $mhs = User::where('identifier', '230411100046')->firstOrFail();
        $koor = User::where('role', 'koordinator')->firstOrFail();
        $dosen = User::where('role', 'dosen')->firstOrFail();
        $mitra = User::where('role', 'mitra')->firstOrFail();

        // 1. POV Mahasiswa: Pengajuan, Upload Bukti SKS, & Validasi SKS (>= 80)
        $fakeBuktiSks = UploadedFile::fake()->createWithContent(
            'Transkrip_Yoel.pdf',
            "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<<>>\n%%EOF"
        );

        $this->actingAs($mhs)
            ->post(route('mahasiswa.pengajuan.store'), [
                'nama_instansi' => 'CV Trunodjoyo Smart Technology',
                'alamat_instansi' => 'Jl. Raya Telang No. 12, Bangkalan',
                'email_instansi' => 'hr@trunodjoyo.co.id',
                'judul_kp' => 'Implementasi Sistem Informasi Monitoring dan Pembayaran UKT',
                'tanggal_mulai' => now()->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(60)->format('Y-m-d'),
                'bukti_sks' => $fakeBuktiSks,
            ])
            ->assertRedirect(route('mahasiswa.pengajuan'));

        $kp = KpApplication::where('mahasiswa_id', $mhs->id)->firstOrFail();
        $this->assertSame('menunggu_surat', $kp->status);
        $this->assertSame('Transkrip_Yoel.pdf', $kp->bukti_sks_nama);

        // Sebelum disetujui Koordinator, berkas KP & template laporan belum boleh diunduh
        $this->actingAs($mhs)->get(route('mahasiswa.template.download', 'berkas-kp'))->assertForbidden();
        $this->actingAs($mhs)->get(route('mahasiswa.template.download', 'template-laporan'))->assertForbidden();

        // 2. POV Koordinator KP: Lihat di Pengajuan Masuk, buka lampiran, ketik catatan, lalu ACC (pindah ke Sudah Di-ACC)
        $this->actingAs($koor)->get(route('koordinator.pengajuan'))->assertOk()->assertSee('Yoel Flemming')->assertDontSee('Catatan SIAKAD:');
        $this->actingAs($koor)->get(route('dokumen.lampiran', [$kp, 'bukti-sks']))->assertOk();

        $this->actingAs($koor)
            ->post(route('koordinator.surat.sign', $kp), [
                'catatan_koordinator' => 'Bukti SKS 104 SKS dan surat mitra valid, silakan mulai KP.',
            ])
            ->assertRedirect(route('koordinator.acc'));

        $this->actingAs($koor)->get(route('koordinator.acc'))->assertOk()->assertSee('Yoel Flemming');
        $this->actingAs($mhs)->get(route('mahasiswa.pengajuan'))->assertSee('Bukti SKS 104 SKS dan surat mitra valid, silakan mulai KP.');

        $kp->refresh();
        $this->assertSame('pelaksanaan', $kp->status);
        $this->assertNotNull($kp->surat_pengantar_qr);
        $this->assertNotNull($kp->email_mitra_dispatched_at);

        // Setelah disetujui Koordinator, link download Berkas KP & Template Laporan langsung bisa diunduh
        $this->actingAs($mhs)
            ->get(route('mahasiswa.template.download', 'berkas-kp'))
            ->assertOk()
            ->assertDownload('00_SEMUA_BERKAS_KP_LENGKAP_KOSONG (KP-3a sd KP-8).docx');

        $this->actingAs($mhs)
            ->get(route('mahasiswa.template.download', 'template-laporan'))
            ->assertOk()
            ->assertDownload('TEMPLATE_RESMI_LAPORAN_KERJA_PRAKTIK_TI_UTM.docx');

        // 3. POV Mahasiswa: Isi 2 e-Logbook Mingguan
        foreach ([1, 2] as $minggu) {
            $this->actingAs($mhs)
                ->post(route('mahasiswa.logbook.store'), [
                    'minggu_ke' => $minggu,
                    'tanggal' => now()->format('Y-m-d'),
                    'judul_kegiatan' => "Bimbingan Minggu {$minggu}",
                    'uraian' => "Implementasi modul dan pembahasan progres minggu {$minggu}.",
                ])
                ->assertRedirect(route('mahasiswa.logbook'));
        }

        $logbooks = Logbook::where('kp_application_id', $kp->id)->get();
        $this->assertCount(2, $logbooks);

        // 4. POV Mitra: e-Approve Logbook & Input Nilai Lapangan (KP-6a)
        foreach ($logbooks as $lb) {
            $this->actingAs($mitra)
                ->post(route('mitra.logbook.approve', $lb), ['catatan_mitra' => 'Bagus'])
                ->assertRedirect(route('mitra.logbook'));
        }

        $this->actingAs($mitra)
            ->post(route('mitra.nilai.submit', $kp), [
                'disiplin' => 90,
                'teknis' => 90,
                'kerjasama' => 90,
                'tanggung_jawab' => 90,
            ])
            ->assertRedirect(route('mitra.nilai'));

        // 5. POV Dosen: e-Approve Logbook -> Otomatis Trigger Auto-Schedule Seminar
        foreach ($logbooks as $lb) {
            $this->actingAs($dosen)
                ->post(route('dosen.logbook.approve', $lb), ['catatan_dosen' => 'ACC'])
                ->assertRedirect(route('dosen.logbook'));
        }

        $kp->refresh();
        $this->assertSame('seminar_terjadwal', $kp->status);
        $this->assertNotNull($kp->jadwal_seminar_at);

        // 6. POV Dosen Penguji: Input Nilai Seminar (KP-6b) + e-Sign Berita Acara (KP-5)
        $this->actingAs($dosen)
            ->post(route('dosen.seminar.submit', $kp), [
                'materi' => 88,
                'sistematika' => 86,
                'presentasi' => 90,
                'tanya_jawab' => 88,
                'catatan_revisi' => 'Perbaiki gambar arsitektur sistem di Bab III.',
            ])
            ->assertRedirect(route('dosen.seminar'));

        $kp->refresh();
        $this->assertSame('menunggu_revisi', $kp->status);
        $this->assertNotNull($kp->berita_acara_qr);

        // 7. POV Mahasiswa: Upload Laporan Revisi Final (One-Stop)
        $fakePdf = UploadedFile::fake()->createWithContent(
            'Laporan_Final_Yoel.pdf',
            "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<<>>\n%%EOF"
        );

        $res = $this->actingAs($mhs)
            ->post(route('mahasiswa.laporan.upload'), [
                'laporan_final' => $fakePdf,
            ]);
        $res->assertSessionHasNoErrors();
        $res->assertRedirect(route('mahasiswa.seminar_revisi'));

        $kp->refresh();
        $this->assertSame('menunggu_pengesahan', $kp->status);
        $this->assertDatabaseHas('automation_logs', [
            'kp_application_id' => $kp->id,
            'kode_task' => 'Pengingat Kelengkapan',
        ]);

        // 7b. Gateway "Revisi Disetujui?" = Tidak -> Dosen kembalikan naskah untuk revisi ulang
        $this->actingAs($dosen)
            ->post(route('dosen.pengesahan.reject', $kp), [
                'catatan_revisi' => 'Lampiran daftar pustaka dan diagram BPMN belum terbaca jelas.',
            ])
            ->assertRedirect(route('dosen.pengesahan'));

        $kp->refresh();
        $this->assertSame('menunggu_revisi', $kp->status);
        $this->actingAs($mhs)->get(route('mahasiswa.seminar_revisi'))
            ->assertOk()
            ->assertSee('Revisi Laporan Dikembalikan oleh Dosen Pembimbing:')
            ->assertSee('Lampiran daftar pustaka dan diagram BPMN belum terbaca jelas.');
        $this->actingAs($mhs)->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('Laporan Revisi Dikembalikan Dosen:');

        // 7c. Mahasiswa unggah ulang laporan perbaikan (Revisi Final v2)
        $fakePdfV2 = UploadedFile::fake()->createWithContent('Laporan_Final_Yoel_v2.pdf', '%PDF-1.4 %%EOF');
        $this->actingAs($mhs)
            ->post(route('mahasiswa.laporan.upload'), ['laporan_final' => $fakePdfV2])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('mahasiswa.seminar_revisi'));

        $kp->refresh();
        $this->assertSame('menunggu_pengesahan', $kp->status);
        $this->assertSame('Laporan_Final_Yoel_v2.pdf', $kp->laporan_final_nama);

        // 8. POV Dosen Pembimbing: Revisi Disetujui -> 1-Click e-Sign Pengesahan -> Auto-Packaging e-Dossier & Push SIAKAD
        $this->actingAs($dosen)
            ->post(route('dosen.pengesahan.approve', $kp))
            ->assertRedirect(route('dosen.pengesahan'));

        $kp->refresh();
        $this->assertSame('selesai', $kp->status);
        $this->assertNotNull($kp->edossier_kode);
        $this->assertNotNull($kp->siakad_pushed_at);
        $this->assertNotNull($kp->kuitansi_nomor);
        $this->assertSame('A', $kp->nilai_akhir_huruf);

        // 9. Cek Preview Dokumen & Verifikasi QR Publik
        $this->actingAs($mhs)->get(route('dokumen.surat_pengantar', $kp))->assertOk();
        $this->actingAs($mhs)->get(route('dokumen.berita_acara', $kp))->assertOk();
        $this->actingAs($mhs)->get(route('dokumen.edossier', $kp))->assertOk();
        $this->actingAs($mhs)->get(route('dokumen.kuitansi', $kp))->assertOk();

        $this->get(route('verifikasi.qr', $kp->edossier_qr))
            ->assertOk()
            ->assertSee('DOKUMEN VALID')
            ->assertSee($kp->edossier_kode);

        $this->get(route('verifikasi.qr', 'QR-TIDAK-ADA'))
            ->assertOk()
            ->assertSee('tidak ditemukan');

        // Cek QR Dokumen dari dalam portal (semua role melihat daftar QR terkait & tombol buka dokumen)
        $this->actingAs($mhs)->get(route('verifikasi.qr'))
            ->assertOk()
            ->assertSee('Daftar Kode QR Dokumen Terkait Akun Anda')
            ->assertSee($kp->surat_pengantar_qr)
            ->assertSee($kp->kuitansi_qr)
            ->assertDontSee('BPMN Task');

        $this->actingAs($koor)->get(route('verifikasi.qr', $kp->surat_pengantar_qr))
            ->assertOk()
            ->assertSee('DOKUMEN VALID')
            ->assertSee('Buka &amp; Cetak Dokumen Asli', false);
    }

    public function test_all_4_pov_pages_render_without_errors(): void
    {
        $mhs = User::where('identifier', '220411100012')->firstOrFail(); // Siti Aisyah (selesai)
        $dosen = User::where('role', 'dosen')->firstOrFail();
        $mitra = User::where('role', 'mitra')->firstOrFail();
        $koor = User::where('role', 'koordinator')->firstOrFail();

        foreach (['mahasiswa.dashboard', 'mahasiswa.pengajuan', 'mahasiswa.logbook', 'mahasiswa.seminar_revisi', 'mahasiswa.dokumen_akhir'] as $r) {
            $this->actingAs($mhs)->get(route($r))->assertOk()->assertSee('images/logo-utm.png')->assertDontSee('BPMN Task');
        }
        foreach (['dosen.dashboard', 'dosen.logbook', 'dosen.seminar', 'dosen.pengesahan'] as $r) {
            $this->actingAs($dosen)->get(route($r))->assertOk()->assertSee('images/logo-utm.png')->assertDontSee('BPMN Task');
        }
        foreach (['mitra.dashboard', 'mitra.logbook', 'mitra.nilai', 'mitra.berkas'] as $r) {
            $this->actingAs($mitra)->get(route($r))->assertOk()->assertSee('images/logo-utm.png')->assertDontSee('BPMN Task');
        }
        foreach (['koordinator.dashboard', 'koordinator.pengajuan', 'koordinator.acc', 'koordinator.templates'] as $r) {
            $this->actingAs($koor)->get(route($r))->assertOk()->assertSee('images/logo-utm.png')->assertDontSee('BPMN Task');
        }
        $kpSiti = KpApplication::where('mahasiswa_id', $mhs->id)->firstOrFail();
        $this->actingAs($koor)->get(route('koordinator.berkas.show', $kpSiti))->assertOk()->assertSee('Siti Aisyah');
    }

    public function test_only_koordinator_can_update_templates_and_periode(): void
    {
        Storage::fake('local');

        $mhs = User::where('identifier', '220411100012')->firstOrFail(); // Siti Aisyah (status selesai)
        $dosen = User::where('role', 'dosen')->firstOrFail();
        $mitra = User::where('role', 'mitra')->firstOrFail();
        $koor = User::where('role', 'koordinator')->firstOrFail();

        $tpl = KpTemplate::where('slug', 'template-laporan')->firstOrFail();

        // Selain Koordinator dilarang masuk halaman kelola template
        $this->actingAs($mhs)->get(route('koordinator.templates'))->assertRedirect(route('mahasiswa.dashboard'));
        $this->actingAs($dosen)->get(route('koordinator.templates'))->assertRedirect(route('dosen.dashboard'));
        $this->actingAs($mitra)->get(route('koordinator.templates'))->assertRedirect(route('mitra.dashboard'));

        // Koordinator memperbarui periode & mengunggah template baru
        $this->actingAs($koor)
            ->post(route('koordinator.settings.update'), [
                'periode_aktif' => 'Semester Genap 2026/2027',
                'batas_pengumpulan' => '15 Mei 2027, Pukul 16.00 WIB',
            ])
            ->assertRedirect(route('koordinator.templates'));

        $this->assertSame('Semester Genap 2026/2027', KpSetting::getValue('periode_aktif'));

        $newDoc = UploadedFile::fake()->createWithContent(
            'TEMPLATE_LAPORAN_KP_2027_REVISI.pdf',
            "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<<>>\n%%EOF"
        );

        $this->actingAs($koor)
            ->post(route('koordinator.templates.update', $tpl), [
                'judul' => 'Template Resmi Laporan KP 2027',
                'deskripsi' => 'Versi terbaru disahkan Koordinator KP.',
                'file' => $newDoc,
            ])
            ->assertRedirect(route('koordinator.templates'));

        $tpl->refresh();
        $this->assertSame('TEMPLATE_LAPORAN_KP_2027_REVISI.pdf', $tpl->file_name);
        $this->assertSame($koor->id, $tpl->updated_by);

        // Mahasiswa yang sudah disetujui langsung mengunduh file versi terbaru
        $this->actingAs($mhs)
            ->get(route('mahasiswa.template.download', 'template-laporan'))
            ->assertOk()
            ->assertDownload('TEMPLATE_LAPORAN_KP_2027_REVISI.pdf');
    }

    public function test_3_pov_can_preview_download_and_review_uploaded_files_on_student_dashboard(): void
    {
        Storage::fake('public');

        $mhs = User::where('identifier', '230411100046')->firstOrFail(); // Yoel Flemming
        $dosen = User::where('role', 'dosen')->firstOrFail();
        $mitra = User::where('role', 'mitra')->firstOrFail();
        $koor = User::where('role', 'koordinator')->firstOrFail();

        $fakePdf = UploadedFile::fake()->createWithContent(
            'dokumen_valid.pdf',
            "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<<>>\n%%EOF"
        );

        // Mahasiswa mengajukan KP lalu Koordinator ACC agar masuk masa pelaksanaan
        $this->actingAs($mhs)->post(route('mahasiswa.pengajuan.store'), [
            'judul_kp' => 'Sistem Audit Berkas KP',
            'nama_instansi' => 'PT Uji Berkas Nusantara',
            'email_instansi' => 'hr@ujiberkas.co.id',
            'alamat_instansi' => 'Surabaya',
            'tanggal_mulai' => '2026-10-01',
            'tanggal_selesai' => '2026-12-01',
            'bukti_sks' => $fakePdf,
            'surat_konfirmasi' => $fakePdf,
        ])->assertRedirect(route('mahasiswa.pengajuan'));

        // Sebelum ACC Koordinator, akun Mitra baru (hr@ujiberkas.co.id) belum dibuat secara sepihak
        $this->assertDatabaseMissing('users', ['email' => 'hr@ujiberkas.co.id']);

        $kp = KpApplication::where('mahasiswa_id', $mhs->id)->firstOrFail();
        $this->actingAs($koor)->post(route('koordinator.surat.sign', $kp), [
            'catatan_koordinator' => 'ACC mulai pelaksanaan KP.',
        ])->assertRedirect(route('koordinator.acc'));

        // Sesudah ACC Koordinator: pratinjau email mitra tampil & kode undangan terbit, tetapi user Mitra BELUM dibuat otomatis
        $this->actingAs($koor)->get(route('koordinator.acc'))->assertOk()->assertSee('Menunggu Aktivasi Mitra');

        $kp->refresh();
        $this->assertNull($kp->mitra_id);
        $this->assertDatabaseMissing('users', ['email' => 'hr@ujiberkas.co.id']);
        $this->assertNotNull($kp->mitra_invite_token);
        $this->assertNotNull($kp->mitra_invite_code);
        $this->assertNull($kp->mitra_activated_at);

        // Mitra perusahaan lain (Budi Santoso - CV Trunodjoyo) TIDAK boleh mengintip berkas PT Uji Berkas Nusantara
        $this->actingAs($mitra)->get(route('dokumen.lampiran', [$kp, 'bukti-sks']))->assertForbidden();

        // Pembimbing Mitra membuka Magic Link undangan, mengisi nama & password baru -> langsung masuk dashboard Mitra
        $this->post('/logout');
        $this->get(route('mitra.aktivasi', $kp->mitra_invite_token))
            ->assertOk()
            ->assertSee('hr@ujiberkas.co.id')
            ->assertSee($kp->surat_pengantar_nomor);

        $this->post(route('mitra.aktivasi.post', $kp->mitra_invite_token), [
            'nama_pembimbing' => 'Ir. Hendra Wijaya',
            'password' => 'rahasiamitra123',
            'password_confirmation' => 'rahasiamitra123',
        ])->assertRedirect(route('mitra.dashboard'));

        $kp->refresh();
        $this->assertNotNull($kp->mitra_activated_at);
        $mitra = $kp->mitra->fresh();
        $this->assertSame('Ir. Hendra Wijaya', $mitra->name);

        // Tautan aktivasi sekali pakai tidak bisa dipakai ulang untuk menimpa password setelah aktif
        $this->post('/logout');
        $this->post(route('mitra.aktivasi.post', $kp->mitra_invite_token), [
            'nama_pembimbing' => 'Peretas',
            'password' => 'hacked123',
            'password_confirmation' => 'hacked123',
        ])->assertRedirect(route('login'));

        // Kunjungan berikutnya: login biasa memakai Email Mitra + Password yang baru dibuat
        $this->post('/login', [
            'login' => 'hr@ujiberkas.co.id',
            'password' => 'rahasiamitra123',
        ])->assertRedirect(route('mitra.dashboard'));

        // Mahasiswa unggah logbook dengan lampiran, berkas KP-3a..KP-8, dan draft laporan KP saat pelaksanaan
        $this->actingAs($mhs)->post(route('mahasiswa.logbook.store'), [
            'minggu_ke' => 1,
            'tanggal' => '2026-10-08',
            'judul_kegiatan' => 'Observasi Sistem Berjalan',
            'uraian' => 'Dokumentasi kebutuhan modul.',
            'lampiran' => UploadedFile::fake()->createWithContent('Logbook_M1.pdf', "%PDF-1.4\n%%EOF"),
        ])->assertRedirect(route('mahasiswa.logbook'));

        $logbook = Logbook::where('kp_application_id', $kp->id)->firstOrFail();

        $this->actingAs($mhs)->post(route('mahasiswa.berkas.upload'), [
            'berkas_kp' => UploadedFile::fake()->createWithContent('Berkas_KP_3a_8_Yoel.pdf', "%PDF-1.4\n%%EOF"),
        ])->assertRedirect(route('mahasiswa.seminar_revisi'));

        $this->actingAs($mhs)->post(route('mahasiswa.laporan.upload'), [
            'laporan_final' => UploadedFile::fake()->createWithContent('Draft_Laporan_Yoel.pdf', "%PDF-1.4\n%%EOF"),
        ])->assertRedirect(route('mahasiswa.seminar_revisi'));

        $kp->refresh();
        $this->assertSame('pelaksanaan', $kp->status);

        // Semua 3 POV peninjau dapat Preview (inline) & Download seluruh lampiran + logbook
        foreach ([$dosen, $mitra, $koor] as $reviewer) {
            foreach (['bukti-sks', 'surat-mitra', 'berkas-kp', 'laporan-final'] as $jenis) {
                $this->actingAs($reviewer)->get(route('dokumen.lampiran', [$kp, $jenis]))->assertOk();
                $this->actingAs($reviewer)->get(route('dokumen.lampiran', [$kp, $jenis, 'mode' => 'download']))
                    ->assertOk()
                    ->assertHeader('content-disposition');
            }

            $this->actingAs($reviewer)->get(route('dokumen.logbook_file', $logbook))->assertOk();
            $this->actingAs($reviewer)->get(route('dokumen.logbook_file', [$logbook, 'mode' => 'download']))
                ->assertOk()
                ->assertDownload('Logbook_M1.pdf');
        }

        // Dosen melihat daftar berkas pada halaman pengesahan & logbook
        $this->actingAs($dosen)->get(route('dosen.logbook'))->assertOk()->assertSee('Logbook_M1.pdf');
        $this->actingAs($dosen)->get(route('dosen.pengesahan'))->assertOk()
            ->assertSee('Berkas_KP_3a_8_Yoel.pdf')
            ->assertSee('Draft_Laporan_Yoel.pdf');

        // Mitra memeriksa berkas & memberi catatan persetujuan
        $this->actingAs($mitra)->get(route('mitra.logbook'))->assertOk()->assertSee('Logbook_M1.pdf');
        $this->actingAs($mitra)->get(route('mitra.berkas'))->assertOk()->assertSee('Berkas_KP_3a_8_Yoel.pdf');
        $this->actingAs($mitra)->post(route('mitra.berkas.acc', $kp), [
            'catatan_berkas_mitra' => 'Berkas KP-3a s.d. KP-8 sesuai prosedur mitra.',
        ])->assertRedirect(route('mitra.berkas'));

        // Koordinator memeriksa berkas & memberi catatan persetujuan
        $this->actingAs($koor)->get(route('koordinator.berkas.show', $kp))->assertOk()->assertSee('Draft_Laporan_Yoel.pdf');
        $this->actingAs($koor)->post(route('koordinator.berkas.acc', $kp), [
            'catatan_berkas_koordinator' => 'Kelengkapan dokumen KP dan draft laporan valid.',
        ])->assertRedirect(route('koordinator.berkas.show', $kp));

        // Mahasiswa melihat hasil upload dan catatan 3 POV di dashboard
        $this->actingAs($mhs)->get(route('mahasiswa.dashboard'))->assertOk()
            ->assertSee('Berkas_KP_3a_8_Yoel.pdf')
            ->assertSee('Draft_Laporan_Yoel.pdf')
            ->assertSee('Berkas KP-3a s.d. KP-8 sesuai prosedur mitra.')
            ->assertSee('Kelengkapan dokumen KP dan draft laporan valid.');
    }

    public function test_mitra_onboarding_via_magic_link_and_email_login_workflow(): void
    {
        Storage::fake('public');
        Mail::fake();

        $mhs = User::where('identifier', '230411100046')->firstOrFail(); // Yoel Flemming
        $koor = User::where('role', 'koordinator')->firstOrFail();

        // 1. Sebelum ACC, email mitra baru belum punya akun
        $this->assertNull(User::where('email', 'mentor@sinarinovasi.co.id')->first());

        $this->actingAs($mhs)->post(route('mahasiswa.pengajuan.store'), [
            'nama_instansi' => 'PT Sinar Inovasi Digital',
            'alamat_instansi' => 'Jl. Ahmad Yani No. 88, Surabaya',
            'email_instansi' => 'mentor@sinarinovasi.co.id',
            'nama_pembimbing_mitra' => 'Rizky Pratama',
            'judul_kp' => 'Pengembangan Portal Layanan Pelanggan Berbasis Laravel',
            'tanggal_mulai' => '2026-10-01',
            'tanggal_selesai' => '2026-12-01',
            'bukti_sks' => UploadedFile::fake()->createWithContent('KHS_Yoel.pdf', '%PDF-1.4 %%EOF'),
        ])->assertRedirect(route('mahasiswa.pengajuan'));

        $kp = KpApplication::where('mahasiswa_id', $mhs->id)->firstOrFail();
        $this->assertNull($kp->mitra_id);
        $this->assertNull(User::where('email', 'mentor@sinarinovasi.co.id')->first());

        // 2. Koordinator ACC -> Terbit link undangan & pratinjau email, tetapi akun Mitra BELUM dibuat otomatis sebelum pembimbing daftar
        $resAcc = $this->actingAs($koor)->followingRedirects()->post(route('koordinator.surat.sign', $kp), [
            'catatan_koordinator' => 'Syarat SKS lengkap, surat dan kode pendaftaran Mitra diterbitkan.',
        ]);
        $resAcc->assertOk()
            ->assertSee('Pratinjau Email Terkirim ke Mitra')
            ->assertSee('mentor@sinarinovasi.co.id');

        $kp->refresh();
        $this->assertNull($kp->mitra_id);
        $this->assertDatabaseMissing('users', ['email' => 'mentor@sinarinovasi.co.id']);
        $this->assertNotNull($kp->mitra_invite_token);
        $this->assertNotNull($kp->mitra_invite_code);
        $this->assertNull($kp->mitra_activated_at);

        Mail::assertSent(MitraUndanganMail::class, function (MitraUndanganMail $mail) use ($kp) {
            $html = $mail->render();

            return $mail->hasTo('mentor@sinarinovasi.co.id')
                && str_contains($html, route('mitra.aktivasi', $kp->mitra_invite_token))
                && str_contains($html, $kp->mitra_invite_code);
        });

        // Koordinator juga bisa klik Kirim Ulang Email ke Gmail Mitra
        $this->actingAs($koor)
            ->from(route('koordinator.berkas.show', $kp))
            ->post(route('koordinator.mitra.resend', $kp))
            ->assertRedirect(route('koordinator.berkas.show', $kp))
            ->assertSessionHas('success');

        Mail::assertSent(MitraUndanganMail::class, 2);

        $this->actingAs($koor)->get(route('koordinator.berkas.show', $kp))
            ->assertOk()
            ->assertSee('Kirim Email ke Gmail Mitra')
            ->assertSee($kp->mitra_invite_code);
        $this->actingAs($koor)->get(route('dokumen.surat_pengantar', $kp))
            ->assertOk()
            ->assertSee($kp->mitra_invite_code);

        // 3. Pembimbing Mitra membuka Magic Link & mengaktifkan akun (set nama + password sendiri)
        $this->post(route('logout'));

        $this->get(route('mitra.aktivasi', $kp->mitra_invite_token))
            ->assertOk()
            ->assertSee('PT Sinar Inovasi Digital')
            ->assertSee('Yoel Flemming')
            ->assertSee('mentor@sinarinovasi.co.id');

        $this->post(route('mitra.aktivasi.post', $kp->mitra_invite_token), [
            'nama_pembimbing' => 'Rizky Pratama, M.Kom.',
            'password' => 'rahasiamitra',
            'password_confirmation' => 'rahasiamitra',
        ])->assertRedirect(route('mitra.dashboard'));

        $kp->refresh();
        $this->assertNotNull($kp->mitra_activated_at);
        $this->assertSame('Rizky Pratama, M.Kom.', $kp->mitra->name);

        $this->get(route('mitra.dashboard'))
            ->assertOk()
            ->assertSee('Yoel Flemming')
            ->assertDontSee('Bima Sakti');

        // Link aktivasi satu kali pakai: kunjungan ulang diarahkan ke login agar akun tetap aman
        $this->post(route('logout'));
        $this->post(route('mitra.aktivasi.post', $kp->mitra_invite_token), [
            'nama_pembimbing' => 'Peretas',
            'password' => 'hacker123',
            'password_confirmation' => 'hacker123',
        ])->assertRedirect(route('login'));

        // 4. Kunjungan berikutnya login normal memakai Email Perusahaan + Password baru
        $this->post(route('login.post'), [
            'login' => 'mentor@sinarinovasi.co.id',
            'password' => 'rahasiamitra',
        ])->assertRedirect(route('mitra.dashboard'));
    }

    public function test_mitra_can_activate_manually_using_email_and_surat_code(): void
    {
        Storage::fake('public');

        $mhs = User::where('identifier', '230411100046')->firstOrFail();
        $koor = User::where('role', 'koordinator')->firstOrFail();

        $this->actingAs($mhs)->post(route('mahasiswa.pengajuan.store'), [
            'nama_instansi' => 'PT Mandiri Tech',
            'alamat_instansi' => 'Jl. Basuki Rahmat No. 5, Malang',
            'email_instansi' => 'hrd@mandiri-tech.co.id',
            'judul_kp' => 'Otomasi Monitoring Server Berbasis Web',
            'tanggal_mulai' => '2026-10-01',
            'tanggal_selesai' => '2026-12-01',
            'bukti_sks' => UploadedFile::fake()->createWithContent('KHS_Yoel.pdf', '%PDF-1.4 %%EOF'),
        ])->assertRedirect(route('mahasiswa.pengajuan'));

        $kp = KpApplication::where('mahasiswa_id', $mhs->id)->firstOrFail();
        $this->actingAs($koor)->post(route('koordinator.surat.sign', $kp), [
            'catatan_koordinator' => 'ACC pengajuan PT Mandiri Tech.',
        ])->assertRedirect(route('koordinator.acc'));

        $kp->refresh();
        $this->post(route('logout'));

        // Halaman aktivasi manual di menu Login
        $this->get(route('mitra.aktivasi'))->assertOk()->assertSee('Aktivasi Akun Pembimbing Mitra');

        // Kode salah ditolak
        $this->post(route('mitra.aktivasi.post'), [
            'email_instansi' => 'hrd@mandiri-tech.co.id',
            'kode_akses' => 'KODE-SALAH',
            'nama_pembimbing' => 'Surya Saputra',
            'password' => 'sandimitra99',
            'password_confirmation' => 'sandimitra99',
        ])->assertSessionHasErrors('kode_akses');

        // Nomor surat pengantar valid mengaktifkan akun Mitra & langsung masuk dashboard
        $this->post(route('mitra.aktivasi.post'), [
            'email_instansi' => 'hrd@mandiri-tech.co.id',
            'kode_akses' => $kp->surat_pengantar_nomor,
            'nama_pembimbing' => 'Surya Saputra',
            'password' => 'sandimitra99',
            'password_confirmation' => 'sandimitra99',
        ])->assertRedirect(route('mitra.dashboard'));

        $kp->refresh();
        $this->assertNotNull($kp->mitra_activated_at);
        $this->assertSame('Surya Saputra', $kp->mitra->name);
    }

    public function test_dosen_can_submit_seminar_lulus_tanpa_revisi_directly_to_pengesahan(): void
    {
        Storage::fake('public');

        $mhs = User::where('identifier', '230411100046')->firstOrFail();
        $koor = User::where('role', 'koordinator')->firstOrFail();
        $dosen = User::where('role', 'dosen')->firstOrFail();

        $this->actingAs($mhs)->post(route('mahasiswa.pengajuan.store'), [
            'nama_instansi' => 'CV Trunodjoyo Smart Technology',
            'alamat_instansi' => 'Bangkalan',
            'email_instansi' => 'hr@trunodjoyo.co.id',
            'judul_kp' => 'Implementasi Layanan KP Tanpa Revisi',
            'tanggal_mulai' => '2026-10-01',
            'tanggal_selesai' => '2026-12-01',
            'bukti_sks' => UploadedFile::fake()->createWithContent('KHS.pdf', '%PDF-1.4 %%EOF'),
        ])->assertRedirect(route('mahasiswa.pengajuan'));

        $kp = KpApplication::where('mahasiswa_id', $mhs->id)->firstOrFail();
        $this->actingAs($koor)->post(route('koordinator.surat.sign', $kp), [])->assertRedirect(route('koordinator.acc'));

        // Mahasiswa sudah mengunggah laporan KP sebelum seminar
        $this->actingAs($mhs)->post(route('mahasiswa.laporan.upload'), [
            'laporan_final' => UploadedFile::fake()->createWithContent('Laporan_KP_Siap.pdf', '%PDF-1.4 %%EOF'),
        ])->assertRedirect(route('mahasiswa.seminar_revisi'));

        $kp->refresh();
        $kp->update(['status' => 'seminar_terjadwal', 'jadwal_seminar_at' => now()]);

        // Dosen memilih Lulus Tanpa Revisi (ada_revisi = 0, catatan_revisi kosong) -> langsung menunggu_pengesahan
        $this->actingAs($dosen)->post(route('dosen.seminar.submit', $kp), [
            'materi' => 92,
            'sistematika' => 90,
            'presentasi' => 94,
            'tanya_jawab' => 90,
            'ada_revisi' => '0',
            'catatan_revisi' => '',
        ])->assertRedirect(route('dosen.seminar'));

        $kp->refresh();
        $this->assertSame('menunggu_pengesahan', $kp->status);
        $this->assertSame('Lulus seminar tanpa revisi.', $kp->catatan_revisi);
    }
}
