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
        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            $table->string('sk');
            $table->string('nama');
            $table->string('slug');
            $table->year('tahun1');
            $table->year('tahun2');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status',['Aktif','Non Aktif'])->default('Aktif');
            $table->foreignId('organisasi_id')->constrained('organisasis')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periodes');
    }
};
