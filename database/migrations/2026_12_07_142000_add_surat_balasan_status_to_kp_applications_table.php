<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->timestamp('batas_surat_at')->nullable()->after('surat_pengantar_signed_at');
            $table->string('surat_balasan_status')->nullable()->after('batas_surat_at');
            $table->text('surat_balasan_catatan')->nullable()->after('surat_balasan_status');
        });
    }

    public function down(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->dropColumn(['batas_surat_at', 'surat_balasan_status', 'surat_balasan_catatan']);
        });
    }
};
