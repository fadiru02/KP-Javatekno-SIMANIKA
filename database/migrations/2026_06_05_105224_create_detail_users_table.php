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
        Schema::create('detail_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('position')->nullable();
            // data pribadi
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            // data pendidikan
            $table->string('pendidikan')->nullable();
            $table->string('institusi')->nullable();
            $table->string('semester')->nullable();
            //preferensi magang
            $table->enum('preferensi_kerja', ['WFH', 'WFO', 'Keduanya'])->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            //Keahlian
            $table->text('Skills')->nullable();
            $table->text('Prestasi')->nullable();
            $table->text('Project')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_users');
    }
};
