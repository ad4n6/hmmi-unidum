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
        Schema::create('organisasis', function (Blueprint $table) {
            $table->id(); 
            $table->string('nama');
            $table->string('slug');
            $table->mediumText('profil')->nullable();
            $table->string('visi');
            $table->mediumText('misi')->nullable();
            $table->mediumText('sejarah')->nullable();
            $table->mediumText('filosofi')->nullable();
            $table->mediumText('arti_logo')->nullable();
            $table->string('logo');
            $table->mediumText('gambar_struktur')->nullable();
            $table->enum('status',['Aktif','Non Aktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organisasis');
    }
};
