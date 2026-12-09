<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode_kriteria', 30);
            $table->string('nama_kriteria', 150);
            $table->decimal('bobot', 10, 4);
            $table->enum('atribut', ['benefit', 'cost'])->default('benefit');
            $table->timestamps();

            $table->unique(['user_id', 'kode_kriteria']);
            $table->index(['user_id', 'atribut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};
