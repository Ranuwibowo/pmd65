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
        Schema::create('hasil_jawabans', function ( Blueprint $table){
        $table->id();
        // Relasi ke User
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        // Skor per kategori (Gunakan decimal agar akurat, misal 82.50)
        $table->decimal('nilai_pu', 5, 2)->nullable();
        $table->decimal('nilai_pk', 5, 2)->nullable();
        $table->decimal('nilai_lbing', 5, 2)->nullable();

        // Skor akhir (Rata-rata)
        $table->decimal('nilai_akhir', 5, 2)->nullable();

        // Status ujian
        $table->enum('status', ['progres', 'selesai'])->default('progres');

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
