<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->timestamp('seminar_mitra_usulan_at')->nullable()->after('seminar_acc_mitra_at');
            $table->string('seminar_mitra_usulan_ruang')->nullable()->after('seminar_mitra_usulan_at');
            $table->string('seminar_mitra_dok_path')->nullable()->after('seminar_mitra_usulan_ruang');
            $table->string('seminar_mitra_dok_nama')->nullable()->after('seminar_mitra_dok_path');
            $table->string('seminar_dosen_dok_path')->nullable()->after('seminar_mitra_dok_nama');
            $table->string('seminar_dosen_dok_nama')->nullable()->after('seminar_dosen_dok_path');
        });
    }

    public function down(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->dropColumn([
                'seminar_mitra_usulan_at',
                'seminar_mitra_usulan_ruang',
                'seminar_mitra_dok_path',
                'seminar_mitra_dok_nama',
                'seminar_dosen_dok_path',
                'seminar_dosen_dok_nama',
            ]);
        });
    }
};
