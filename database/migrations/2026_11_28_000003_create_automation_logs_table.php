<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_application_id')->nullable()->constrained('kp_applications')->cascadeOnDelete();
            $table->string('kode_task');
            $table->string('judul');
            $table->text('detail');
            $table->string('status')->default('success'); // success, warning, danger
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_logs');
    }
};
