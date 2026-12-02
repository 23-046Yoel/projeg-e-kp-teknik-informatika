<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            $table->string('lampiran_path')->nullable()->after('uraian');
            $table->string('lampiran_nama')->nullable()->after('lampiran_path');
        });

        Schema::table('kp_applications', function (Blueprint $table) {
            $table->string('berkas_kp_path')->nullable()->after('surat_konfirmasi_nama');
            $table->string('berkas_kp_nama')->nullable()->after('berkas_kp_path');
            $table->timestamp('berkas_kp_uploaded_at')->nullable()->after('berkas_kp_nama');
            $table->text('catatan_berkas_mitra')->nullable()->after('berkas_kp_uploaded_at');
            $table->timestamp('berkas_approved_mitra_at')->nullable()->after('catatan_berkas_mitra');
            $table->text('catatan_berkas_koordinator')->nullable()->after('berkas_approved_mitra_at');
            $table->timestamp('berkas_approved_koordinator_at')->nullable()->after('catatan_berkas_koordinator');
        });
    }

    public function down(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            $table->dropColumn(['lampiran_path', 'lampiran_nama']);
        });

        Schema::table('kp_applications', function (Blueprint $table) {
            $table->dropColumn([
                'berkas_kp_path',
                'berkas_kp_nama',
                'berkas_kp_uploaded_at',
                'catatan_berkas_mitra',
                'berkas_approved_mitra_at',
                'catatan_berkas_koordinator',
                'berkas_approved_koordinator_at',
            ]);
        });
    }
};
