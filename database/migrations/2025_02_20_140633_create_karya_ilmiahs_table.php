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
        Schema::create('karya_ilmiahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_karya_ilmiah_id')->constrained('kategori_karya_ilmiahs')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->string('judul');
            $table->string('slug');
            $table->text('isi_singkat')->nullable();
            $table->mediumText('isi_lengkap')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('file')->nullable();
            $table->integer('dilihat')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karya_ilmiahs');
    }
};
