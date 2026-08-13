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
        Schema::table('detail_tasks', function (Blueprint $table) {
            if (Schema::hasColumn('detail_tasks', 'file')) {
                $table->dropColumn('file');
            }
        });
 
        // TaskSubmission
        Schema::table('task_submissions', function (Blueprint $table) {
            if (Schema::hasColumn('task_submissions', 'file_path')) {
                $table->dropColumn('file_path');
            }
        });
 
        // DetailUser (CV)
        Schema::table('detail_users', function (Blueprint $table) {
            if (Schema::hasColumn('detail_users', 'file')) {
                $table->dropColumn('file');
            }
        });

        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'cover')) {
                $table->dropColumn('cover');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_tasks', 'file')) {
                $table->string('file')->nullable();
            }
        });
 
        // TaskSubmission
        Schema::table('task_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('task_submissions', 'file_path')) {
                $table->string('file_path')->nullable();
            }
        });
 
        // DetailUser (CV)
        Schema::table('detail_users', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_users', 'file')) {
                $table->string('file')->nullable();
            }
        });

        Schema::table('blogs', function (Blueprint $table) {
            if (!Schema::hasColumn('blogs', 'cover')) {
                $table->string('cover')->nullable();
            }
        });
    }
};
