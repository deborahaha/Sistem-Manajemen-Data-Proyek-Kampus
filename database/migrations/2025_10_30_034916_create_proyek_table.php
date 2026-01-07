<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('proyek', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->foreignId('mahasiswa_id')
                ->unique()
                ->constrained('mahasiswa')
                ->cascadeOnDelete();
            $table->foreignId('dosen_id')
                ->constrained('dosen')
                ->cascadeOnDelete();
            $table->string('dokumen')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->enum('status', ['draft', 'berjalan', 'selesai'])
                ->default('draft');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('proyek'); }
};
