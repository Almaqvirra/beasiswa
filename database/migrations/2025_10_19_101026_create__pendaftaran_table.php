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
        Schema::create('_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('beasiswa_id')->constrained('beasiswa')->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->string('email');
            $table->string('no_hp');
            $table->text('alamat');
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin');
            $table->string('sekolah_asal');
            $table->decimal('nilai_rata_rata', 5, 2);
            $table->text('prestasi')->nullable();
            $table->text('alasan');
            $table->string('foto')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_pendaftaran');
    }
};
