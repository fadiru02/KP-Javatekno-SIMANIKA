<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('accept_tasks', function (Blueprint $table) {
            // 1. Hapus kolom is_accepted lama
            $table->dropColumn('is_accepted');

            // 2. Tambahkan kolom status baru dengan default 'pending'
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending')
                  ->after('accepted_by'); // Ditempatkan setelah kolom accepted_by
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accept_tasks', function (Blueprint $table) {
            // Kembalikan ke struktur awal jika di-rollback
            $table->dropColumn('status');
            $table->boolean('is_accepted')->default(false)->after('accepted_by');
        });
    }
};