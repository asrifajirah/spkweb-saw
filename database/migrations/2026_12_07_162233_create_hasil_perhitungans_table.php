<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_perhitungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('tanggal_perhitungan');
            $table->unsignedInteger('total_alternatif');
            $table->unsignedInteger('total_kriteria');
            $table->json('snapshot_data')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'tanggal_perhitungan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_perhitungan');
    }
};
