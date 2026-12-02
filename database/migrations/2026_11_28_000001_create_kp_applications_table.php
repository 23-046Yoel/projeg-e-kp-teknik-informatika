<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kp_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('dosen_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('mitra_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('koordinator_id')->nullable()->constrained('users')->nullOnDelete();

            // Tahap 1: e-Form Pengajuan & Validasi SIAKAD
            $table->string('nama_instansi');
            $table->string('alamat_instansi');
            $table->string('email_instansi');
            $table->string('judul_kp');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('surat_konfirmasi_path')->nullable();
            $table->string('surat_konfirmasi_nama')->nullable();

            $table->string('status')->default('menunggu_surat');
            $table->unsignedSmallInteger('sks_tervalidasi')->nullable();
            $table->text('catatan_validasi')->nullable();

            // Tahap 2: 1-Click e-Sign Surat Pengantar & Auto-Dispatch Mitra
            $table->string('surat_pengantar_nomor')->nullable();
            $table->string('surat_pengantar_qr')->nullable();
            $table->timestamp('surat_pengantar_signed_at')->nullable();
            $table->timestamp('email_mitra_dispatched_at')->nullable();

            // Tahap 3 & 4: Nilai Mitra KP-6a, Auto-Scheduling Seminar, KP-6b, KP-5
            $table->decimal('nilai_lapangan', 5, 2)->nullable();
            $table->json('nilai_lapangan_rincian')->nullable();
            $table->timestamp('nilai_lapangan_at')->nullable();

            $table->timestamp('jadwal_seminar_at')->nullable();
            $table->string('ruang_seminar')->nullable();
            $table->string('dosen_penguji')->nullable();

            $table->decimal('nilai_seminar', 5, 2)->nullable();
            $table->json('nilai_seminar_rincian')->nullable();
            $table->timestamp('nilai_seminar_at')->nullable();

            $table->text('catatan_revisi')->nullable();
            $table->string('berita_acara_nomor')->nullable();
            $table->string('berita_acara_qr')->nullable();
            $table->timestamp('berita_acara_signed_at')->nullable();

            // Tahap 5: Upload Revisi Final, e-Sign Pengesahan, e-Dossier, Auto-Push SIAKAD, KP-7
            $table->string('laporan_final_path')->nullable();
            $table->string('laporan_final_nama')->nullable();
            $table->timestamp('laporan_uploaded_at')->nullable();

            $table->string('pengesahan_qr')->nullable();
            $table->timestamp('pengesahan_signed_at')->nullable();

            $table->string('edossier_kode')->nullable();
            $table->string('edossier_qr')->nullable();
            $table->timestamp('edossier_packaged_at')->nullable();

            $table->decimal('nilai_akhir_angka', 5, 2)->nullable();
            $table->string('nilai_akhir_huruf', 4)->nullable();
            $table->timestamp('siakad_pushed_at')->nullable();

            $table->string('kuitansi_nomor')->nullable();
            $table->string('kuitansi_qr')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kp_applications');
    }
};
