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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_blog_id')->constrained('kategori_blogs')->cascadeOnDelete();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->string('judul');
            $table->string('slug');
            $table->text('isi_singkat')->nullable();
            $table->mediumText('isi_lengkap')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('file')->nullable();
            $table->string('youtube_url')->nullable();
            $table->integer('dilihat')->default(0);
            $table->integer('trending')->default(0);
            $table->enum('featured',['Ya','Tidak'])->default('Tidak');
            $table->enum('status',['Draft','Published'])->default('Draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
