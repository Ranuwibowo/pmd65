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
        Schema::create('soal_jawabans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->foreignId('soal_id')->constrained('soals')->onDelete('cascade');

            $table->foreignId('soal_kategori_id')->constrained('soal_kategoris')->onDelete('cascade');

            $table->enum('jawaban_user', ['A', 'B', 'C', 'D'])->nullable();

            $table->boolean('is_correct')->default(0);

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
