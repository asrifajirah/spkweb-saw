<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_hasil_perhitungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_perhitungan_id')->constrained('hasil_perhitungan')->cascadeOnDelete();
            $table->foreignId('alternatif_id')->nullable()->constrained('alternatif')->nullOnDelete();
            $table->string('kode_alternatif', 30);
            $table->string('nama_alternatif', 150);
            $table->decimal('nilai_preferensi', 14, 6);
            $table->unsignedInteger('peringkat');
            $table->json('detail_normalisasi')->nullable();
            $table->timestamps();

            $table->index(['hasil_perhitungan_id', 'peringkat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_hasil_perhitungan');
    }
};
