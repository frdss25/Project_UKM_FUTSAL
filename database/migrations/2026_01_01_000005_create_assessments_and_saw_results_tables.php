<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('criteria_id')->constrained('criteria')->cascadeOnDelete();
            $table->decimal('nilai', 8, 2)->default(0);
            $table->timestamps();

            $table->unique(['period_id', 'member_id', 'criteria_id']);
        });

        Schema::create('saw_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->decimal('total_nilai', 8, 4);
            $table->unsignedInteger('peringkat');
            $table->dateTime('calculated_at');
            $table->timestamps();

            $table->unique(['period_id', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saw_results');
        Schema::dropIfExists('assessments');
    }
};
