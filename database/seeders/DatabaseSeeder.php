<?php

namespace Database\Seeders;

use App\Models\AutomationLog;
use App\Models\KpApplication;
use App\Models\KpSetting;
use App\Models\KpTemplate;
use App\Models\Logbook;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        $koor = User::create([
            'name' => 'Dwi Kuswanto, S.Pd., M.T.',
            'email' => 'dwi.koor@trunojoyo.ac.id',
            'identifier' => '198203152008121002',
            'role' => 'koordinator',
            'prodi' => 'S-1 Teknik Informatika',
            'password' => $password,
        ]);

        $dosen = User::create([
            'name' => 'Prof. Dr. Rima Tri Wahyuningrum, S.T., M.T.',
            'email' => 'rima.dosen@trunojoyo.ac.id',
            'identifier' => '197805122005012001',
            'role' => 'dosen',
            'prodi' => 'S-1 Teknik Informatika',
            'password' => $password,
        ]);

        $mitra = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@trunodjoyo.co.id',
            'identifier' => 'MITRA-TRUNO-01',
            'role' => 'mitra',
            'instansi' => 'CV Trunodjoyo Smart Technology',
            'prodi' => 'Mitra Industri',
            'password' => $password,
        ]);

        // Mahasiswa 1: Siap mulai dari langkah pertama saat demo
        User::create([
            'name' => 'Yoel Flemming',
            'email' => '230411100046@student.trunojoyo.ac.id',
            'identifier' => '230411100046',
            'role' => 'mahasiswa',
            'sks' => 104,
            'status_akademik' => 'Aktif',
            'prodi' => 'S-1 Teknik Informatika',
            'password' => $password,
        ]);

        // Mahasiswa 2: Uji cabang Auto-Reject SKS < 80
        User::create([
            'name' => 'Andi Pratama',
            'email' => '240411100099@student.trunojoyo.ac.id',
            'identifier' => '240411100099',
            'role' => 'mahasiswa',
            'sks' => 72,
            'status_akademik' => 'Aktif',
            'prodi' => 'S-1 Teknik Informatika',
            'password' => $password,
        ]);

        // Mahasiswa 3: Sedang tahap Pelaksanaan & e-Logbook (ada antrean untuk Dosen & Mitra)
        $bima = User::create([
            'name' => 'Bima Sakti',
            'email' => '220411100058@student.trunojoyo.ac.id',
            'identifier' => '220411100058',
            'role' => 'mahasiswa',
            'sks' => 98,
            'status_akademik' => 'Aktif',
            'prodi' => 'S-1 Teknik Informatika',
            'password' => $password,
        ]);

        $kpBima = KpApplication::create([
            'mahasiswa_id' => $bima->id,
            'dosen_id' => $dosen->id,
            'mitra_id' => $mitra->id,
            'koordinator_id' => $koor->id,
            'nama_instansi' => 'CV Trunodjoyo Smart Technology',
            'alamat_instansi' => 'Jl. Raya Telang No. 12, Bangkalan',
            'email_instansi' => 'hr@trunodjoyo.co.id',
            'nama_pembimbing_mitra' => 'Budi Santoso',
            'judul_kp' => 'Rancang Bangun Sistem Informasi Inventaris Gudang Berbasis Web',
            'tanggal_mulai' => now()->subDays(20),
            'tanggal_selesai' => now()->addDays(40),
            'surat_konfirmasi_nama' => 'surat_penerimaan_bima.pdf',
            'status' => 'pelaksanaan',
            'sks_tervalidasi' => 98,
            'catatan_validasi' => 'Auto-Validasi API SIAKAD berhasil: 98 SKS (>= 80 SKS) & status Aktif.',
            'surat_pengantar_nomor' => 'B/118/UN46.3.4/KP/2026',
            'surat_pengantar_qr' => 'QR-SP-BIMA0058-1',
            'surat_pengantar_signed_at' => now()->subDays(19),
            'email_mitra_dispatched_at' => now()->subDays(19),
            'mitra_invite_token' => 'INV-BIMA-TRUNO-0058',
            'mitra_invite_code' => 'MTR-BIMA58',
            'mitra_activated_at' => now()->subDays(19),
        ]);

        Logbook::create([
            'kp_application_id' => $kpBima->id,
            'minggu_ke' => 1,
            'tanggal' => now()->subDays(14),
            'judul_kegiatan' => 'Analisis Kebutuhan & Desain ERD Inventaris',
            'uraian' => 'Wawancara tim gudang CV Trunodjoyo dan menyusun struktur tabel barang masuk/keluar.',
            'approved_dosen_at' => now()->subDays(12),
            'approved_mitra_at' => now()->subDays(13),
            'catatan_dosen' => 'Struktur relasi tabel sudah rapi.',
            'catatan_mitra' => 'Sesuai SOP gudang perusahaan.',
        ]);

        Logbook::create([
            'kp_application_id' => $kpBima->id,
            'minggu_ke' => 2,
            'tanggal' => now()->subDays(5),
            'judul_kegiatan' => 'Implementasi Modul Stok & Barcode',
            'uraian' => 'Membangun halaman input barang masuk dan cetak label stok menggunakan Laravel.',
        ]);

        // Mahasiswa 4: Contoh Selesai 100% (e-Dossier, Auto-Push SIAKAD, e-Kuitansi KP-7)
        $aisyah = User::create([
            'name' => 'Siti Aisyah',
            'email' => '220411100012@student.trunojoyo.ac.id',
            'identifier' => '220411100012',
            'role' => 'mahasiswa',
            'sks' => 112,
            'status_akademik' => 'Aktif',
            'prodi' => 'S-1 Teknik Informatika',
            'password' => $password,
        ]);

        $kpAisyah = KpApplication::create([
            'mahasiswa_id' => $aisyah->id,
            'dosen_id' => $dosen->id,
            'mitra_id' => $mitra->id,
            'koordinator_id' => $koor->id,
            'nama_instansi' => 'CV Trunodjoyo Smart Technology',
            'alamat_instansi' => 'Jl. Raya Telang No. 12, Bangkalan',
            'email_instansi' => 'hr@trunodjoyo.co.id',
            'judul_kp' => 'Dashboard Monitoring Kehadiran & Kinerja Pegawai Berbasis QR',
            'tanggal_mulai' => now()->subDays(75),
            'tanggal_selesai' => now()->subDays(15),
            'surat_konfirmasi_nama' => 'konfirmasi_aisyah.pdf',
            'status' => 'selesai',
            'sks_tervalidasi' => 112,
            'catatan_validasi' => 'Auto-Validasi API SIAKAD berhasil: 112 SKS (>= 80 SKS) & status Aktif.',
            'surat_pengantar_nomor' => 'B/101/UN46.3.4/KP/2026',
            'surat_pengantar_qr' => 'QR-SP-AISYAH12-2',
            'surat_pengantar_signed_at' => now()->subDays(74),
            'email_mitra_dispatched_at' => now()->subDays(74),
            'nama_pembimbing_mitra' => 'Budi Santoso',
            'mitra_invite_token' => 'INV-AISYAH-TRUNO-0012',
            'mitra_invite_code' => 'MTR-AISY12',
            'mitra_activated_at' => now()->subDays(74),
            'nilai_lapangan' => 90.00,
            'nilai_lapangan_rincian' => ['disiplin' => 92, 'teknis' => 90, 'kerjasama' => 88, 'tanggung_jawab' => 90],
            'nilai_lapangan_at' => now()->subDays(14),
            'jadwal_seminar_at' => now()->subDays(10)->setTime(10, 0),
            'ruang_seminar' => 'Ruang Seminar TI-201 / Zoom Terintegrasi e-KP',
            'dosen_penguji' => $dosen->name,
            'nilai_seminar' => 88.00,
            'nilai_seminar_rincian' => ['materi' => 90, 'sistematika' => 86, 'presentasi' => 88, 'tanya_jawab' => 88],
            'nilai_seminar_at' => now()->subDays(10),
            'catatan_revisi' => 'Tambahkan lampiran diagram alur pada Bab IV dan rapikan daftar pustaka.',
            'berita_acara_nomor' => 'BA-KP5/042/IF-UTM/2026',
            'berita_acara_qr' => 'QR-KP5-AISYAH12-2',
            'berita_acara_signed_at' => now()->subDays(10),
            'laporan_final_nama' => 'Laporan_Final_KP_Siti_Aisyah.pdf',
            'laporan_uploaded_at' => now()->subDays(7),
            'pengesahan_qr' => 'QR-SAH-AISYAH12-2',
            'pengesahan_signed_at' => now()->subDays(6),
            'edossier_kode' => 'EDOS-202611-0002',
            'edossier_qr' => 'QR-DOS-AISYAH12-2',
            'edossier_packaged_at' => now()->subDays(6),
            'nilai_akhir_angka' => 88.80,
            'nilai_akhir_huruf' => 'A',
            'siakad_pushed_at' => now()->subDays(6),
            'kuitansi_nomor' => 'KP7-202611-0002',
            'kuitansi_qr' => 'QR-KP7-AISYAH12-2',
        ]);

        Logbook::create([
            'kp_application_id' => $kpAisyah->id,
            'minggu_ke' => 1,
            'tanggal' => now()->subDays(68),
            'judul_kegiatan' => 'Perancangan Antarmuka & Skema QR Presensi',
            'uraian' => 'Membuat wireframe modul presensi QR dan struktur basis data pegawai.',
            'approved_dosen_at' => now()->subDays(66),
            'approved_mitra_at' => now()->subDays(67),
            'catatan_dosen' => 'Disetujui.',
            'catatan_mitra' => 'Progres sangat baik.',
        ]);

        Logbook::create([
            'kp_application_id' => $kpAisyah->id,
            'minggu_ke' => 2,
            'tanggal' => now()->subDays(45),
            'judul_kegiatan' => 'Pengujian Aplikasi & Penyusunan Laporan',
            'uraian' => 'Uji coba pemindaian QR bersama tim HRD mitra dan finalisasi draf laporan.',
            'approved_dosen_at' => now()->subDays(42),
            'approved_mitra_at' => now()->subDays(44),
            'catatan_dosen' => 'Siap lanjut menuju seminar.',
            'catatan_mitra' => 'Siap dinilai.',
        ]);

        AutomationLog::create([
            'kp_application_id' => $kpAisyah->id,
            'kode_task' => 'Sinkronisasi SIAKAD',
            'judul' => 'Pengemasan e-Dossier & Sinkronisasi Nilai SIAKAD',
            'detail' => 'e-Dossier EDOS-202611-0002 diterbitkan & nilai akhir 88.80 (A) otomatis masuk ke SIAKAD.',
            'status' => 'success',
        ]);

        KpTemplate::create([
            'slug' => 'berkas-kp',
            'judul' => 'Bundel Berkas Formulir KP Kosong (KP-3a s.d. KP-8)',
            'deskripsi' => 'Kumpulan formulir KP resmi yang dikelola oleh Koordinator KP.',
            'file_name' => '00_SEMUA_BERKAS_KP_LENGKAP_KOSONG (KP-3a sd KP-8).docx',
            'file_path' => 'berkas_kp_template/00_SEMUA_BERKAS_KP_LENGKAP_KOSONG (KP-3a sd KP-8).docx',
            'updated_by' => $koor->id,
        ]);

        KpTemplate::create([
            'slug' => 'template-laporan',
            'judul' => 'Template Resmi Laporan Kerja Praktik TI UTM',
            'deskripsi' => 'Format naskah resmi Laporan KP S-1 Teknik Informatika UTM.',
            'file_name' => 'TEMPLATE_RESMI_LAPORAN_KERJA_PRAKTIK_TI_UTM.docx',
            'file_path' => 'berkas_kp_template/TEMPLATE_RESMI_LAPORAN_KERJA_PRAKTIK_TI_UTM.docx',
            'updated_by' => $koor->id,
        ]);

        KpSetting::setValue('periode_aktif', 'Semester Ganjil 2026/2027');
        KpSetting::setValue('batas_pengumpulan', '11 November 2026, Pukul 14.00 WIB (via Portal e-KP)');
    }
}
