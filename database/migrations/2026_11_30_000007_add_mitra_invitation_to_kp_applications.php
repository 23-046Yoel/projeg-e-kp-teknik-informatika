<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->string('nama_pembimbing_mitra')->nullable()->after('email_instansi');
            $table->string('mitra_invite_token', 64)->nullable()->unique()->after('email_mitra_dispatched_at');
            $table->string('mitra_invite_code', 24)->nullable()->after('mitra_invite_token');
            $table->timestamp('mitra_activated_at')->nullable()->after('mitra_invite_code');
        });

        // Lengkapi token & kode undangan untuk pengajuan yang sudah terbit surat pengantarnya
        $signedRows = DB::table('kp_applications')->whereNotNull('surat_pengantar_signed_at')->get();
        foreach ($signedRows as $row) {
            DB::table('kp_applications')->where('id', $row->id)->update([
                'mitra_invite_token' => $row->mitra_invite_token ?: Str::random(40),
                'mitra_invite_code' => $row->mitra_invite_code ?: ('MTR-' . strtoupper(Str::random(6))),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('kp_applications', function (Blueprint $table) {
            $table->dropColumn([
                'nama_pembimbing_mitra',
                'mitra_invite_token',
                'mitra_invite_code',
                'mitra_activated_at',
            ]);
        });
    }
};
