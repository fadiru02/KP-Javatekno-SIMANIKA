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
        Schema::create('accept_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_submission_id')->constrained('task_submissions')->onDelete('cascade');
            $table->foreignId('accepted_by')->constrained('users');
            
            // MENGGANTI is_accepted DENGAN status
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            
            $table->string('score')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accept_tasks');
    }
};
