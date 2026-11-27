<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_konselings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('guru_bk_id')->constrained('guru_bks')->cascadeOnDelete();
            $table->date('tanggal_sesi');
            $table->string('jam_sesi', 20);
            $table->enum('pengaju', ['siswa', 'guru']);
            $table->text('catatan')->nullable();
            $table->enum('status', ['diajukan', 'disetujui', 'selesai', 'ditolak'])->default('diajukan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_konselings');
    }
};
