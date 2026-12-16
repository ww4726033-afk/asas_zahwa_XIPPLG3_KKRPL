<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('judul')->default('Profil Pembuat');
            $table->string('nama_pembuat', 150);
            $table->string('kelas_jurusan', 150)->nullable();
            $table->text('deskripsi');
            $table->string('email', 150)->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('instagram', 100)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('abouts'); }
};
