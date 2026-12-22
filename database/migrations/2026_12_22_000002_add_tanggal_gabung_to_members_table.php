<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->date('tanggal_gabung')->nullable()->after('status');
        });

        // Backfill anggota lama ke tanggal paling awal (sesi pertama / awal periode aktif)
        $earliestSession = DB::table('training_sessions')->min('tanggal');
        $activePeriodStart = DB::table('periods')->where('is_active', true)->value('tanggal_mulai');
        $defaultDate = $earliestSession ?: ($activePeriodStart ?: now()->format('Y-m-d'));

        DB::table('members')
            ->whereNull('tanggal_gabung')
            ->update(['tanggal_gabung' => $defaultDate]);
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn('tanggal_gabung');
        });
    }
};
