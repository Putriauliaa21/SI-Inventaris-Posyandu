<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('riwayat_alat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_id')
                ->constrained('alat')
                ->cascadeOnDelete();

            $table->date('tanggal');
            $table->enum('jenis', ['Peminjaman', 'Pengembalian', 'Perawatan']);
            $table->enum('kondisi', ['Baik', 'Rusak', 'Perbaikan']);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_alat');
    }
};
