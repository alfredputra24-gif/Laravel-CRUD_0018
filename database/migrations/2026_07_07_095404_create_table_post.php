<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('category');
            $table->string('image')->nullable(); // Menyimpan nama/URL gambar berita
            $table->string('publisher'); // Nilai Plus: Nama penerbit/penulis
            $table->timestamps(); // Kolom created_at otomatis berfungsi sebagai Tanggal Berita
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};