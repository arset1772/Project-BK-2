<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbook_konselings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_konseling_id')->constrained('jadwal_konselings')->cascadeOnDelete();
            $table->foreignId('guru_bk_id')->constrained('guru_bks')->cascadeOnDelete();
            $table->text('catatan_rahasia_guru');
            $table->text('tindak_lanjut')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logbook_konselings');
    }
};
