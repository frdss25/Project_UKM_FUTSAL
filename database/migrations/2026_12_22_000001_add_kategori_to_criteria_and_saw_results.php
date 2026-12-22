<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            $table->enum('kategori', ['pemain', 'kiper'])->default('pemain')->after('kode');
            $table->index('kategori');
        });

        Schema::table('saw_results', function (Blueprint $table) {
            $table->enum('kategori', ['pemain', 'kiper'])->default('pemain')->after('member_id');
            $table->index(['period_id', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::table('saw_results', function (Blueprint $table) {
            $table->dropIndex(['period_id', 'kategori']);
            $table->dropColumn('kategori');
        });

        Schema::table('criteria', function (Blueprint $table) {
            $table->dropIndex(['kategori']);
            $table->dropColumn('kategori');
        });
    }
};
