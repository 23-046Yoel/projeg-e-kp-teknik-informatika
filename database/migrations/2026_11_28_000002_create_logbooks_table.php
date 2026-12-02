<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_application_id')->constrained('kp_applications')->cascadeOnDelete();
            $table->unsignedTinyInteger('minggu_ke');
            $table->date('tanggal');
            $table->string('judul_kegiatan');
            $table->text('uraian');
            $table->timestamp('approved_dosen_at')->nullable();
            $table->timestamp('approved_mitra_at')->nullable();
            $table->string('catatan_dosen')->nullable();
            $table->string('catatan_mitra')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};
