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
    Schema::create('Mahasiswa', function (Blueprint $table) {
        $table->foreignId('user_id')->primary()->constrained('users')->cascadeOnDelete();
        $table->string('asal_sekolah');
        $table->string('nomor_hp');
        $table->date('tanggal_lahir');
        $table->text('alamat');
        $table->enum('jurusan', [
            'Informatika',
            'Sistem Informasi',
            'Teknologi Informasi',
            'Teknik Komputer'
        ]);
        $table->string('no_ujian');
        $table->string('nim')->nullable()->unique();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('Mahasiswa');
    }
};
