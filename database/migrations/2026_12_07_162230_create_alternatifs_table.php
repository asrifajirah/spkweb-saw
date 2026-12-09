<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alternatif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode_alternatif', 30);
            $table->string('nama_alternatif', 150);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'kode_alternatif']);
            $table->index(['user_id', 'nama_alternatif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatif');
    }
};
