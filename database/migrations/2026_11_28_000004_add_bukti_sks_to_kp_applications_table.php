<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->string('bukti_sks_path')->nullable()->after('surat_konfirmasi_nama');
            $table->string('bukti_sks_nama')->nullable()->after('bukti_sks_path');
        });
    }

    public function down(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->dropColumn(['bukti_sks_path', 'bukti_sks_nama']);
        });
    }
};
