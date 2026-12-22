<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->string('judul_sesi');
            $table->enum('jenis', ['latihan', 'kegiatan'])->default('latihan');
            $table->date('tanggal');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->string('qr_token')->unique();
            $table->enum('status', ['buka', 'tutup'])->default('buka');
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('training_sessions')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->dateTime('waktu_scan')->nullable();
            $table->enum('status', ['hadir', 'izin', 'alfa'])->default('hadir');
            $table->enum('metode', ['qr', 'manual'])->default('qr');
            $table->timestamps();

            $table->unique(['session_id', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('training_sessions');
    }
};
