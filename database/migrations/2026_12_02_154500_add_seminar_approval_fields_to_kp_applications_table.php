<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->timestamp('seminar_usulan_at')->nullable()->after('ruang_seminar');
            $table->string('seminar_usulan_ruang')->nullable()->after('seminar_usulan_at');
            $table->text('seminar_catatan_pengajuan')->nullable()->after('seminar_usulan_ruang');
            $table->boolean('seminar_acc_dosen')->default(false)->after('seminar_catatan_pengajuan');
            $table->timestamp('seminar_acc_dosen_at')->nullable()->after('seminar_acc_dosen');
            $table->boolean('seminar_acc_mitra')->default(false)->after('seminar_acc_dosen_at');
            $table->timestamp('seminar_acc_mitra_at')->nullable()->after('seminar_acc_mitra');
        });
    }

    public function down(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->dropColumn([
                'seminar_usulan_at',
                'seminar_usulan_ruang',
                'seminar_catatan_pengajuan',
                'seminar_acc_dosen',
                'seminar_acc_dosen_at',
                'seminar_acc_mitra',
                'seminar_acc_mitra_at',
            ]);
        });
    }
};
