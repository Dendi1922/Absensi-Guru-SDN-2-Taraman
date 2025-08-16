<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('tipe_absen', ['masuk', 'pulang'])->nullable(); // <- diubah jadi nullable
            $table->enum('jenis_absen', ['hadir', 'izin', 'sakit']);
            $table->string('alasan')->nullable();
            $table->string('surat_dokter')->nullable();
            $table->date('tanggal');
            $table->time('jam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('absensi');
    }
};
