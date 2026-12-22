<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama_kriteria');
            $table->decimal('bobot', 5, 4);
            $table->enum('jenis', ['benefit', 'cost'])->default('benefit');
            $table->boolean('is_auto_attendance')->default(false);
            $table->timestamps();
        });

        Schema::create('sub_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criteria_id')->constrained('criteria')->cascadeOnDelete();
            $table->string('label');
            $table->unsignedTinyInteger('nilai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_criteria');
        Schema::dropIfExists('criteria');
    }
};
