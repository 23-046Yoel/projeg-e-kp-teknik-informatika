<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('identifier')->unique(); // NIM, NIP, atau Kode Mitra
            $table->enum('role', ['mahasiswa', 'dosen', 'mitra', 'koordinator']);
            $table->unsignedSmallInteger('sks')->nullable(); // Data SKS dari SIAKAD
            $table->string('status_akademik')->default('Aktif');
            $table->string('prodi')->default('S-1 Teknik Informatika');
            $table->string('instansi')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
